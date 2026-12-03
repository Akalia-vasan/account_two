<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Transaction;

use App\Models\Purchase;
use App\Models\TransactionSellLine;
use App\Models\SaleReturnLine;
use App\Models\Store;
use App\Models\ProductStock;
use App\Models\PurchaseLine;
use App\Models\Product;
use App\Models\Currency;
use App\Models\Unit;
use DB;
use Yajra\DataTables\Facades\DataTables;

class SaleReturnController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('sale-return.view') && !auth()->user()->can('sale-return.create')) {
            abort(403, 'Unauthorized action.');
        }
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date') && $request->get('end_date') != 'undefined' ? $request->get('end_date') : $request->get('start_date');
        $transactions = Transaction::orderBy('transactions.id','DESC')
        ->leftJoin(
                        'stores',
                        'stores.id',
                        '=',
                        'transactions.store_id'
                    )
       ->leftJoin('contact_ledgers', 'transactions.account_id', '=', 'contact_ledgers.id')
        ->where('transactions.type', 'sell_return')
        ->whereIn('transactions.status', ['final'])
        ->select([
            'transactions.id',
            'transactions.invoice_no',
            
            'transactions.transaction_date',
            'stores.name',
            'contact_ledgers.account_name',
            'transactions.final_total',
            'transactions.store_id',
        ])->groupBy('transactions.id');
        
        $permitted_locations = auth()->user()->permitted_locations();
        if ($permitted_locations != 'all') {
            $transactions->whereIn('transactions.store_id', $permitted_locations);
        }
        if(!empty($start_date) && !empty($end_date))
        {
            $transactions->whereDate('transactions.transaction_date', '>=', $start_date)->whereDate('transactions.transaction_date', '<=', $end_date);
        }
        $transactions = $transactions->get();
        
        if (request()->ajax()) {
            return Datatables::of($transactions)
            ->addColumn(
                'action',
                '<a href="{{action(\'SaleReturnController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
               '
            )
          
            ->editColumn(
                'grand_total',
                '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="{{$final_total}}">{{$final_total}}</span>'
            )
           
            ->addColumn('total_qty', function($row){
                $total_qty = SaleReturnLine::where('transaction_id', $row->id)->sum('quantity');
                return $total_qty;
            })
            ->rawColumns(['action','grand_total', 'total_qty'])
            ->make(true);
        }
        return view('sale-return.index');
    }

    public function create()
    {
        if (!auth()->user()->can('sale-return.create')) {
            abort(403, 'Unauthorized action.');
        }
       $stores = Store::all();
       $ref_no = $this->generateRefNo();

        return view('sale-return.create', compact('stores', 'ref_no'));
    }

    public function generateRefNo()
    {
        $prefix = 'IN';
        $count = Transaction::where('type', 'sell_return')->count() + 1;
        $ref_digits =  str_pad($count, 5, 0, STR_PAD_LEFT);

        $ref_number = date('y') . date('M').'_SR_'. $ref_digits;

        return $ref_number;
    }


    public function getInvoice()
    {
        if (request()->ajax()) {
            $term = request()->input('term', '');
            $invoices = Transaction::join('transaction_sell_lines as ts', 'transactions.id', '=', 'ts.transaction_id')
                ->where('transactions.is_direct_sale', 0)
                ->where('transactions.type', 'sell')
                ->where('transactions.status', 'final');
                
            if (!empty($term)) {
                $invoices->where(function ($query) use ($term) {
                    $query->where('transactions.invoice_no', 'like', "%{$term}%");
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
            $output['html_content'] =  view('bill_adjustment.partial.product_row')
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

    public function store(Request $request)
    {
        if (!auth()->user()->can('sale-return.create')) {
            abort(403, 'Unauthorized action.');
        }
   
        try {
            $ref = $request->ref_no;
            $old_transaction = Transaction::where('id', $request->tra_id)
                                        ->first();
            $old_transaction->is_return = 1;
            $old_transaction->save();                            
            $transaction_data = $request->only([ 'ref_no', 'status', 'location_id', 'contact_id','entry_no',
            'transaction_date', 'total_before_tax', 'discount_type', 'discount_amount','tax_id', 
            'tax_amount', 'final_total', 'details']);

            $exchange_rate = 1;
            $user_id = auth()->user()->id;
            $currency_details = $this->purchaseCurrencyDetails();

            //unformat input values
            $transaction_data['tax_before_total'] = $this->num_uf($transaction_data['total_before_tax'], $currency_details)*$exchange_rate;

            $transaction_data['invoice_no'] = $transaction_data['entry_no'];
            $transaction_data['account_id'] = $old_transaction->account_id;
            $transaction_data['final_total'] = $this->num_uf($transaction_data['final_total'], $currency_details)*$exchange_rate;

            $transaction_data['created_by'] = $user_id;
            $transaction_data['cn_no'] = $this->generateCN();
            $transaction_data['type'] = 'sell_return';
            $transaction_data['status'] = 'final';
            $transaction_data['payment_status'] = 'paid';
            $transaction_data['transaction_date'] = date('Y-m-d h:i:s', strtotime($transaction_data['transaction_date']));
            $transaction_data['parent_id'] = $old_transaction->id;
            
            $transaction = Transaction::create($transaction_data);
                            

            $return_ids = explode(",",$request->return_id[0]);                      
            $edit_purchase_lines = TransactionSellLine::whereIn('id', $return_ids)->get();
            DB::beginTransaction();
            $purchases = $request->purchases;
            foreach ($edit_purchase_lines as $purchase_line) {
                foreach ($purchases as $purchase) {
                    
                    if($purchase_line->product_id == $purchase['product_id'])
                    {
                        
                        $purchase_line->is_return = 1;
                        $purchase_line->save();

                        $line = new SaleReturnLine();
                        $line->transaction_id = $transaction->id;
                        $line->product_id = $purchase_line->product_id;
                        $line->quantity = $purchase['quantity'];
                        $line->unit_price =  $this->num_uf($purchase['purchase_price'], $currency_details)*$exchange_rate;
                        $line->removed_sale_line = $purchase_line->id;
                        $line->save();
                        // $this->incrementProductQuantity(
                        //     $purchase_line->product_id,
                        //     $purchase_line->store_id,
                        //     $quantity
                        // );
                    }
                    
                }
            }


            DB::commit();

            $output = ['success' => true,
                        'msg' => __('lang_v1.purchase_delete_success')
                    ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => $e->getMessage()
                        ];
        }

        return redirect('/sale-returns/'.$transaction->id);
    }

    private function incrementProductQuantity($product_id, $location_id, $new_quantity, $old_quantity = 0)
    {
        $qty_difference = $new_quantity - $old_quantity;

        $product = Product::find($product_id);

        ProductStock::where('product_id', $product_id)
        ->where('location_id', $location_id)
        ->increment('qty_available', $qty_difference);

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


    public function getReturnDetails($transaction_id)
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
            $output['html_content'] =  view('sale-return.partial.product_row')
                        ->with(compact('sell_details', 'row_count', 'invoice','currency_details', 'account'))
                        ->render();
        

        return $output;
    }

    public function show($id)
    {
        if (!auth()->user()->can('sale-return.view')) {
            abort(403, 'Unauthorized action.');
        }
        $transaction = Transaction::where('id', $id)
                                        ->first();
        return view('sale-return.show', compact('transaction'));

    }

     public function generateCN()
    {
        $prefix = 'CN';
        $count = Transaction::where('type', 'sell_return')->count() + 1;
        $ref_digits =  str_pad($count, 5, 0, STR_PAD_LEFT);

        $ref_number = 'CN-'. $ref_digits;

        return $ref_number;
    }

    
}
