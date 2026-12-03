<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Store;
use App\Models\ProductStock;
use App\Models\Product;
use App\Models\Unit;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
class StockAdjustmentController extends Controller
{
    public function index(Request $request)
    { 
        if (!auth()->user()->can('adjustment.create') && !auth()->user()->can('adjustment.view')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {

            $stock_adjustments = Transaction::join(
                'stores AS BL',
                'transactions.store_id',
                '=',
                'BL.id'
            )
                    ->where('transactions.type', 'stock_adjustment')
                    ->select(
                        'transactions.id',
                        'transaction_date',
                        'transactions.entry_no as ref_no',
                        'BL.name as location_name',
                        'adjustment_type',
                        'final_total',
                        'total_amount_recovered',
                        'details as additional_notes',
                        'transactions.id as DT_RowId'
                    );

            // $permitted_locations = auth()->user()->permitted_locations();
            // if ($permitted_locations != 'all') {
            //     $stock_adjustments->whereIn('transactions.store_id', $permitted_locations);
            // }
            $hide = '';
            $start_date = request()->get('start_date');
            $end_date = request()->get('end_date');
            if (!empty($start_date) && !empty($end_date)) {
                $stock_adjustments->whereBetween(DB::raw('date(transaction_date)'), [$start_date, $end_date]);
                $hide = 'hide';
            }
            
            return Datatables::of($stock_adjustments)
                ->addColumn('action', '
                @can("adjustment.view")
                <button type="button" title="{{__("stock_adjustment.view_details") }}" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-eye-slash" aria-hidden="true"  style="font-size:4rem;color:#a000ff;"></i></button> &nbsp;
                @endcan')
                ->removeColumn('id')
                ->editColumn(
                    'final_total',
                    '<span class="display_currency" data-currency_symbol="true">{{$final_total}}</span>'
                )
                ->editColumn(
                    'total_amount_recovered',
                    '<span class="display_currency" data-currency_symbol="true">{{$total_amount_recovered}}</span>'
                )
                ->editColumn('transaction_date', '{{date("Y-m-d", strtotime($transaction_date))}}')
                
                ->rawColumns(['final_total', 'action', 'total_amount_recovered'])
                ->make(true);
        }

        return view('stock_adjustment.index');
    }

    public function create()
    {
        if (!auth()->user()->can('adjustment.create')) {
            abort(403, 'Unauthorized action.');
        }

        $business_locations = Store::forDropdown();

        return view('stock_adjustment.create')
                ->with(compact('business_locations'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('adjustment.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            DB::beginTransaction();

            $input_data = $request->only([ 'store_id', 'transaction_date', 'adjustment_type', 'details', 'total_amount_recovered', 'final_total', 'entry_no']);
            

            $user_id = auth()->user()->id;

            $input_data['type'] = 'stock_adjustment';
            $input_data['created_by'] = $user_id;
            $input_data['transaction_date'] = $this->uf_date($input_data['transaction_date']);
            $input_data['total_amount_recovered'] = $this->num_uf($input_data['total_amount_recovered']);

            //Update reference count
            $ref_count = 21;
            //Generate reference number
            if (empty($input_data['entry_no'])) {
                $input_data['entry_no'] = $this->generateReferenceNumber('stock_adjustment', $ref_count);
            }

            $products = $request->input('products');

            if (!empty($products)) {
                $product_data = [];

                foreach ($products as $product) {
                    $product_data[] = [
                                'product_id' => $product['product_id'],
                                'unit_id' => $product['unit_id'] ?? null,
                                'quantity' => $this->num_uf($product['quantity']),
                                'unit_price' => $this->num_uf($product['unit_price'])
                            ];

                    //Decrease available quantity
                    $this->decreaseProductQuantity(
                        $product['product_id'],
                        $input_data['store_id'],
                        $this->num_uf($product['quantity'])
                    );
                }

                $stock_adjustment = Transaction::create($input_data);
                $stock_adjustment->stock_adjustment_lines()->createMany($product_data);

            }

            $output = ['success' => 1,
                            'msg' => __('Stock_adjustment_added_successfully')
                        ];

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' => __('Something Went Wrong')
                        ];
        }

        return redirect('stock-adjustments')->with('status', $output);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!auth()->user()->can('adjustment.view')) {
            abort(403, 'Unauthorized action.');
        }

        $stock_adjustment_details = Transaction::
                    join(
                        'stock_adjustment_lines as sl',
                        'sl.transaction_id',
                        '=',
                        'transactions.id'
                    )
                    ->join('products as p', 'sl.product_id', '=', 'p.id')
                    ->where('transactions.id', $id)
                    ->where('transactions.type', 'stock_adjustment')
                    ->select(
                        'p.name as product',
                        'p.code',
                        'sl.quantity',
                        'sl.unit_price'
                    )
                    ->groupBy('sl.id')
                    ->get();

        return view('stock_transfer.partials.details')
                ->with(compact('stock_adjustment_details'));
    }

    public function decreaseProductQuantity($product_id, $location_id, $new_quantity, $old_quantity = 0)
    {
        $qty_difference = $new_quantity - $old_quantity;

        $product = Product::find($product_id);
        ProductStock::where('product_id', $product_id)
        ->where('store_id', $location_id)
        ->decrement('qty_available', $qty_difference);
        return true;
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


    public function generateReferenceNumber($type, $ref_count, $business_id = null)
    {
        $prefix = 'SA';
        

        $ref_digits =  str_pad($ref_count, 4, 0, STR_PAD_LEFT);

        $ref_number = $prefix . $ref_digits;

        return $ref_number;
    }
}
