<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralReceiptLine extends Model
{
    use HasFactory;

     protected $fillable = [
        'general_receipt_id',
        'type',
        'account_id',
        'description',
        'amount',
    ];

    public function payment()
    {
        return $this->belongsTo(
            GeneralReceipt::class,
            'general_receipt_id'
        );
    }

    public function account()
    {
        return $this->belongsTo(
            ContactLedger::class,
            'account_id'
        );
    }
}
