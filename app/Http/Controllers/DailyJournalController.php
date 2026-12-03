<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankTransactionLine;
class DailyJournalController extends Controller
{
    public function depositeReport()
    {
        $transactions = BankTransactionLine::orderBy('date', 'desc')->with('bankTransaction', 'bankTransaction.bank')->get();
        return view('reports.daily_journals.deposite', compact('transactions'));
    }
}
