<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseLine;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Purchase;
use App\Models\Currency;
use App\Models\Group;
use DB;
class OpenStockController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('product.opening_stock')) {
            abort(403, 'Unauthorized action.');
        }
        
        $groups = Group::whereNull('parent_id')->get();
        return view('open_stock.index', compact('groups'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('product.opening_stock')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $exchange_rate = 1;
            $user_id = 1;
            $currency_details = $this->purchaseCurrencyDetails();
            $transaction = new Purchase();
            //unformat input values
            $transaction->status = 'open_stock';
            $transaction->transaction_date = date('Y-m-d h:i:s');
            $transaction->delivery_date =  null;
            $transaction->payment_status = 'due';
            $transaction->main_status =  'received';
            $transaction->invoice_no = $request->invoice_no;
            $transaction->type = $request->type;

            $purchase_no = $request->purchase_no;
            if(empty($request->purchase_no))
            {
                $purchase_no = $this->generateOrderNo();
            }

            $transaction->purchase_no = $purchase_no;
            $transaction->debit_type = null;
            $transaction->purchase_type = null;
            $transaction->account_type = null;
            $transaction->account_id = null;
            $transaction->vat_type = $request->vat_type;
            $transaction->final_total =  0;
            $transaction->tax_id = $request->tax_id ?? null;
            $transaction->tax_amount = $this->num_uf($request->tax_amount, $currency_details)*$exchange_rate ?? 0;
            $transaction->discount_type = 'percentage';
            $transaction->discount_amount = 0;
            $transaction->created_by = $user_id;
           
            DB::beginTransaction();
            $transaction->save();
            
            $purchase_lines = [];
            $purchases = $request->input('purchases');
            foreach ($purchases as $purchase) {
                $product = Product::find($purchase['product_id']);
                $product->purchase_rate = $this->num_uf($purchase['rate'], $currency_details)*$exchange_rate;
                $product->save();
                $new_purchase_line = [
                'product_id' => $purchase['product_id'],
                'quantity'=> $this->num_uf($purchase['quantity'], $currency_details),
                'loose_quantity'=> $this->num_uf($purchase['loose_quantity'], $currency_details),
                'umo'=> $purchase['umo'] ?? null,
                'weight'=> isset($purchase['weight']) ? $this->num_uf($purchase['weight'], $currency_details)*$exchange_rate : null,
                'width'=> isset($purchase['width']) ? $this->num_uf($purchase['width'], $currency_details)*$exchange_rate : null,
                'unit_id'=> $purchase['unit_id'] ?? null,
                'exchange_rate'=> isset($purchase['exchange_rate']) ? $this->num_uf($purchase['exchange_rate'], $currency_details) : 1,
                'size'=> isset($purchase['size']) ? $this->num_uf($purchase['size'], $currency_details)*$exchange_rate : null,
                'gage'=> isset($purchase['gage']) ? $this->num_uf($purchase['gage'], $currency_details)*$exchange_rate : null,
                'tax_id' => $purchase['tax_id'] ?? null,
                'tax_amount' => isset($purchase['tax_amount']) ? $this->num_uf($purchase['tax_amount'], $currency_details)*$exchange_rate : null,
                'store_id' => $purchase['store_id'] ?? null,
                'rate_inc_tax' => $this->num_uf($purchase['rate_inc_tax'], $currency_details)*$exchange_rate,
                'rate' => $this->num_uf($purchase['rate'], $currency_details)*$exchange_rate,
                'pack_qty' => isset($purchase['pack_qty']) ? $this->num_uf($purchase['pack_qty'], $currency_details) : 0,
                'amount' => $this->num_uf($purchase['line_total'], $currency_details)*$exchange_rate,
                
                ];
                $purchase_lines[] = $new_purchase_line;

                if($transaction->main_status == 'received')
                {
                    $this->updateProductQuantity($purchase['store_id'], $purchase['product_id'],$purchase['quantity'], $purchase['loose_quantity'] ?? null);
                }

                foreach($request->products[$purchase['product_id']] ?? [] as $roll_data)
                {
                    ProductStock::where('store_id',$purchase['store_id'])->where('product_id', $purchase['product_id'])->whereNotNull('roll_no')
                    ->where('loose_quantity', 0)->where('qty_available', 0)->delete();
                    if(isset($roll_data['roll_no']) && ($roll_data['quantity'] > 0 || $roll_data['loose_quantity'] > 0))
                    {
                        $variation_location_d = new ProductStock();
                        $variation_location_d->product_id = $purchase['product_id'];
                        $variation_location_d->store_id = $purchase['store_id'];
                        $variation_location_d->roll_no = $roll_data['roll_no'];
                        $variation_location_d->qty_available += $roll_data['net_weight'];
                        $variation_location_d->loose_quantity += $roll_data['loose_net_weight'];
                        $variation_location_d->save();
                    }
                }

                
            }
            if (!empty($purchase_lines)) {
                $transaction->lines_of_purchase()->createMany($purchase_lines);
            }
            
            
            
            DB::commit();
            $output = ['success' => 1,
                            'msg' => __('Purchase_add_success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }
        return redirect('/opening-stock');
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
    private function generateOrderNo()
    {
        $prefix = 'OS';
        $count = Purchase::where('status', 'open_stock')->count() + 1;
        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $prefix.'/'.$ref_year . '-' . $ref_digits;

        return $ref_number;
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

    public function updateProductQuantity($location_id, $product_id, $new_quantity, $loose_quantity,
                        $old_quantity = 0, $number_format = null)
    {
        $qty_difference = $this->num_uf($new_quantity, $number_format) - $this->num_uf($old_quantity, $number_format);
        $product = Product::find($product_id);

        //Check if stock is enabled or not.
        // if ($qty_difference != 0) {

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
            $variation_location_d->loose_quantity += $loose_quantity;
            $variation_location_d->save();

        // }

        return true;
    }

    public function show($id)
    {
        $product = Product::find($id);

        return view('open_stock.edit')
                ->with(compact('product'));
    }
}
