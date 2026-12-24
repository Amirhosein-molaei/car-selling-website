<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'phone', 'first_name', 'last_name', 'national_code', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function superAdmin()
    {
        return $this->hasOne(SuperAdmin::class);
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || Admin::where('user_id', $this->id)->exists();
    }

    public function isSuperAdmin(): bool
    {
        return SuperAdmin::where('user_id', $this->id)->exists();
    }

    public function isOwner(): bool
    {
        return SuperAdmin::where('user_id', $this->id)->where('is_owner', true)->exists();
    }

    public function hasAdminProfile(): bool
    {
        return filled($this->first_name)
            && filled($this->last_name)
            && filled($this->national_code)
            && filled($this->password);
    }

    public function fullName(): string
    {
        $name = trim(($this->first_name ?? '').' '.($this->last_name ?? ''));

        return $name !== '' ? $name : ($this->name ?: '—');
    }

    /**
     * Name for the user dashboard. Show the phone number when first or last name is missing.
     */
    public function profileName(): string
    {
        if (filled($this->first_name) && filled($this->last_name)) {
            return trim($this->first_name.' '.$this->last_name);
        }

        return $this->phone ?: '—';
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Post::class, 'favorites')->withTimestamps();
    }

    public function supportConversations()
    {
        return $this->hasMany(SupportConversation::class)->latest('id');
    }

    public function roleLabel(): string
    {
        if ($this->isOwner()) {
            return 'مالک سایت';
        }

        if ($this->isSuperAdmin()) {
            return 'مدیر ارشد';
        }

        if ($this->isAdmin()) {
            return 'مدیر';
        }

        return 'کاربر';
    }
}
