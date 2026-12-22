<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('id')]
class Setting extends Model
{
    use SoftDeletes;

    public static function current(): ?self
    {
        return static::query()->latest()->first();
    }
}
