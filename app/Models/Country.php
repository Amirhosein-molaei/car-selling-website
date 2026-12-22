<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('id')]
class Country extends Model
{
    use SoftDeletes, HasUuids;

    public function companies()
    {
        return $this->hasMany(Company::class);
    }
}
