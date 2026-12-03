<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
/**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];
    public function lines_of_purchase()
    {
        return $this->hasMany(\App\Models\PurchaseLine::class, 'transaction_id');
    }

    public function account()
    {
        return $this->belongsTo(\App\Models\ContactLedger::class, 'account_id');
    }

    public function documents()
    {
        return $this->hasMany(\App\Models\PurchaseDocument::class, 'purchase_id');
    }

    public function lines_of_purchase_return()
    {
        return $this->hasMany(\App\Models\PurchaseReturnLine::class, 'transaction_id');
    }

    public function rep()
    {
        return $this->belongsTo(\App\Models\Representative::class, 'staff_id');
    }
     
    public function store()
    {
        return $this->belongsTo(\App\Models\Store::class, 'store_id');
    }

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    public function payments()
    {
        return $this->hasMany(\App\Models\TransactionPayment::class, 'transaction_id')->where('type', 'local');
    }

    public function flows()
    {
        return $this->hasMany(\App\Models\RequestWorkflow::class, 'request_id');
    }
}
