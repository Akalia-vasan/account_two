<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferRollData extends Model
{
    use HasFactory;

    protected $fillable = [
        'transfer_id',
        'product_id',
        'roll_no',
        'type',
        'net_weight',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
