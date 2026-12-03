<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'entity_id',
        'type',
        'mode',
        'payment_account_id',
        'amount',
    ];

    public function lines()
    {
        return $this->hasMany(
            GeneralPaymentLines::class,
            'general_payment_id'
        );
    }

    public function payments()
    {
        return $this->hasMany(
            TransactionPayment::class,
            'transaction_id'
        )->where('type', 'general');
    }

    public function acount()
    {
        return $this->hasMany(
            ContactLedger::class,
            'payment_account_id'
        );
    }

}
