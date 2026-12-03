<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionSellLine;

class TransactionReportController extends Controller
{
    public function index()
    {
        return view('reports.transaction.sscl_filter');
    }
    public function sscl()
    {
        if (!auth()->user()->can('sscl_report.view')) {
            abort(403, 'Unauthorized action.');
        }
        $startDate = request()->get('startDate');
        $endDate = request()->get('endDate');
        $q = TransactionSellLine::where('transactions.type', 'sell')
        ->join('transactions', 'transaction_sell_lines.transaction_id', '=', 'transactions.id')
         ->join('products', 'transaction_sell_lines.product_id', '=', 'products.id')
        ->join('contact_ledgers', 'transactions.account_id', '=', 'contact_ledgers.id')
        ->where('transactions.is_direct_sale', 0)
        ->whereIn('products.type', [2, 3])
        ->select(['transaction_sell_lines.id', 'transactions.invoice_no', 'transaction_sell_lines.line_total', 'transactions.bill_no', 'products.name', 'transactions.transaction_date', 'transactions.account_id', 'products.wholesale_price as final_total', 'products.type as product_type', 'transaction_sell_lines.quantity', 'contact_ledgers.account_name', 'contact_ledgers.vat_no'])
        ->groupBy('transaction_sell_lines.id');

        if (!empty($startDate) && !empty($endDate)) {
            $q->whereDate('transactions.transaction_date', '>=', $startDate)->whereDate('transactions.transaction_date', '<=', $endDate);
        }
        $transactions = $q->paginate(25);

        $transactions->getCollection()->transform(function($item) {
            $vat_amount = $item->line_total * 0.18;

            $sscl_amount_first_line = $item->line_total / 118;
            $sscl_amount_second_line = $sscl_amount_first_line * 100;

            

           $sscl_amount = 0;

            if ($item->product_type == 2) {
                $sscl_amount_third_line = $sscl_amount_second_line * 0.5;
                $sscl_amount = $sscl_amount_third_line * 0.025;
            } else {
                $sscl_amount_third_line = $sscl_amount_second_line * 0.85;
                $sscl_amount = $sscl_amount_third_line * 0.025;
            }

            return [
                'id' => $item->id,
                'invoice_no' => $item->invoice_no,
                'bill_no' => $item->bill_no,
                'product_name' => $item->name,
                'product_type' => $item->product_type,
                'transaction_date' => date('Y-m-d', strtotime($item->transaction_date)),
                'account_id' => $item->account_id,
                'final_total' => $item->line_total,
                'vat_amount' => $vat_amount,
                'sscl_amount' => $sscl_amount,
                'account_name' => $item->account_name,
                'vat_no' => $item->vat_no

            ];

        });

            
        
        return view('reports.transaction.sscl_report', compact('transactions'));
    }

    public function printSSCL()
    {
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
       $startDate = request()->get('startDate');
        $endDate = request()->get('endDate');
        $q = TransactionSellLine::where('transactions.type', 'sell')
        ->join('transactions', 'transaction_sell_lines.transaction_id', '=', 'transactions.id')
         ->join('products', 'transaction_sell_lines.product_id', '=', 'products.id')
        ->join('contact_ledgers', 'transactions.account_id', '=', 'contact_ledgers.id')
        ->whereIn('products.type', [2, 3])
        ->select(['transaction_sell_lines.id', 'transactions.invoice_no', 'transaction_sell_lines.line_total', 'transactions.bill_no', 'products.name', 'transactions.transaction_date', 'transactions.account_id', 'products.wholesale_price as final_total', 'products.type as product_type', 'transaction_sell_lines.quantity', 'contact_ledgers.account_name', 'contact_ledgers.vat_no'])
        ->groupBy('transaction_sell_lines.id');

        if (!empty($startDate) && !empty($endDate)) {
            $q->whereDate('transactions.transaction_date', '>=', $startDate)->whereDate('transactions.transaction_date', '<=', $endDate);
        }
        $transactions = $q->get();
        $transactions->transform(function($item) {
            $vat_amount = $item->line_total * 0.18;

            $sscl_amount_first_line = $item->line_total / 118;
            $sscl_amount_second_line = $sscl_amount_first_line * 100;

            

           $sscl_amount = 0;

            if ($item->product_type == 2) {
                $sscl_amount_third_line = $sscl_amount_second_line * 0.5;
                $sscl_amount = $sscl_amount_third_line * 0.025;
            } else {
                $sscl_amount_third_line = $sscl_amount_second_line * 0.85;
                $sscl_amount = $sscl_amount_third_line * 0.025;
            }

            return [
                'id' => $item->id,
                'invoice_no' => $item->invoice_no,
                'bill_no' => $item->bill_no,
                'product_name' => $item->name,
                'product_type' => $item->product_type,
                'transaction_date' => date('Y-m-d', strtotime($item->transaction_date)),
                'account_id' => $item->account_id,
                'final_total' => $item->line_total,
                'vat_amount' => $vat_amount,
                'sscl_amount' => $sscl_amount,
                'account_name' => $item->account_name,
                'vat_no' => $item->vat_no

            ];
        });
        $output['is_enabled'] = true;
        $layout = 'receipt';
            $output['html_content'] = view('reports.transaction.receipt', compact('transactions'))->render();    
        return $output;
    }
}
