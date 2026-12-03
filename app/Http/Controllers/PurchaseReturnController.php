<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Currency;
use App\Models\Transactions;
use App\Models\Tax;
use App\Models\ProductStock;
use App\Models\PurchaseLine;
use App\Models\Purchase;
use App\Models\TransactionPayment;
use App\Models\BusinessLocation;
use App\Models\Business;
use App\Models\PurchaseReturnLine;
use App\Models\Unit;
use App\Models\Store;
use DB;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
class PurchaseReturnController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('purchase-return.create') && !auth()->user()->can('purchase-return.view')) {
            abort(403, 'Unauthorized action.');
        }

        $purchases = Purchase::orderBy('purchases.id', 'DESC')
        ->leftJoin('contact_ledgers', 'purchases.account_id', '=', 'contact_ledgers.id')
        ->where('purchases.main_status', 'received')
        ->where('purchases.status', 'return')
        ->select(
            'purchases.id',
            'purchases.transaction_date',
            'purchases.purchase_no',
            'purchases.old_purchase_no',
            'contact_ledgers.account_name',
            'purchases.final_total'
        )->get();
        if (request()->ajax()) {
            return Datatables::of($purchases)
            ->addColumn(
                'action',
                '
                @can("purchase-return.view")
                <a href="{{action(\'PurchaseReturnController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                
               '
            )
            ->editColumn(
                'final_total',
                '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="{{$final_total}}">{{$final_total}}</span>'
            )
            ->rawColumns(['action', 'final_total'])
            ->make(true);
        }
        return view('purchase_return.index');
    }

    public function create(Request $request)
    {
        $ref_no = $this->generateReferenceNumber();

        return view('purchase_return.create', compact('ref_no'));
    }


    private function generateReferenceNumber()
    {
        $prefix = 'PR';
        $count = Purchase::where('purchases.status', 'return')->count() + 1;
        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = date('Y').strtoupper(date('M')) . '_JRTN_' . $ref_digits;

        return $ref_number;
    }

    public function getPurchase()
    {
        if (request()->ajax()) {
            $term = request()->term;
            if (empty($term)) {
                return json_encode([]);
            }
            $q = Purchase::
                where('status', 'local')
                ->where('main_status', 'received')
                ->where(function ($query) use ($term) {
                    $query->where('grn_no', 'like', '%' . $term .'%');;
                })
                
                ->select(
                    'id as product_id',
                    'grn_no as purchase_no',
                    'payment_status',
                    'final_total',
                );

            
            $transactions = $q->get();
            
            $transactions_array = [];
            foreach ($transactions as $transaction) {
                $transactions_array[$transaction->product_id]['name'] = $transaction->purchase_no;
                $transactions_array[$transaction->product_id]['sku'] = $transaction->final_total;
                $transactions_array[$transaction->product_id]['payment_status'] = $transaction->payment_status;
            }

            $result = [];
            $i = 1;
            $no_of_records = $transactions->count();
            if (!empty($transactions_array)) {
                foreach ($transactions_array as $key => $value) {
                    $result[] = [ 'id' => $i,
                                    'text' => $value['name'] . ' - ' . $value['sku'],
                                    'payment_status' => $value['payment_status'],
                                    'transaction_id' => $key
                                ];
                    $name = $value['name'];
                    $i++;
                }
            }
            return json_encode($result);
        }
    }

    public function getPurchaseEntryRow(Request $request)
    {
        if (request()->ajax()) {
            $transaction_id = $request->input('transaction_id');

            
            if (!empty($transaction_id)) {
                $row_count = $request->input('row_count');
                $transaction = Purchase::where('id', $transaction_id)
                ->with(
                    'account',
                    'lines_of_purchase',
                    'lines_of_purchase.product'
                )
                ->first();
                $stores = Store::pluck('name', 'id');
                $units =  Unit::pluck('description', 'id');
                $currency_details = $this->purchaseCurrencyDetails();
                return view('purchase_return.partial.row_data_form')
                    ->with(compact(
                        'transaction',
                        'row_count',
                        'currency_details','stores', 'units'
                    ));
                
            }
        }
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
        if (!auth()->user()->can('purchase-return.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $old_transaction = Purchase::find($request->purchase_id);
            $transaction_data = $request->only([ 'purchase_no', 'location_id', 'contact_id',
            'transaction_date', 'final_total', 'details']);
            $return_ids = explode(",",$request->return_id[0]);  
            


            $exchange_rate = 1;
            $user_id = auth()->user()->id;
            $currency_details = $this->purchaseCurrencyDetails();

            $final_total = $transaction_data['final_total'];
            $tax_amount = 0;

            if($old_transaction->tax_id != null)
            {
                $tax = Tax::find($old_transaction->tax_id);
                $tax_amount = $this->num_uf($transaction_data['final_total']) * (18 / 100);
                $final_total = $this->num_uf($transaction_data['final_total']) + $tax_amount;
            }
            

            //unformat input values
            $transaction_data['main_status'] = 'received';
            $transaction_data['account_id'] = $old_transaction->account_id;
            $transaction_data['final_total'] = $this->num_uf($final_total, $currency_details)*$exchange_rate;
            $transaction_data['tax_amount'] = $this->num_uf($tax_amount, $currency_details)*$exchange_rate;

            $transaction_data['created_by'] = $user_id;
            $transaction_data['status'] = 'return';
            $transaction_data['payment_status'] = 'paid';
            $transaction_data['transaction_date'] = date('Y-m-d h:i:s', strtotime($transaction_data['transaction_date']));
            $transaction_data['purchase_id'] = $old_transaction->id;
            $transaction_data['old_purchase_no'] = $old_transaction->purchase_no;
            $transaction = Purchase::create($transaction_data);
                            

            $edit_purchase_lines = PurchaseLine::whereIn('id', $return_ids)->get();
        
            $purchases = $request->purchases;
            foreach ($edit_purchase_lines as $purchase_line) {
                foreach ($purchases as $purchase) {
                    
                    if($purchase_line->product_id == $purchase['product_id'])
                    {
                        $purchase_line->is_return = 1;
                        $purchase_line->save();

                        $line = new PurchaseReturnLine();
                        $line->transaction_id = $transaction->id;
                        $line->product_id = $purchase_line->product_id;
                        $line->quantity = $purchase['rtn_quantity'];
                        $line->unit_price =  $this->num_uf($purchase['rate'], $currency_details)*$exchange_rate;
                        $line->removed_purchase_line = $purchase_line->id;
                        $line->save();
                        $this->decreaseProductQuantity(
                            $purchase_line->product_id,
                            $purchase_line->store_id,
                            $purchase['quantity']
                        );
                    }
                    
                }
            }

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

        return redirect('/purchase-returns');
    }
    
    private function decreaseProductQuantity($product_id, $location_id, $new_quantity, $old_quantity = 0)
    {
        $qty_difference = $new_quantity - $old_quantity;

        $product = Product::find($product_id);

        $stock = ProductStock::where('product_id', $product_id)
        ->where('store_id', $location_id)->first();

        if($stock->qty_available >=  $qty_difference)
        {
            $stock->decrement('qty_available', $qty_difference);
        }
        if($stock->qty_available <  $qty_difference)
        {
            $stock->qty_available = 0;
            $stock->save();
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

    public function show($id)
    {
        if (!auth()->user()->can('purchase-return.view')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::where('id', $id)
                    ->with(['account', 'lines_of_purchase_return', 'lines_of_purchase_return.purchase_line'])->first();

              
        return view('purchase_return.show', compact('purchase'));

    }

}
