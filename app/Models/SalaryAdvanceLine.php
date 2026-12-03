<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryAdvanceLine extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public function representative()
    {
        return $this->belongsTo(Representative::class, 'staff_id');
    }
}
