<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionSellLine;
use App\Models\ProductStock;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Store;
use App\Models\Currency;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
class StockTransferController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('transfer.view') && !auth()->user()->can('transfer.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $start_date = $request->get('start_date');
            $end_date = $request->get('end_date') && $request->get('end_date') != 'undefined' ? $request->get('end_date') : $request->get('start_date');

            $stock_transfers = Transaction::join(
                'stores AS l1',
                'transactions.store_id',
                '=',
                'l1.id'
            )
                    ->join('transactions as t2', 't2.transfer_parent_id', '=', 'transactions.id')
                    ->join(
                        'stores AS l2',
                        'transactions.store_id',
                        '=',
                        'l2.id'
                    )
                    ->where('transactions.type', 'sell_transfer')
                    ->select(
                        'transactions.id',
                        'transactions.transaction_date',
                        'transactions.invoice_no',
                        'l1.name as location_from',
                        'l2.name as location_to',
                        'transactions.final_total',
                        'transactions.id as DT_RowId'
                    );
                   
                    // $permitted_locations = auth()->user()->permitted_locations();
                    // if ($permitted_locations != 'all') {
                    //     $stock_transfers->whereIn('transactions.store_id', $permitted_locations);
                    // }
                    if(!empty($start_date) && !empty($end_date))
                    {
                        $stock_transfers->whereDate('transactions.updated_at', '>=', $start_date)->whereDate('transactions.updated_at', '<=', $end_date);
                    }
            return Datatables::of($stock_transfers)
            ->addColumn('action'
               ,'@can("transfer.view")
               <a href="{{action(\'StockTransferController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
               @endcan'
               
            )
            ->addColumn('view', function ($row) {
                $html = '<button type="button" title="' . __("View Details") . '" class="btn btn-primary btn-xs view_stock_transfer"><i class="fa fa-eye-slash" aria-hidden="true"></i></button>';

                

                return $html;
            })
                ->removeColumn('id')
                ->editColumn(
                    'final_total',
                    '<span class="display_currency" data-currency_symbol="true">{{$final_total}}</span>'
                )
                ->rawColumns(['action','final_total', 'view'])
                ->make(true);
        }

        return view('stock_transfer.index');
    }

    public function create()
    {
        if (!auth()->user()->can('transfer.create')) {
            abort(403, 'Unauthorized action.');
        }
        $business_locations = Store::forDropdown();
        $to_locations = Store::forToDropdown();
        $ref_no = $this->generateReferenceNumber();

        return view('stock_transfer.create')
                ->with(compact('to_locations','business_locations', 'ref_no'));
    }


    public function show($id)
    {
        if (!auth()->user()->can('transfer.view')) {
            abort(403, 'Unauthorized action.');
        }

        $stock_detail = Transaction::
                    where('id', $id)->with(['sell_lines','sell_lines.product', 'lines_of_purchase', 'lines_of_purchase.product',
                    'store'])->first();
        $to = Transaction::where('type', 'purchase_transfer')->where('transfer_parent_id', $id)->first();            

        return view('stock_transfer.show')
                ->with(compact('stock_detail', 'to'));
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

    public function num_f($input_number, $add_symbol = false)
    {
        $formatted = number_format($input_number, 2, session('currency')['decimal_separator'] ?? '.', session('currency')['thousand_separator'] ?? ',');

      
        return $formatted;
    }


    public function generateReferenceNumber()
    {
        $prefix = 'ST';

        $count = Transaction::where('transactions.type', 'sell_transfer')->count() + 1;
        

        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_number = $prefix .'-'. $ref_digits;

        return $ref_number;
    }

    public function getProductRow(Request $request)
    {
        if (request()->ajax()) {
            $row_index = $request->input('row_index');
            $product_id = $request->input('variation_id');
            $location_id = $request->input('location_id');

            $product = $this->getDetailsFromVariation($product_id, $location_id);
            $product->formatted_qty_available = $this->num_f($product->qty_available);
            $units =  Unit::pluck('code', 'id');
            return view('stock_transfer.partials.product_table_row')
            ->with(compact('product', 'row_index','units', 'location_id'));
        }
    }

    public function getDetailsFromVariation($product_id, $location_id = null, $tag = null, $check_qty = true)
    {
        $product = Product::find($product_id);
        $query = Product::leftjoin('product_stocks AS vld', function($join) use($tag)
                {
                    $join->on('products.id', '=', 'vld.product_id');
                })
        ->leftjoin('purchase_lines AS PL', function($join) use($tag)
                {
                    $join->on('vld.product_id', '=', 'PL.product_id');
                })
            ->leftjoin('units', 'PL.unit_id', '=', 'units.id')
            ->where('products.id', $product_id);

        //Add condition for check of quantity. (if stock is not enabled or qty_available > 0)
        if ($check_qty) {
            $query->where(function ($query) use ($location_id) {
                $query->Where('vld.qty_available', '>', 0);
            });
        }

        if (!empty($location_id)) {
            //Check for enable stock, if enabled check for location id.
            $query->where(function ($query) use ($location_id) {
                $query->where('vld.store_id', $location_id);
            });
        }

        $products = $query->select(
            "products.name as product_name",
            'products.id as product_id',
            
            'products.name as product_actual_name',
           'products.is_weight',
            'products.code as sub_sku',
            'products.unit_id as purchase_unit_id',
            'products.retail_price as default_sell_price',
            'vld.store_id',
            'vld.qty_available',
            'units.code as unit',
            'units.id as unit_id',
            
        )
            ->first();

        return $products;
    }

    public function getProducts()
    {
        if (request()->ajax()) {
            $term = request()->input('term', '');
            $store_id = request()->input('location_id', '');

            $check_qty = request()->input('check_qty', false);
            $products = Product::leftjoin('product_stocks AS VLD','products.id', '=', 'VLD.product_id')
            ->where('VLD.store_id', $store_id)->groupBy('products.id');


            //Include search
            if (!empty($term)) {
                $products->where(function ($query) use ($term) {
                    $query->where('products.name', 'like', '%' . $term .'%');
                    $query->orWhere('products.code', 'like', '%' . $term .'%');
                });
            }

            $products->Where('VLD.qty_available', '>', 0);
            
            $products = $products->select(
                'products.id as product_id',
                'products.name',
                'products.is_weight',
                'VLD.qty_available',
                'products.retail_price as selling_price',
                'products.code as sub_sku',
            )
                        ->orderBy('VLD.qty_available', 'desc')
                        ->get();          
            return json_encode($products);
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
        if (!auth()->user()->can('transfer.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();
            $currency_details = $this->purchaseCurrencyDetails();
            $exchange_rate = 1;
            $input_data = $request->only([ 'store_id', 'invoice_no', 'transaction_date', 'final_total']);
            
            $user_id = auth()->user()->id;

            $input_data['final_total'] = $this->num_uf($input_data['final_total']);
            $input_data['total_before_tax'] = $input_data['final_total'];

            $input_data['type'] = 'sell_transfer';
            $input_data['created_by'] = $user_id;
            $input_data['transaction_date'] = $this->uf_date($input_data['transaction_date']);
            $input_data['status'] = 'pending';
            $input_data['payment_status'] = 'paid';

            
            $products = $request->input('products');
            $sell_lines = [];
            $purchase_lines = [];
            $roll_datas = [];

            if (!empty($products)) {
                foreach ($products as $product) {
                    
                    $product_value = Product::find($product['product_id']);
                    $per_value = $product_value->per_quantity_value ?? 0;
                    $weight = 0;
                    if($per_value > 0)
                    {
                        $weight = $product['quantity'] * $per_value;
                    }
                    $sell_line_arr = [
                                'product_id' => $product['product_id'],
                                'store_id' => $input_data['store_id'] ?? null,
                                'unit_id' => $product['unit_id'] ?? null,
                                'quantity' => $this->num_uf($product['quantity']),
                                'weight' => $this->num_uf($weight),
                                'item_tax' => 0,
                                'discount_type' => 'percentage',
                                'discount' => !empty($product['line_discount_amount']) ? $this->num_uf($product['line_discount_amount']) : 0,
                                'unit_price' => !empty($product['unit_price']) ? $this->num_uf($product['unit_price']) : 0,
                                'line_total' => !empty($product['price']) ? $this->num_uf($product['price']) : ''
                    ];

                    $purchase_line_arr = [
                        'product_id' => $product['product_id'],
                        'quantity'=> $this->num_uf($product['quantity'], $currency_details),
                        'umo'=> $product['umo'] ?? null,
                        'weight'=> isset($weight) ? $this->num_uf($weight, $currency_details)*$exchange_rate : 0,
                        'width'=> isset($product['width']) ? $this->num_uf($product['width'], $currency_details)*$exchange_rate : null,
                        'unit_id'=> $product['unit_id'] ?? null,
                        'exchange_rate'=> isset($product['exchange_rate']) ? $this->num_uf($product['exchange_rate'], $currency_details) : 1,
                        'size'=> isset($product['size']) ? $this->num_uf($product['size'], $currency_details)*$exchange_rate : null,
                        'gage'=> isset($product['gage']) ? $this->num_uf($product['gage'], $currency_details)*$exchange_rate : null,
                        'tax_id' => $product['tax_id'] ?? null,
                        'tax_amount' => isset($product['tax_amount']) ? $this->num_uf($product['tax_amount'], $currency_details)*$exchange_rate : null,
                        'store_id' => $request->input('transfer_location_id') ?? null,
                        'rate_inc_tax' => $this->num_uf($product['unit_price'], $currency_details)*$exchange_rate,
                        'rate' => $this->num_uf($product['unit_price'], $currency_details)*$exchange_rate,
                        'pack_qty' => 0,
                        'amount' => $this->num_uf($product['price'], $currency_details)*$exchange_rate,
                
                    ];
                    if(!empty($product['roll_data']))
                    {
                        foreach($product['roll_data'] ?? [] as $roll_id => $roll)
                        {
                        
                            $roll_data = ProductStock::find($roll['roll_id']);
                            if(isset($roll['weight']) && $roll['weight'] > 0)
                            {
                                $main_stock = ProductStock::where('product_id', $product['product_id'])->where('store_id', $input_data['store_id'])->whereNull('roll_no')->first();
                            
                                if($roll['type'] == 'roll')
                                {
                                
                                    $main_stock->qty_available = $main_stock->qty_available - $this->num_uf($roll['weight'], $currency_details);
                                    $main_stock->save();
                                    $roll_data->qty_available = $roll_data->qty_available - $this->num_uf($roll['weight'], $currency_details);
                                $roll_data->save();
                                }
                                else if($roll['type'] == 'loose')
                                {
                                    $main_stock->loose_quantity = $main_stock->loose_quantity - $this->num_uf($roll['weight'], $currency_details);
                                    $main_stock->save();
                                    $roll_data->loose_quantity = $roll_data->loose_quantity - $this->num_uf($roll['weight'], $currency_details);
                                $roll_data->save();
                                }
                                
                                $transfer_roll_data = [
                                    'transfer_id' => null, // This will be set after the transfer is created
                                    'type' => $roll['type'],
                                    'product_id' => $product['product_id'],
                                    'roll_no' => $roll['roll_no'],
                                    'net_weight' => $this->num_uf($roll['weight'], $currency_details),
                                ];
                                $roll_datas[] = $transfer_roll_data;
                            }
                        }
                    }

                    else
                    {
                        $main_stock = ProductStock::where('product_id', $product['product_id'])->where('store_id', $input_data['store_id'])->whereNull('roll_no')->first();
                        if($main_stock)
                        {
                            $main_stock->qty_available = $main_stock->qty_available - $this->num_uf($product['quantity'], $currency_details);
                            $main_stock->save();
                        }
                    }

                    $sell_lines[] = $sell_line_arr;
                    $purchase_lines[] = $purchase_line_arr;
                }
            }

            //Create Sell Transfer transaction
            $sell_transfer = Transaction::create($input_data);

            //Create Purchase Transfer at transfer location
            $input_data['type'] = 'purchase_transfer';
            $input_data['status'] = 'pending';
            $input_data['store_id'] = $request->input('transfer_location_id');
            $input_data['transfer_parent_id'] = $sell_transfer->id;

            $purchase_transfer = Transaction::create($input_data);

            //Sell Product from first location
            if (!empty($sell_lines)) {
                $sell_transfer->sell_lines()->createMany($sell_lines);
            }

            if (!empty($roll_datas)) {
                $sell_transfer->transfer_roll_data()->createMany($roll_datas);
            }

            //Purchase product in second location
            if (!empty($purchase_lines)) {
                $purchase_transfer->lines_of_purchase()->createMany($purchase_lines);
            }

            //Decrease product stock from sell location
            //And increase product stock at purchase location
            // foreach ($products as $product) {
            //     // if ($product['enable_stock']) {
            //         $this->decreaseProductQuantity(
            //             $product['product_id'],
            //             $sell_transfer->store_id,
            //             $product['tag_no'] ?? null,
            //             $this->num_uf($product['quantity'])
            //         );

            //         $this->updateProductQuantity(
            //             $purchase_transfer->location_id,
            //             $product['product_id'],
            //             $product['tag_no'] ?? null,
            //             $product['quantity']
            //         );
            //     // }
            // }
            $output = ['success' => 1,
                            'msg' => __('Stock_transfer_added_successfully')
                        ];

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' => __('messages.something_went_wrong')
                        ];
        }

        return redirect('stock-transfer/'.$sell_transfer->id)->with('status', $output);
    }

    public function decreaseProductQuantity($product_id, $location_id, $tag, $new_quantity, $old_quantity = 0)
    {
        $qty_difference = $new_quantity - $old_quantity;

        $product = Product::find($product_id);
        ProductStock::where('product_id', $product_id)
        ->where('tag_no', $tag)
        ->where('location_id', $location_id)
        ->decrement('qty_available', $qty_difference);
        return true;
    }

    
    public function updateProductQuantity($location_id, $product_id, $tag, $new_quantity, $old_quantity = 0, $number_format = null)
    {
        $qty_difference = $this->num_uf($new_quantity, $number_format) - $this->num_uf($old_quantity, $number_format);
        $product = Product::find($product_id);

        //Check if stock is enabled or not.
        if ($qty_difference != 0) {

            //Add quantity in Stock
            $variation_location_d = ProductStock::where('product_id', $product_id)
            ->where('tag_no', $tag)
                ->where('location_id', $location_id)
                ->first();


            if (empty($variation_location_d)) {
                $variation_location_d = new ProductStock();

                $variation_location_d->product_id = $product_id;
                $variation_location_d->location_id = $location_id;
                $variation_location_d->tag_no = $tag;
                $variation_location_d->qty_available = 0;
            }

            $variation_location_d->qty_available += $qty_difference;
            $variation_location_d->save();

        }

        return true;
    }

    public function printInvoice($id)
    {
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
        $transaction = Transaction::
                    where('id', $id)->with(['sell_lines','sell_lines.product', 'lines_of_purchase', 'lines_of_purchase.product',
                    'store'])->first();
        $to = Transaction::where('type', 'purchase_transfer')->where('transfer_parent_id', $id)->first();
        $output['is_enabled'] = true;
        $layout = 'receipt';
            $output['html_content'] = view('stock_transfer.receipt', compact('transaction', 'to'))->render();    
        return $output;
    }
}
