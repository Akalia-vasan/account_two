<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralPaymentLines extends Model
{
    use HasFactory;
     protected $fillable = [
        'general_payment_id',
        'type',
        'account_id',
        'description',
        'amount',
    ];

    public function payment()
    {
        return $this->belongsTo(
            GeneralPayment::class,
            'general_payment_id'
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
