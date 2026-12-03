<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCash extends Model
{
    use HasFactory;

    public function lines()
    {
        return $this->hasMany(PettyCashLine::class, 'petty_cash_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function representative()
    {
        return $this->belongsTo(Representative::class, 'staff_id');
    }

    public function documents()
    {
        return $this->hasMany(CashDoc::class, 'petty_cash_id');
    }

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    public function flows()
    {
        return $this->hasMany(\App\Models\PettyWorkflow::class, 'petty_cash_id');
    }
}
