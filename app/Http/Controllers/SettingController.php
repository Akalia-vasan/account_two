<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Currency;
use DB;
class SettingController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('product-settings.index')) {
            abort(403, 'Unauthorized action.');
        }
        return view('settings.product.index');
    }

    public function getProducts()
    {
        if (request()->ajax()) {
            $term = request()->term;
            $type = request()->type ?? '1';
            if (empty($term)) {
                return json_encode([]);
            }
            $q = Product::orderBy('id');
            
           
            $q->where(function ($query) use ($term) {
                    $query->where('name', 'like', '%' . $term .'%');
                    $query->orWhere('code', 'like', '%' . $term .'%');
                })
                
                ->select(
                    'products.id as product_id',
                    'products.name',
                    'products.code',
                );

            
            $products = $q->get();
            $products_array = [];
            foreach ($products as $product) {
                $products_array[$product->product_id]['name'] = $product->name;
                $products_array[$product->product_id]['sku'] = $product->code;
            }

            $result = [];
            $i = 1;
            $no_of_records = $products->count();
            if (!empty($products_array)) {
                foreach ($products_array as $key => $value) {
                    $result[] = [ 'id' => $i,
                                    'text' => $value['name'] . ' - ' . $value['sku'],
                                    'product_id' => $key
                                ];
                    $name = $value['name'];
                    $i++;
                }
            }
            return json_encode($result);
        }
    }

    public function getEntryRow(Request $request)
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
               
                return view('settings.product.partial.row_data_form')
                    ->with(compact(
                        'product',
                        'row_count',
                        'currency_details'));
                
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
        if (!auth()->user()->can('product-settings.index')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $exchange_rate = 1;

             $purchases = $request->input('purchases');
            foreach ($purchases as $purchase) {
                $get_product = Product::find($purchase['product_id']);
                if (!empty($get_product)) {
                    $get_product->min_rate = $purchase['min_rate'];
                    $get_product->retail_price = $purchase['retail_price'];
                    $get_product->wholesale_price = $purchase['wholesale_price'];
                    $get_product->purchase_rate = $purchase['purchase_rate'];
                    $get_product->save();
                }
            }
            $output = ['success' => 1,
                            'msg' => __('Price updated successfully')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return redirect()->back()->with('status', $output);
    }

    public function getProductWeightSettings(Request $request)
    {
        return view('settings.product.product_weight_settings');
    }
}
