<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryAdvance extends Model
{
    use HasFactory;

    public function lines()
    {
        return $this->hasMany(SalaryAdvanceLine::class, 'salary_advance_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

   

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    public function flows()
    {
        return $this->hasMany(\App\Models\AdvanceWorkflow::class, 'advance_id');
    }
}
