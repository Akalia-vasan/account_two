<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionPayment;
use App\Models\GeneralReceiptLine;
use App\Models\GeneralPaymentLines;
use App\Models\Transaction;
use App\Models\Purchase;
class AccountController extends Controller
{
    public function dayBook(Request $request)
    {
        $date = $request->get('start_date') ?? date('Y-m-d');
        $purchases = TransactionPayment::join('contact_ledgers as cl', 'transaction_payments.payment_for', '=', 'cl.id')
        ->join('purchases', 'transaction_payments.transaction_id', '=', 'purchases.id')
        ->where('transaction_payments.type', 'local')->where('transaction_payments.paid_on', $date)
        ->select(['transaction_payments.payment_ref_no', 'cl.account_no', 'cl.account_name', 'transaction_payments.note', 'transaction_payments.amount', 'purchases.invoice_no'])->get();

        $receipts = [];

        $general_receipts = GeneralReceiptLine::join('general_receipts as gs', 'general_receipt_lines.general_receipt_id', '=', 'gs.id')
         ->join('contact_ledgers as cl', 'general_receipt_lines.account_id', '=', 'cl.id')
        ->where('gs.date', $date)
        ->select(['gs.entity_id', 'cl.account_no', 'cl.account_name', 'general_receipt_lines.description', 'general_receipt_lines.amount'])->get();

        $total_sale = Transaction::whereDate('transaction_date',  $date)->where('type', 'sell')->sum('final_total');
        $vat_sale =  $total_sale > 0 ? $total_sale/118 * 100 : 0;
        $vat_control = $total_sale - $vat_sale;

        $total_purchase = Purchase::whereDate('transaction_date',  $date)->where('status', 'local')->sum('final_total');
        $vat_purchase =  $total_purchase > 0 ? $total_purchase/118 * 100 : 0;
        $purchase_vat_control = $total_purchase - $vat_purchase;

        $general_payments = GeneralPaymentLines::join('general_payments as gs', 'general_payment_lines.general_payment_id', '=', 'gs.id')
         ->join('contact_ledgers as cl', 'general_payment_lines.account_id', '=', 'cl.id')
          ->join('contact_ledgers as ac', 'gs.payment_account_id', '=', 'ac.id')
        ->where('gs.date', $date)
        ->select(['gs.entity_id', 'gs.type', 'ac.account_no as payment_account_no', 'ac.account_name as payment_account','cl.account_no', 'cl.account_name', 'general_payment_lines.description', 'general_payment_lines.amount'])->get();

        $credit_purchases = Purchase::
        join('contact_ledgers as cl', 'purchases.account_id', '=', 'cl.id')
        ->where('purchases.payment_status', 'due')
        ->where('purchases.status', 'local')
        ->whereDate('purchases.transaction_date', $date)
        ->select(['purchases.id','purchases.invoice_no', 'cl.account_no', 'cl.account_name', 'purchases.final_total'])->get();
        $credit_sales = Transaction::
        join('contact_ledgers as cl', 'transactions.account_id', '=', 'cl.id')
        ->where('transactions.payment_status', 'due')
        ->where('transactions.type', 'sell')
        ->whereDate('transactions.transaction_date', $date)
        ->select(['transactions.entry_no','transactions.invoice_no', 'cl.account_no', 'cl.account_name', 'transactions.final_total'])->get();

        $bank_sales = Transaction::join('contact_ledgers as cl', 'transactions.account_id', '=', 'cl.id')
        ->join('transaction_payments as tp', 'transactions.id', '=', 'tp.transaction_id')
        ->where('tp.method', 'bank_transfer')
        ->where('transactions.type', 'sell')
        ->whereDate('transactions.transaction_date', $date)
        ->select(['transactions.entry_no','transactions.invoice_no', 'cl.account_no', 'cl.account_name', 'transactions.final_total'])->get();

        $deposits = TransactionPayment::join('bank_transactions as bt', 'transaction_payments.transaction_id', '=', 'bt.id')
        ->join('contact_ledgers as cl', 'bt.bank_id', '=', 'cl.id')
        ->where('transaction_payments.type', 'deposit')->where('transaction_payments.paid_on', $date)
        ->select(['bt.ref_no', 'cl.account_no', 'cl.account_name', 'bt.source_name', 'transaction_payments.amount'])->get();

        
        return view('accounts.daybook', compact('bank_sales', 'deposits','vat_purchase', 'purchase_vat_control', 'purchases', 'receipts', 'general_receipts','vat_sale', 'vat_control', 'general_payments', 'credit_purchases', 'credit_sales'));
    }

    
}
