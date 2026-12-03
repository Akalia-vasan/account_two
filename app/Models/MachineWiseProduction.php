<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachineWiseProduction extends Model
{
    use HasFactory;

    public function machine()
    {
        return $this->belongsTo(\App\Models\FactoryMachine::class, 'machine_id');
    }
}
