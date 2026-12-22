<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('uuid')]
class Car extends Model
{
    use SoftDeletes, HasUuids;

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
