<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Representative;
use App\Models\Store;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Currency;
use App\Models\Transaction;
use App\Models\TransactionPayment;
use App\Models\TransactionSellLine;
use App\Models\Tax;
use Carbon\Carbon;
use App\Models\ProductStock;
use App\Models\ContactLedger;
use DB;
use Yajra\DataTables\Facades\DataTables;

class QuatationController extends Controller
{
    public function __construct()
    {
        $this->dummyPaymentLine = ['method' => 'credit', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '', 'cheque_due_date' => '', 'cheque_issued_date' => '',
        'is_return' => 0, 'transaction_no' => ''];
    }
    public function index()
    {
        if (!auth()->user()->can('quotation.view') && !auth()->user()->can('quotation.create')) {
            abort(403, 'Unauthorized action.');
        }
        $sells = Transaction::orderBy('transactions.id', 'DESC')
        ->where('transactions.type', 'sell')
        ->where('transactions.status', 'draft')
        ->where('transactions.is_direct_sale', 0)
        ->leftJoin('contact_ledgers', 'transactions.account_id', '=', 'contact_ledgers.id')
        ->select(
            'transactions.id',
            'transactions.transaction_date',
            'transactions.invoice_no',
            'transactions.bill_no',
            'contact_ledgers.account_name',
            'transactions.final_total',
        )->get();
        if (request()->ajax()) {
            return Datatables::of($sells)
            ->addColumn(
                'action',
                '
                @can("quotation.view")
                <a href="{{action(\'QuatationController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
               '
            )
            ->addColumn('total_paid', function($row){
                $total_paid = TransactionPayment::where('type', 'sell')->where('transaction_id', $row->id)->sum('amount');
                return '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="'.$total_paid.'">'.$total_paid.'</span>';
            })
            ->addColumn('due', function($row){
                $total_paid = TransactionPayment::where('type', 'sell')->where('transaction_id', $row->id)->sum('amount');
                $due = $row->final_total - $total_paid;
                return '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="'.$due.'">'.$due.'</span>';
            })
            ->addColumn('total_qty', function($row){
                $total_qty = TransactionSellLine::where('transaction_id', $row->id)->sum('quantity');
                return $total_qty;
            })
            ->editColumn(
                'final_total',
                '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="{{$final_total}}">{{$final_total}}</span>'
            )
            ->rawColumns(['action', 'final_total','total_paid','due', 'total_qty'])
            ->make(true);
        }
        return view('quatation.index');
    }

    public function create()
    {
        if (!auth()->user()->can('quotation.create')) {
            abort(403, 'Unauthorized action.');
        }
        $stores = Store::all();
        $invoice_no = $this->generateInvoice();
        $ledgers = ContactLedger::orderBy('id')->get();
        return view('quatation.create', compact('stores', 'invoice_no', 'ledgers'));
    }

    public function generateInvoice()
    {
       $prefix = 'QU';
        $count = Transaction::where('type', 'sell')->where('status', 'draft')->count() + 1;
        $ref_digits =  str_pad($count, 5, 0, STR_PAD_LEFT);

        $ref_number = date('y') . date('M') . '_JTLQ_'. $ref_digits;

        return $ref_number;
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

    public function store(Request $request)
    {
        if (!auth()->user()->can('quotation.create')) {
            abort(403, 'Unauthorized action.');
        }
        $input = $request->except('_token');
        $discount = [
            'discount_type' => 'percentage',
            'discount_amount' => 0
        ];


        if (empty($request->input('transaction_date'))) {
            $input['transaction_date'] =  Carbon::now();
        } else {
            $input['transaction_date'] = $this->uf_date($request->input('transaction_date'));
        }
        

        $transaction = new Transaction();
        // $transaction->store_id = $input['store_id'];
        $transaction->type = 'sell';
        $transaction->status = 'draft';
        
        // $transaction->total_before_tax = $invoice_total['total_before_tax'];
        $transaction->transaction_date = $input['transaction_date'];
        $transaction->tax_id = $input['tax_rate_id'] ?? null;
        $transaction->entry_no = $input['invoice_no'] ;
        $transaction->quotation_no = $input['invoice_no'];
        $transaction->invoice_no = $input['invoice_no'];
        $transaction->bill_no = null;
        $transaction->credit_type = $input['credit_type'];
        $transaction->sale_type = $input['sale_type'] ?? null;
        $transaction->account_type = $input['account_type'] ?? null;
        $transaction->account_id = $input['account_id'];
        $transaction->rep_id = $input['rep_id'] ?? null;
     
        $transaction->vat_type = $input['vat_type'];
        $transaction->discount_type = 'percentage';
        $transaction->discount = $this->num_uf(0);
        $transaction->tax_amount = $this->num_uf($input['tax_calculation_amount']);
        $transaction->final_total = $this->num_uf($input['final_total']);
        $transaction->tax_before_total = $this->num_uf($input['final_total']);
        $transaction->created_by = auth()->user()->id;
        $transaction->details = $request->details;
        $transaction->save();

        $this->createOrUpdateSellLines($input['currency'], $transaction, $input['purchases']);
       
       

        
        return redirect('quatations/'.$transaction->id);
    }

    



    public function createOrUpdateSellLines($currency, $transaction, $products, $return_deleted = false)
    {
        $lines_formatted = [];
        $modifiers_array = [];
        $edit_ids = [0];
        $modifiers_formatted = [];
        foreach ($products as $product) {

                $line = [
                    'currency' => $currency,
                    'product_id' => $product['product_id'],
                    'store_id' => $product['store_id'],
                    'unit_id' => $product['unit_id'] ?? null,
                    'quantity' => $this->num_uf($product['quantity']),
                    'discount' => !empty($product['line_discount_amount']) ? $this->num_uf($product['line_discount_amount']) : 0,
                    'unit_price' => !empty($product['unit_price']) ? $this->num_uf($product['unit_price']) : 0,
                    'item_tax' => isset($product['item_tax']) ? $this->num_uf($product['item_tax']) : 0,
                    'line_total' => !empty($product['line_total']) ? $this->num_uf($product['line_total']) : ''
                ];
                $lines_formatted[] = new TransactionSellLine($line);
        }

        if (!is_object($transaction)) {
            $transaction = Transaction::findOrFail($transaction);
        }

        //Delete the products removed and increment product stock.
        $deleted_lines = [];
        if (!empty($edit_ids)) {
            $deleted_lines = TransactionSellLine::where('transaction_id', $transaction->id)->whereNotIn('id', $edit_ids)->select('id')->get()->toArray();
            $this->deleteSellLines($deleted_lines);
        }
        if (!empty($lines_formatted)) {
            
            $transaction->sell_lines()->saveMany($lines_formatted);
            
        }


        if ($return_deleted) {
            return $deleted_lines;
        }
        return true;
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
    public function deleteSellLines($transaction_line_ids)
    {
        if (!empty($transaction_line_ids)) {
            $sell_lines = TransactionSellLine::whereIn('id', $transaction_line_ids)
                ->get();

            

            TransactionSellLine::whereIn('id', $transaction_line_ids)
                ->delete();
        }
    }


    public function show($id)
    {
        $purchase = Transaction::where('id', $id)
        ->where('type', 'sell')
        ->with(['sell_lines','customer', 'sell_lines.product'])->first();
        $total = $purchase->final_total;
        
        return view('quatation.show', compact('purchase', 'total'));
    }

    public function getPurchaseEntryRow(Request $request)
    {
        if (request()->ajax()) {
            $product_id = $request->input('product_id');

            
            if (!empty($product_id)) {
                $row_count = $request->input('row_count');
                $account = $request->input('account_type');
                $product = Product::where('id', $product_id)
                                    ->first();
                                    $type = $request->input('type') ?? '';
                $currency_details = $this->purchaseCurrencyDetails();
                $stores = Store::pluck('name', 'id');
                $units =  Unit::pluck('description', 'id');
                $taxes =  Tax::get();
                return view('quatation.product_row')
                    ->with(compact(
                        'product',
                        'row_count',
                        'currency_details', 'stores', 'units', 'taxes', 'type'
                    ));
                
            }
        }
    }
}
