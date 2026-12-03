<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralJournal extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

     public function lines_of_ledger()
    {
        return $this->hasMany(\App\Models\GeneralJournalLine::class, 'general_journal_id');
    }

}
