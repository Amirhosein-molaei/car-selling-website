<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['conversation_id', 'admin_id', 'super_admin_id', 'sender', 'body', 'image_path'])]
class SupportMessage extends Model
{
    public const SENDER_USER = 'user';

    public const SENDER_ADMIN = 'admin';

    public function conversation()
    {
        return $this->belongsTo(SupportConversation::class, 'conversation_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function superAdmin()
    {
        return $this->belongsTo(SuperAdmin::class);
    }

    public function isFromUser(): bool
    {
        return $this->sender === self::SENDER_USER;
    }

    public function isFromAdmin(): bool
    {
        return $this->sender === self::SENDER_ADMIN;
    }

    public function senderLabel(): string
    {
        if ($this->sender === self::SENDER_USER) {
            return 'شما';
        }

        $name = $this->admin?->user?->profileName()
            ?? $this->superAdmin?->user?->profileName();

        if (filled($name) && $name !== '—') {
            return 'تیم پشتیبانی — '.$name;
        }

        return 'تیم پشتیبانی';
    }
}
