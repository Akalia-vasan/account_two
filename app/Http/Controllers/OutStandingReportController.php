<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\ContactLedger;
use DB;
use DateTime;
class OutStandingReportController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('customer-outstant-report.view')) {
            abort(403, 'Unauthorized action.');
        }
        $account = $request->get('account');
        $q = Transaction::where('transactions.type', 'sell')
        ->join('contact_ledgers', 'transactions.account_id', '=', 'contact_ledgers.id')
        ->join('transaction_payments as tp', 'transactions.id', '=', 'tp.transaction_id')
        ->where('transactions.is_direct_sale', 0)
        ->whereIn('payment_status', ['due', 'partial'])
        ->select([
            'transaction_date', 
            'transactions.invoice_no', 
            'transactions.final_total',
            'contact_ledgers.account_name',
            'transactions.account_id',
            DB::raw("SUM(CASE WHEN tp.method = 'cash' THEN tp.amount ELSE 0 END) as cash"),
            DB::raw("SUM(CASE WHEN tp.method = 'cheque' THEN tp.amount ELSE 0 END) as cheque"),
            DB::raw("SUM(CASE WHEN tp.method = 'bank_transfer' THEN tp.amount ELSE 0 END) as bank_transfer"),
            DB::raw("SUM(COALESCE(tp.amount,0)) as total")
           ])
        ->groupBy('tp.transaction_id');

        if (!empty($account)) {
            $q->where('transactions.account_id', $account);
        }

        $sells = $q->get();

        $sells->transform(function($item) {
            $due = $item->final_total - $item->total;
            $today = new DateTime('now');
            $date2 = new DateTime($item->transaction_date);

            // Calculate the difference
            $interval = $date2->diff($today);
            return [
                'date' => date('m/d/Y', strtotime($item->transaction_date)),
                'invoice_no' => $item->invoice_no,
                'final_total' => $item->final_total,
                'customer' => $item->account_name,
                'paid' => $item->total,
                'cash' => $item->cash,
                'cheque' => $item->cheque,
                'bank_transfer' => $item->bank_transfer,
                'due' => round($due, 0),
                'days' => $interval->format('%R%a'),
                'unreliable' => 0,


            ];

        });
        $customer = '';
        if(!empty($account))
        {
            $customer = ContactLedger::find($account)->account_name;
        }
        
        return view('reports.transaction.customer_outstanding_report', compact('sells', 'customer'));
    }
}
