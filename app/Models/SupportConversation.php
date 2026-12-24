<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'session_id', 'status', 'last_message_at'])]
class SupportConversation extends Model
{
    public const STATUS_UNSEEN = 'unseen';

    public const STATUS_SEEN = 'seen';

    public const STATUS_ANSWERED = 'answered';

    public const STATUS_FINISHED = 'finished';

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(SupportMessage::class, 'conversation_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(SupportMessage::class, 'conversation_id')->latestOfMany('id');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_FINISHED);
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_FINISHED;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_SEEN => 'دیده‌شده',
            self::STATUS_ANSWERED => 'پاسخ‌داده‌شده',
            self::STATUS_FINISHED => 'بسته‌شده',
            default => 'دیده‌نشده',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_SEEN => 'badge badge-pending',
            self::STATUS_ANSWERED => 'badge badge-active',
            self::STATUS_FINISHED => 'badge badge-sold',
            default => 'badge badge-danger',
        };
    }
}
