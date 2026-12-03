<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Currency;
use App\Models\Import;
use App\Models\Purchase;
use App\Models\Unit;
use App\Models\Tax;
use App\Models\Product;
use DB;
use Yajra\DataTables\Facades\DataTables;
use App\Models\PurchaseDocument;
use App\Models\PurchaseLine;
use App\Models\ProductStock;
class ImportPurchaseController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('import-purchase.create') && !auth()->user()->can('import-purchase.view')) {
            abort(403, 'Unauthorized action.');
        }
        $imports = Import::leftJoin('currencies', 'imports.currency_id', '=', 'currencies.id')
        ->leftJoin('stores', 'imports.store_id', '=', 'stores.id')
        ->select(
            'imports.id',
            'imports.doc_no',
            'imports.lc_no_type',
            'imports.lc_no',
            'imports.lc_date',
            'currencies.code',
            'stores.name',
            'imports.lc_value'
        )->get();
        if (request()->ajax()) {
            return Datatables::of($imports)
            ->addColumn(
                'action',
                '
                @can("import-purchase.update")
                <a href="{{action(\'ImportPurchaseController@edit\', [$id])}}" class=""><i class="glyphicon glyphicon-edit" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan'
            )
            ->editColumn(
                'lc_value',
                '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="{{$lc_value}}">{{$lc_value}}</span>'
            )
            ->rawColumns(['action', 'lc_value'])
            ->make(true);
        }
        return view('purchase.import.index');
    }

    public function create()
    {
        if (!auth()->user()->can('import-purchase.create')) {
            abort(403, 'Unauthorized action.');
        }
        $stores = Store::all();
        $currencies = Currency::all();
        return view('purchase.import.create', compact('stores', 'currencies'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('import-purchase.create')) {
            abort(403, 'Unauthorized action.');
        }
        $exchange_rate = 1;
        $currency_details = $this->purchaseCurrencyDetails();
        $import = new Import();
        $import->doc_no = $request->doc_no;
        $import->lc_no_type = $request->lc_no_type;
        $import->lc_no = $request->lc_no;
        $import->lc_date = date('Y-m-d h:i:s', strtotime($request->lc_date));
        $import->expiry_date = date('Y-m-d h:i:s', strtotime($request->expiry_date));
        $import->supplier = $request->supplier;
        $import->country = $request->country;
        $import->currency_id = $request->currency_id;
        $import->store_id = $request->store_id;
        $import->lc_value = $this->num_uf($request->lc_value, $currency_details)*$exchange_rate;
        $import->save();
        $transaction = new Purchase();
        $transaction->import_id = $import->id;
        $transaction->status = 'docs';
        $transaction->transaction_date = date('Y-m-d h:i:s', strtotime($request->transaction_date));
        
        $transaction->payment_status = 'due';
        $transaction->main_status =  'received';
        $transaction->invoice_no = $request->invoice_no;
        $transaction->type = $request->type;
        $transaction->purchase_no = $request->purchase_no;
        $transaction->debit_type = $request->debit_type;
        $transaction->purchase_type = $request->purchase_type;
        $transaction->account_type = $request->account_type;
        $transaction->account_id = $request->account_id;
        $transaction->vat_type = $request->vat_type;
        $transaction->final_total = $this->num_uf($request->final_total, $currency_details)*$exchange_rate;
        $transaction->tax_id = $request->tax_id ?? null;
        $transaction->tax_amount = $this->num_uf($request->tax_amount, $currency_details)*$exchange_rate ?? 0;
        $transaction->discount_type = 'percentage';
        $transaction->discount_amount = 0;
        $transaction->created_by = auth()->user()->id;
        $transaction->save();
        $purchase_lines = [];
            $purchases = $request->input('purchases');
        foreach ($purchases as $purchase) {
            $new_purchase_line = [
            'product_id' => $purchase['product_id'],
            'quantity'=> $this->num_uf($purchase['quantity'], $currency_details),
            'umo'=> $purchase['umo'] ?? null,
            'width'=> isset($purchase['width']) ? $this->num_uf($purchase['width'], $currency_details)*$exchange_rate : null,
            'unit_id'=> $purchase['unit_id'] ?? null,
            'exchange_rate'=> isset($purchase['exchange_rate']) ? $this->num_uf($purchase['exchange_rate'], $currency_details) : 1,
            'size'=> isset($purchase['size']) ? $this->num_uf($purchase['size'], $currency_details)*$exchange_rate : null,
            'gage'=> isset($purchase['gage']) ? $this->num_uf($purchase['gage'], $currency_details)*$exchange_rate : null,
            'tax_id' => $purchase['tax_id'] ?? null,
            'tax_amount' => isset($purchase['tax_amount']) ? $this->num_uf($purchase['tax_amount'], $currency_details)*$exchange_rate : null,
            'store_id' => $purchase['store_id'] ?? null,
            'rate' => $this->num_uf($purchase['rate'], $currency_details)*$exchange_rate,
            'pack_qty' => isset($purchase['pack_qty']) ? $this->num_uf($purchase['pack_qty'], $currency_details) : 0,
            'amount' => $this->num_uf($purchase['line_total'], $currency_details)*$exchange_rate,
            
            ];
            $purchase_lines[] = $new_purchase_line;

            if($transaction->main_status == 'received')
            {
                $this->updateProductQuantity($purchase['store_id'], $purchase['product_id'],$purchase['quantity']);
            }
        }
        if (!empty($purchase_lines)) {
            $transaction->lines_of_purchase()->createMany($purchase_lines);
        }
        return redirect('/purchases/import');
    }

    public function edit($id)
    {
        if (!auth()->user()->can('import-purchase.update')) {
            abort(403, 'Unauthorized action.');
        }
        $import = Import::find($id);
        $currencies = Currency::all();
        $purchase = Purchase::where('import_id', $id)->first();
        $currency_details = $this->purchaseCurrencyDetails();
        $stores = Store::pluck('name', 'id');
        $units =  Unit::pluck('description', 'id');
        $taxes =  Tax::get();
        return view('purchase.import.edit', compact('units','taxes','stores', 'currencies', 'import','purchase', 'currency_details'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('import-purchase.update')) {
            abort(403, 'Unauthorized action.');
        }
        $exchange_rate = 1;
        $currency_details = $this->purchaseCurrencyDetails();
        $import = Import::find($id);
        $import->doc_no = $request->doc_no;
        $import->lc_no_type = $request->lc_no_type;
        $import->lc_no = $request->lc_no;
        $import->lc_date = date('Y-m-d h:i:s', strtotime($request->lc_date));
        $import->expiry_date = date('Y-m-d h:i:s', strtotime($request->expiry_date));
        $import->supplier = $request->supplier;
        $import->country = $request->country;
        $import->currency_id = $request->currency_id;
        $import->store_id = $request->store_id;
        $import->lc_value = $this->num_uf($request->lc_value, $currency_details)*$exchange_rate;
        $import->save();
        $updated_purchase_lines = [];
        $transaction = Purchase::where('import_id', $id)->first();    
        $updated_purchase_line_ids = [0];
        $purchases = $request->input('purchases');
        foreach ($purchases as $purchase) {
            if (isset($purchase['purchase_line_id'])) {
                $purchase_line = PurchaseLine::findOrFail($purchase['purchase_line_id']);
                $updated_purchase_line_ids[] = $purchase_line->id;
                
                $this->updateProductQuantity($purchase['store_id'], $purchase['product_id'],$purchase['quantity'], $purchase_line->quantity);
            } else {
                //create newly added purchase lines
                $purchase_line = new PurchaseLine();
                $purchase_line->product_id = $purchase['product_id'];
                
                //Increase quantity only if status is received
                if ($transaction->main_status == 'received') {
                    $this->updateProductQuantity($purchase['store_id'], $purchase['product_id'],$purchase['quantity'],0);
                }
            }
            
            $purchase_line->quantity = $this->num_uf($purchase['quantity'], $currency_details);
            $purchase_line->umo = $purchase['umo'] ?? null;
            $purchase_line->width = isset($purchase['width']) ? $this->num_uf($purchase['width'], $currency_details)*$exchange_rate : null;
            $purchase_line->unit_id = $purchase['unit_id'] ?? null;
            $purchase_line->exchange_rate = isset($purchase['exchange_rate']) ? $this->num_uf($purchase['exchange_rate'], $currency_details) : 1;
            $purchase_line->size = isset($purchase['size']) ? $this->num_uf($purchase['size'], $currency_details)*$exchange_rate : null;
            $purchase_line->gage = isset($purchase['gage']) ? $this->num_uf($purchase['gage'], $currency_details)*$exchange_rate : null;
            $purchase_line->tax_id = $purchase['tax_id'] ?? null;
            $purchase_line->tax_amount = isset($purchase['tax_amount']) ? $this->num_uf($purchase['tax_amount'], $currency_details)*$exchange_rate : null;
            $purchase_line->store_id = $purchase['store_id'] ?? null;
            $purchase_line->rate = $this->num_uf($purchase['rate'], $currency_details)*$exchange_rate;
            $purchase_line->pack_qty = isset($purchase['pack_qty']) ? $this->num_uf($purchase['pack_qty'], $currency_details) : 0;
            $purchase_line->amount = $this->num_uf($purchase['line_total'], $currency_details)*$exchange_rate;
            $updated_purchase_lines[] = $purchase_line; 
        }

        $delete_purchase_line_ids = [];
        if (!empty($updated_purchase_line_ids)) {
            $delete_purchase_lines = PurchaseLine::where('transaction_id', $transaction->id)
                        ->whereNotIn('id', $updated_purchase_line_ids)
                        ->get();

            if ($delete_purchase_lines->count()) {
                foreach ($delete_purchase_lines as $delete_purchase_line) {
                    $delete_purchase_line_ids[] = $delete_purchase_line->id;

                    //decrease deleted only if previous sta
                        $this->decreaseProductQuantity(
                            $delete_purchase_line->product_id,
                            $delete_purchase_line->store_id,
                            $delete_purchase_line->quantity
                        );
                }
                //Delete deleted purchase lines
                PurchaseLine::where('transaction_id', $transaction->id)
                            ->whereIn('id', $delete_purchase_line_ids)
                            ->delete();
            }
        }

        //update purchase lines
        if (!empty($updated_purchase_lines)) {
            $transaction->lines_of_purchase()->saveMany($updated_purchase_lines);
        }
        return redirect('/purchases/import');
    }

    private function decreaseProductQuantity($product_id, $store_id, $new_quantity, $old_quantity = 0)
    {
        $qty_difference = $new_quantity - $old_quantity;

        $product = Product::find($product_id);

        ProductStock::where('product_id', $product_id)
        ->where('store_id', $store_id)
        ->decrement('qty_available', $qty_difference);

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

    public function updateProductQuantity($location_id, $product_id, $new_quantity, $old_quantity = 0, $number_format = null)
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
            $variation_location_d->save();

        }

        return true;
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

    public function getPurchaseEntryRow(Request $request)
    {
        if (request()->ajax()) {
            $product_id = $request->input('product_id');

            
            if (!empty($product_id)) {
                $row_count = $request->input('row_count');
                $account = $request->input('account_type');
                $product = Product::where('id', $product_id)
                                    ->first();
                $currency_details = $this->purchaseCurrencyDetails();
                $stores = Store::pluck('name', 'id');
                $units =  Unit::pluck('description', 'id');
                $taxes =  Tax::get();
                return view('purchase.import.partial.row_data_form')
                    ->with(compact(
                        'product',
                        'row_count',
                        'currency_details', 'stores', 'units', 'taxes'
                    ));
                
            }
        }
    }
}
