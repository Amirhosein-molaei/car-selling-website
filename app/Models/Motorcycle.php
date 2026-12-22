<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('id')]
class Motorcycle extends Model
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

    public const GEARBOXES = [
        1 => 'دنده‌ای',
        2 => 'اتوماتیک',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'gearbox' => 'integer',
            'fuel_type' => 'integer',
            'status' => 'integer',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function fuelTypeLabel(): string
    {
        return self::FUEL_TYPES[$this->fuel_type] ?? '—';
    }

    public function gearboxLabel(): string
    {
        return self::GEARBOXES[$this->gearbox] ?? '—';
    }
}
