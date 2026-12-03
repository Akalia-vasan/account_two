<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterRollOutLine extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }

    public function weunit()
    {
        return $this->belongsTo(\App\Models\Unit::class, 'unit_id');
    }

    public function unit()
    {
        return $this->belongsTo(\App\Models\Unit::class, 'quantity_unit_id');
    }

}
