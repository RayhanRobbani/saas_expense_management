<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufactureBatch extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function manufacture_products()
    {
        return $this->hasMany(ManufactureProduct::class);
    }
}
