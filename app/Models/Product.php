<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Group;
use App\Models\Unit;
class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
