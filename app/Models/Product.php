<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function product_unit()
    {
        return $this->BelongsTo(ProductUnit::class);
    }

    public function product_stocks()
    {
        return $this->hasMany(ProductStock::class);
    }
}
