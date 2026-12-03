<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailBoxLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'mailbox_id',
        'bill_number',
        'description',
        'amount',
    ];
}
