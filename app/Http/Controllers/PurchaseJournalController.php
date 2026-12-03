<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Transaction;
class PurchaseJournalController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('purchase_journal.create')) {
            abort(403, 'Unauthorized action.');
        }
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $q = Purchase::where('purchases.status', 'local')
        ->join('contact_ledgers as cl', 'purchases.account_id', '=', 'cl.id')
        ->select([
            'purchases.transaction_date',
            'purchases.id',
            'purchases.invoice_no',
            'cl.account_name',
            'cl.vat_no',
            'purchases.final_total',
            'purchases.tax_amount',
            'purchases.payment_status',
        ]);

        if(!empty($start_date) && !empty($end_date))
        {
            $q->whereDate('purchases.transaction_date', '>=', $start_date)->whereDate('purchases.transaction_date', '<=', $end_date);
        }

        $purchases = $q->get();
        return view('reports.daily_journals.purchase.index', compact('purchases'));
    }

    public function salesJou(Request $request)
    {
        if (!auth()->user()->can('sales_journal.create')) {
            abort(403, 'Unauthorized action.');
        }
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $q = Transaction::where('transactions.type', 'sell')
        ->join('contact_ledgers as cl', 'transactions.account_id', '=', 'cl.id')
        ->join('transaction_payments as tp', 'transactions.id', '=', 'tp.transaction_id')
        ->select([
            'transactions.transaction_date',
            'transactions.entry_no',
            'transactions.invoice_no',
            'transactions.bill_no',
            'transactions.is_direct_sale',
            'cl.account_name',
            'tp.method',
            'cl.vat_no',
            'transactions.final_total',
            'transactions.tax_before_total',
            'transactions.tax_amount',
            'transactions.payment_status',
             'transactions.credit_type',
        ]);

        if(!empty($start_date) && !empty($end_date))
        {
            $q->whereDate('transactions.transaction_date', '>=', $start_date)->whereDate('transactions.transaction_date', '<=', $end_date);
        }

        $sales = $q->get();
        return view('reports.daily_journals.sale.index', compact('sales'));
    }
}
