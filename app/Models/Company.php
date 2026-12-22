<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Guarded('id')]
class Company extends Model
{
    use SoftDeletes, HasUuids;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function cars()
    {
        return $this->hasMany(Car::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
