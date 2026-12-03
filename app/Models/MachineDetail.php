<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachineDetail extends Model
{
    use HasFactory;

    public function productions()
    {
        return $this->hasMany(\App\Models\MachineWiseProduction::class, 'machine_detail_id');
    }
}
