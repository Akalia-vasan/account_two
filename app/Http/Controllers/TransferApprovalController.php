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
class TransferApprovalController extends Controller
{
   public function index(Request $request)
    {
        if (!auth()->user()->can('transfer-approval.view') && !auth()->user()->can('transfer-approval.create')) {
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
                        't2.store_id',
                        '=',
                        'l2.id'
                    )
                    ->where('transactions.type', 'sell_transfer')
                    ->select(
                        'transactions.id',
                        'transactions.transaction_date',
                        'transactions.invoice_no',
                        'l1.name as location_to',
                        'l2.name as location_from',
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
               ,'<a href="{{action(\'TransferApprovalController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>'
               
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

        return view('stock_transfer.approval.index');
    }

    public function show($id)
    {
        if (!auth()->user()->can('transfer-approval.create')) {
            abort(403, 'Unauthorized action.');
        }

        $stock_detail = Transaction::
                    where('id', $id)->with(['sell_lines', 'sell_lines.product',
                    'store'])->first();
        $to = Transaction::where('type', 'purchase_transfer')->where('transfer_parent_id', $id)->first();            

        return view('stock_transfer.approval.show')
                ->with(compact('stock_detail', 'to'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('transfer.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $exchange_rate = 1;

            $sell_transfer = Transaction::find($request->transaction_id);
            $sell_transfer->status  = 'final';
            $sell_transfer->save();

            $purchase_transfer = Transaction::where('type', 'purchase_transfer')->where('transfer_parent_id', $sell_transfer->id)->first();
            $purchase_transfer->status = 'received';
            $purchase_transfer->save();
            if($request->hasFile('doc')) {
                $file= $request->file('doc');
                if($file->isValid()) {
                    $new_file_name = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('public/transfer', $new_file_name);
                    $purchase_transfer->doc = $new_file_name;
                    
                }
            }
            
            $purchase_transfer->save();
            
            
            $products = $purchase_transfer->lines_of_purchase;
            
            foreach ($products as $product) {
                // if ($product['enable_stock']) {
                    // $this->decreaseProductQuantity(
                    //     $product->product_id,
                    //     $sell_transfer->store_id,
                    //     $product->weight ?? 0,
                    //     $product->quantity
                    // );
                    $product_data = Product::find($product->product_id);
                    if($product_data->is_weight !== 'Y')
                    {
                         $this->updateProductQuantity(
                            $purchase_transfer->store_id,
                            $product->product_id,
                            $product->weight ?? 0,
                            $product->quantity
                        );
                    }
                    else
                    {
                        $roll_data = $sell_transfer->transfer_roll_data()->where('product_id', $product->product_id)->where('type', 'roll')->sum('net_weight');
                        $loose_data = $sell_transfer->transfer_roll_data()->where('product_id', $product->product_id)->where('type', 'loose')->sum('net_weight');
                        $stock = ProductStock::where('product_id', $product->product_id)->where('store_id', $purchase_transfer->store_id)->first();
                        if(empty($stock))
                        {
                            $stock = new ProductStock();

                            $stock->product_id = $product->product_id;
                            $stock->store_id = $purchase_transfer->store_id;
                            $stock->qty_available = 0;
                            $stock->loose_quantity = 0;
                        }

                        $stock->qty_available += $roll_data;
                        $stock->loose_quantity += $loose_data;
                        $stock->save();

                        foreach($sell_transfer->transfer_roll_data()->where('product_id', $product->product_id)->get() as $roll)
                        {
                            $new_roll = new ProductStock();
                            $new_roll->product_id = $roll->product_id;
                            $new_roll->roll_no = $roll->roll_no;
                            $new_roll->store_id = $purchase_transfer->store_id;
                            if($roll->type == 'roll')
                            {
                                $new_roll->qty_available = $roll->net_weight;
                            }
                            else
                            {
                                $new_roll->loose_quantity = $roll->net_weight;
                            }
                            $new_roll->save();
                        }
                       
                    }
                // }
            }
            $output = ['success' => 1,
                            'msg' => __('Stock_transfer_added_successfully')
                        ];

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' => __('messages.something_went_wrong')
                        ];
        }

        return redirect('transfer-approval/'.$sell_transfer->id)->with('status', $output);
    }

    public function decreaseProductQuantity($product_id, $location_id, $weight, $new_quantity, $old_quantity = 0)
    {
        $qty_difference = $new_quantity - $old_quantity;

        $product = Product::find($product_id);
        ProductStock::where('product_id', $product_id)
        ->where('store_id', $location_id)
        ->decrement('qty_available', $qty_difference);
        ProductStock::where('product_id', $product_id)
        ->where('store_id', $location_id)
        ->decrement('weight', $weight);
        return true;
    }

    
    public function updateProductQuantity($location_id, $product_id, $weight, $new_quantity, $old_quantity = 0, $number_format = null)
    {
        $qty_difference = $this->num_uf($new_quantity, $number_format) - $this->num_uf($old_quantity, $number_format);
        $product = Product::find($product_id);

        //Check if stock is enabled or not.
        if ($qty_difference != 0) {

            //Add quantity in Stock
            $variation_location_d = ProductStock::where('product_id', $product_id)
                ->where('store_id', $location_id)
                ->first();


            if (empty($variation_location_d)) {
                $variation_location_d = new ProductStock();

                $variation_location_d->product_id = $product_id;
                $variation_location_d->store_id = $location_id;
                $variation_location_d->qty_available = 0;
            }

            $variation_location_d->qty_available += $qty_difference;
            $variation_location_d->weight += $weight;
            $variation_location_d->save();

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
}
