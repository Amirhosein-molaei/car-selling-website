<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('uuid')]
class Company extends Model
{
    use SoftDeletes;
    use HasUuids;

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}
