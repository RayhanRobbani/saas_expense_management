<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufactureProduct extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function manufacture_batch()
    {
        return $this->belongsTo(ManufactureProduct::class);
    }

    public function product_stock()
    {
        return $this->belongsTo(ProductStock::class);
    }
}
