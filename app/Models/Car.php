<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('id')]
class Car extends Model
{
    use SoftDeletes, HasUuids;

    public const FUEL_TYPES = [
        1 => 'بنزینی',
        2 => 'دیزلی',
        3 => 'دوگانه‌سوز',
        4 => 'برقی',
        5 => 'هیبریدی',
        6 => 'EREV',
    ];

    public const TYPES = [
        0 => 'سدان',
        1 => 'کوپه',
        2 => 'کراس‌اور',
        3 => 'پیکاپ',
        4 => 'شاسی‌بلند',
        5 => 'وانت',
    ];

    public const GEARBOXES = ['اتوماتیک', 'دنده‌ای'];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'fuel_type' => 'integer',
            'type' => 'integer',
            'status' => 'integer',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function fuelTypeLabel(): string
    {
        return self::FUEL_TYPES[$this->fuel_type] ?? '—';
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? '—';
    }
}
