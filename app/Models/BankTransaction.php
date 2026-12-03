<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankTransaction extends Model
{
    use HasFactory;

    public function bank()
    {
        return $this->belongsTo(ContactLedger::class, 'bank_id');
    }

    public function bankTransactionLines()
    {
        return $this->hasMany(TransactionPayment::class, 'transaction_id')->where('type', 'deposit');
    }
}
