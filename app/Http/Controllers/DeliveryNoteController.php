<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Currency;
use App\Models\Store;
use App\Models\Transaction;
use App\Models\TransactionPayment;
use App\Models\TransactionSellLine;
use App\Models\DeliveryNoteLine;
use App\Models\Tax;
use Carbon\Carbon;
use App\Models\ProductStock;
use DB;
use Yajra\DataTables\Facades\DataTables;
class DeliveryNoteController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('delivery-note.view') && !auth()->user()->can('delivery-note.create')) {
            abort(403, 'Unauthorized action.');
        }
        $notes = Transaction::orderBy('transactions.id', 'DESC')
        ->where('transactions.type', 'deliver_note')
        ->leftJoin('contact_ledgers', 'transactions.account_id', '=', 'contact_ledgers.id')
        ->leftJoin('transactions as pt', 'pt.id', '=', 'transactions.parent_id')
        ->select(
            'transactions.id',
            'transactions.transaction_date',
            'pt.bill_no',
            'transactions.parent_id',
            'pt.invoice_no as ref',

            'transactions.purchase_order_no',
            'transactions.invoice_no',
            'transactions.m_aod_no',
            'contact_ledgers.account_name',
            'pt.final_total',
        )->get();
        if (request()->ajax()) {
            return Datatables::of($notes)
            ->addColumn(
                'action',
                '
                @can("delivery-note.view")
                <a href="{{action(\'DeliveryNoteController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("delivery-note.print")
                <a href="#" class="print-invoice" data-href="{{action(\'DeliveryNoteController@printInvoice\', [$id])}}" ><i class="fa fa-print" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
               '
            )
            ->addColumn('total_qty', function($row){
                $total_qty = TransactionSellLine::where('transaction_id', $row->parent_id)->sum('quantity');
                return $total_qty;
            })
            ->editColumn(
                'final_total',
                '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="{{$final_total}}">{{$final_total}}</span>'
            )
            ->rawColumns(['action', 'final_total','total_paid','due', 'total_qty'])
            ->make(true);
        }
        return view('delivery-note.index');
    }

    public function create()
    {
        if (!auth()->user()->can('delivery-note.create')) {
            abort(403, 'Unauthorized action.');
        }
        $invoice = Transaction::orderBy('id', 'DESC')->where('type', 'deliver_note')
                            ->where('status', 'final')->first();
        return view('delivery-note.create', compact('invoice'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('delivery-note.create')) {
            abort(403, 'Unauthorized action.');
        }
        $input = $request->except('_token');
        


        if (empty($request->input('transaction_date'))) {
            $input['transaction_date'] =  Carbon::now();
        } else {
            $input['transaction_date'] = $this->uf_date($request->input('transaction_date'));
        }
        $invoice = Transaction::find($input['invoice_id']);

        $transaction = new Transaction();
        $transaction->store_id = $invoice->store_id;
        $transaction->type = 'deliver_note';
        $transaction->status = 'final';
        
        // $transaction->total_before_tax = $invoice_total['total_before_tax'];
        $transaction->transaction_date = $input['transaction_date'];
        $transaction->tax_id = $input['tax_rate_id'] ?? null;
        $transaction->entry_no = $input['entry_no'];
        $transaction->purchase_order_no = $input['purchase_order_no'] ?? null;
        $transaction->m_aod_no = $input['m_aod_no'] ?? null;
        $transaction->invoice_no = $input['invoice_no'];
        $transaction->bill_no = $input['bill_no'] ?? null;
        $transaction->credit_type = $input['credit_type'] ?? null;
        $transaction->sale_type = $input['sale_type'] ?? null;
        $transaction->account_type = $input['account_type'] ?? null;
        $transaction->account_id = $invoice->account_id;
        $transaction->rep_id = $input['rep_id'] ?? null;
        $transaction->vat_type = $input['vat_type'] ?? null;
        $transaction->created_by = auth()->user()->id;
        $transaction->parent_id = $invoice->id;
        $transaction->save();

        $purchases = $request->purchases;
        $return_ids = explode(",",$request->return_id[0]); 
    
        $edit_purchase_lines = TransactionSellLine::whereIn('id', $return_ids)->get();
        foreach ($edit_purchase_lines as $purchase_line) {
            foreach ($purchases as $purchase) {
                
                if($purchase_line->id == $purchase['line_id'])
                {
                    $purchase_line->is_deliver = 1;
                    $purchase_line->save();

                    $line = new DeliveryNoteLine();
                    $line->transaction_id = $transaction->id;
                    $line->product_id = $purchase_line->product_id;
                    $line->sale_line = $purchase_line->id;
                    $line->invoice_quantity = $this->num_uf($purchase['qty']) ?? 0;
                    $line->issue_quantity =  $this->num_uf($purchase['issue_qty']) ?? 0;
                    $line->balance_quantity = $this->num_uf($purchase['balance_qty']) ?? 0;
                    $line->save();

                    ProductStock::where('product_id', $purchase_line->product_id)
                    ->where('store_id', $purchase_line['store_id'])
                    ->decrement('qty_available', $purchase['issue_qty']);
                }
                
            }
        }
        $receipt = $this->receiptContent($transaction->store_id, $transaction->id);
        $msg = 'success';
        $output = ['success' => 1, 'msg' => $msg, 'receipt' => $receipt];
        return $output;
    }

    private function receiptContent(
        $location_id,
        $transaction_id,
        $printer_type = null
    ) {
    
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
        $transaction = Transaction::where('id', $transaction_id)
        ->with(['delivery_lines', 'delivery_lines.product'])->first();
        $location_details = Store::find($location_id);
        $old_invoice = Transaction::find($transaction->parent_id);

        $output['is_enabled'] = true;
        $layout = 'receipt';
            $output['html_content'] = view('delivery-note.receipt', compact('transaction', 'location_details', 'old_invoice'))->render();    
        return $output;
    }

    public function uf_date($date, $time = false)
    {
        $date_format = 'Y-m-d';
        $mysql_format = 'Y-m-d';
        if ($time) {
            if (session('business.time_format') == 12) {
                $date_format = $date_format . ' h:i A';
            } else {
                $date_format = $date_format . ' H:i';
            }
            $mysql_format = 'Y-m-d H:i:s';
        }

        return Carbon::createFromFormat($date_format, $date)->format($mysql_format);
    }

    private function num_uf($input_number, $currency_details = [])
    {
        $thousand_separator  = '';
        $decimal_separator  = '';

        if (!empty($currency_details)) {
            $thousand_separator = $currency_details->thousand_separator;
            $decimal_separator = $currency_details->decimal_separator;
        } else {
            $thousand_separator = ',';
            $decimal_separator = '.';
        }

        $num = str_replace($thousand_separator, '', $input_number);
        $num = str_replace($decimal_separator, '.', $num);

        return (float)$num;
    }
    public function getInvoice()
    {
        if (request()->ajax()) {
            $term = request()->input('term', '');
            $invoices = Transaction::join('transaction_sell_lines as ts', 'transactions.id', '=', 'ts.transaction_id')
                // ->where('transactions.is_direct_sale', 0)
                ->where('transactions.type', 'sell')
                ->where('transactions.status', 'final')
                ->where('ts.is_return', 0);
                
            if (!empty($term)) {
                $invoices->where(function ($query) use ($term) {
                    $query->where('transactions.invoice_no', 'like', "%{$term}%");
                    $query->orWhere('transactions.bill_no', 'like', "%{$term}%");
                });
            }
            

           
            $invoices = $invoices->select(
            'transactions.id as transaction_id',
            'transactions.entry_no',
            'transactions.invoice_no',
            'transactions.final_total as total',
            'transactions.payment_status'
            )->groupBy('transactions.id')->get();

            return json_encode($invoices);
        }
    }

    public function getInvoiceDetails($transaction_id)
    {
        $output = [];
        $sell_details = TransactionSellLine::
                        join(
                            'products AS p',
                            'transaction_sell_lines.product_id',
                            '=',
                            'p.id'
                        )
                        ->where('transaction_sell_lines.transaction_id', $transaction_id)
                        ->get();
                $invoice = Transaction::where('transactions.type', 'sell')
                            ->where('transactions.status', 'final')
                            ->where('transactions.id', $transaction_id)->first();
            $currency_details = $this->purchaseCurrencyDetails();
            $row_count = $sell_details->count();
            $output['success'] = true;
            $output['sell_details'] = $sell_details;
            $output['invoice'] = $invoice;
            $account = $invoice->customer;
            $output['account'] = $account;
            $output['html_content'] =  view('delivery-note.partial.product_row')
                        ->with(compact('sell_details', 'row_count', 'invoice','currency_details', 'account'))
                        ->render();
        

        return $output;
    }

    public function purchaseCurrencyDetails()
    {
        $output = [
            'purchase_in_diff_currency' => false,
            'p_exchange_rate' => 1,
        ];

        
        $currency = Currency::find(111);
        $output['thousand_separator'] = $currency->thousand_separator;
        $output['decimal_separator'] = $currency->decimal_separator;
        $output['symbol'] = $currency->symbol;
        $output['code'] = $currency->code;
        $output['name'] = $currency->currency;

        return (object)$output;
    }

    public function show($id)
    {
        $purchase = Transaction::where('id', $id)
        ->where('type', 'deliver_note')
        ->with(['delivery_lines', 'delivery_lines.product', 'customer'])->first();
        $old_invoice = Transaction::find($purchase->parent_id);
        return view('delivery-note.show', compact('purchase', 'old_invoice'));
    }

    public function printInvoice($id)
    {
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
                $transaction = Transaction::where('id', $id)
                ->where('type', 'deliver_note')
                ->with(['delivery_lines', 'delivery_lines.product', 'customer'])->first();
                $old_invoice = Transaction::find($transaction->parent_id);

                $location_details = Store::find($transaction->store_id);
        
                $output['is_enabled'] = true;
                $output['success'] = 1;
                $layout = 'receipt';
                    $output['html_content'] = view('delivery-note.receipt', compact('transaction', 'location_details', 'old_invoice'))->render();
       
        return $output;
    }
}
