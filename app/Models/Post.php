<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('id')]
class Post extends Model
{
    use HasUuids, SoftDeletes;

    public const STATUS_NOT_APPROVED = 0;

    public const STATUS_APPROVED = 1;

    public const TYPE_CAR = 'car';

    public const TYPE_MOTORCYCLE = 'motorcycle';

    public const CANCELLATION_REASONS = [
        1 => 'فروش در سایت',
        2 => 'فروش در جای دیگر',
        3 => 'بازدید کم',
        4 => 'انصراف از فروش',
        5 => 'سایر دلایل',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'mileage' => 'integer',
            'has_painting' => 'integer',
            'status' => 'integer',
            'soled' => 'integer',
            'cancelled' => 'integer',
            'cancellation_reason' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function images()
    {
        return $this->hasMany(PostImage::class);
    }

    public function isApproved(): bool
    {
        return (int) $this->status === self::STATUS_APPROVED;
    }

    public function isMotorcycle(): bool
    {
        return $this->vehicle_type === self::TYPE_MOTORCYCLE;
    }

    public function vehicleLabel(): string
    {
        return $this->isMotorcycle() ? 'موتورسیکلت' : 'خودرو';
    }

    public function publicUrl(): string
    {
        return $this->isMotorcycle()
            ? route('home.motorcycle', $this)
            : route('home.car', $this);
    }

    public function cancellationReasonLabel(): ?string
    {
        if ($this->cancellation_reason === null) {
            return null;
        }

        return self::CANCELLATION_REASONS[$this->cancellation_reason] ?? '—';
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function label(): string
    {
        $label = $this->car?->name;

        if (! $label) {
            $label = trim(($this->brand ?? '').' '.($this->model ?? ''));
        }

        $label = $label !== '' ? $label : $this->vehicleLabel();

        if ($this->company) {
            $label .= ' ('.$this->company->persian_name.')';
        }

        if ($this->city) {
            $label .= ' — '.$this->city;
        }

        return $label;
    }
}
