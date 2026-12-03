<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactLedger;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Currency;
use App\Models\Store;
use App\Models\Purchase;
use App\Models\Unit;
use App\Models\Tax;
use App\Models\PurchaseDocument;
use App\Models\PurchaseLine;
use Carbon\Carbon;
use App\Models\TransactionPayment;
use DB;
use Yajra\DataTables\Facades\DataTables;
class PurchaseController extends Controller
{
    public function __construct()
    {
        $this->dummyPaymentLine = ['method' => 'credit', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '', 'cheque_due_date' => '', 'cheque_issued_date' => '',
        'is_return' => 0, 'transaction_no' => ''];
    }

    public function index()
    {
        if (!auth()->user()->can('purchase.create') && !auth()->user()->can('purchase.view')) {
            abort(403, 'Unauthorized action.');
        }

        $purchases = Purchase::orderBy('purchases.id', 'DESC')
        ->leftJoin('contact_ledgers', 'purchases.account_id', '=', 'contact_ledgers.id')
        ->where('purchases.main_status', 'draft')
        ->where('purchases.status', 'local')
        ->select(
            'purchases.id',
            'purchases.transaction_date',
            'purchases.delivery_date',
            'purchases.invoice_no',
            'purchases.purchase_no',
            'contact_ledgers.account_name',
            'purchases.final_total',
            'purchases.purchase_type',
            'purchases.payment_status',
            'purchases.main_status'
        )->get();
        if (request()->ajax()) {
            return Datatables::of($purchases)
            ->addColumn(
                'action',
                '
                @can("purchase.view")
                <a href="{{action(\'PurchaseController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("purchase.update")
                <a href="{{action(\'PurchaseController@edit\', [$id])}}" class=""><i class="fa fa-edit" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                <button data-href="{{action(\'PurchaseController@printInvoice\', [$id])}}" class="btn btn-info print-invoice">PRINT</button>
               '
            )
            ->editColumn(
                'final_total',
                '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="{{$final_total}}">{{$final_total}}</span>'
            )
            ->editColumn(
                'total_paid', function($row) {
                 $total_paid =  TransactionPayment::where('transaction_id', $row->id)->sum('amount');
               
                return '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="'.$total_paid.'">'.$total_paid.'</span>';
            })
            ->editColumn(
                'due', function($row) {
                $total_paid =  TransactionPayment::where('transaction_id', $row->id)->sum('amount');
                $due = $row->final_total - $total_paid;
                return '<span class="display_currency final_total" data-currency_symbol="true" data-orig-value="'.$due.'">'.$due.'</span>';
            })
            ->rawColumns(['action', 'final_total', 'total_paid', 'due'])
            ->make(true);
        }
        return view('purchase.local.index');
    }
    
    public function create()
    {
        if (!auth()->user()->can('purchase.create')) {
            abort(403, 'Unauthorized action.');
        }
        $accounts = ContactLedger::orderBy('id', 'DESC')
        ->select([
            'account_no',
            'account_name',
            'contact',
            'phone',
            'id',
        ])->get();
        $payment_line = $this->dummyPaymentLine;
        $payment_types = $this->payment_types();
        $taxes = Tax::all();
        $ref_no = $this->generateOrderNo(); 
        return view('purchase.local.create', compact('payment_line', 'payment_types', 'taxes', 'accounts', 'ref_no'));
    }

    public function payment_types()
    {
        $payment_types = ['cash' => __('Cash'), 'credit' => 'Credit', 'card' => __('Card'), 'cheque' => __('Cheque'), 'bank_transfer' => __('Bank Transfer'), 'other' => __('Other')];
        return $payment_types;
    }

    public function getAccount(Request $request)
    {
        $type = $request->type;
        $accounts = ContactLedger::orderBy('id', 'DESC')
            ->select([
                'account_no',
                'account_name',
                'contact',
                'phone',
                'id',
            ]);
        if(isset($type) && $type == 'DR')
        {
            $accounts->whereIn('ledger_type', [2, 3]);
        }

        if(isset($type) && $type == 'CR')
        {
            $accounts->whereIn('ledger_type',  [1, 3]);
        }
           
        $accounts =  $accounts->get();
        $html = '<option value="">None</option>';
        if (!empty($accounts)) {
            foreach ($accounts as $account) {
                $html .= '<option value="' . $account->id .'">' .$account->account_no . '-'. $account->account_name .'</option>';
            }
        }
        echo $html;
        exit;
    }

    public function getProducts()
    {
        if (request()->ajax()) {
            $term = request()->term;
            $type = request()->group ?? '';
            if (empty($term)) {
                return json_encode([]);
            }
            $q = Product::orderBy('id');

            if(!empty($type))
            {
                $q->where('group_id', $type);
            }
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
                                    $type = $request->input('type') ?? '';
                $currency_details = $this->purchaseCurrencyDetails();
                $stores = Store::pluck('name', 'id');
                $units =  Unit::pluck('description', 'id');
                $taxes =  Tax::get();
                return view('purchase.local.partial.row_data_form')
                    ->with(compact(
                        'product',
                        'row_count',
                        'currency_details', 'stores', 'units', 'taxes', 'type'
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
        if (!auth()->user()->can('purchase.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $exchange_rate = 1;
            $user_id = 1;
            $currency_details = $this->purchaseCurrencyDetails();
            $transaction = new Purchase();
            //unformat input values
            $transaction->status = isset($transaction->type) && $transaction->type != 1 ? 'import' : 'local';
            $transaction->transaction_date = date('Y-m-d h:i:s', strtotime($request->transaction_date));
            $transaction->delivery_date =  $request->delivery_date;
            $transaction->payment_status = 'due';
            $transaction->main_status =  $request->main_status;
            $transaction->invoice_no = $request->invoice_no;
            $transaction->type = $request->type;

            $purchase_no = $request->purchase_no;
            if(empty($request->purchase_no))
            {
                $purchase_no = $this->generateOrderNo();
            }

            $transaction->purchase_no = $purchase_no;
            $transaction->debit_type = $request->debit_type;
            $transaction->purchase_type = $request->purchase_type;
            $transaction->account_type = $request->account_type;
            $transaction->account_id = $request->account_id;
            $transaction->vat_type = $request->vat_type;
            $transaction->final_total = $this->num_uf($request->final_total, $currency_details)*$exchange_rate;
            $transaction->tax_id = $request->tax_id ?? null;
            $transaction->tax_amount = $this->num_uf($request->tax_amount, $currency_details)*$exchange_rate ?? 0;
            $transaction->discount_type = $request->discount_type ?? null;
            $transaction->discount_amount = $request->discount_amount ?? null;
            $transaction->created_by = $user_id;
           
            DB::beginTransaction();
            $transaction->save();
            if($request->hasFile('doc')) {
                $files = $request->file('doc');
                foreach ($files as $key => $file) {
                    if($file->isValid()) {
                        $new_file_name = time() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('public/documents', $new_file_name);
                        $docs = new PurchaseDocument();
                        $docs->purchase_id = $transaction->id;
                        $docs->docs = str_replace('public/documents/', '', $path);
                        $docs->save();
                    }
                }
            }
            
            $purchase_lines = [];
            $purchases = $request->input('purchases');
            foreach ($purchases as $purchase) {
                $new_purchase_line = [
                'product_id' => $purchase['product_id'],
                'quantity'=> $this->num_uf($purchase['quantity'], $currency_details),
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
                    $this->updateProductQuantity(
                        $purchase['store_id'], 
                        $purchase['product_id'],
                        $purchase['quantity'],
                        $purchase['weight'] ?? null,
                        $purchase['width'] ?? null
                    );
                }
            }
            if (!empty($purchase_lines)) {
                $transaction->lines_of_purchase()->createMany($purchase_lines);
            }
            
            if($transaction->main_status == 'received'){
                $payments = $request->input('payment');
            
                foreach ($payments as $payment) {
                    TransactionPayment::create([
                        'type' => 'local',
                        'transaction_id' => $transaction->id,
                        'amount' => $payment['method'] !==  'credit' ? $this->num_uf($payment['amount']) : 0,
                        'credit_amount' => $payment['method'] ==  'credit' ? $this->num_uf($payment['amount']) : null,
                        'method' => $payment['method'],
                        'card_transaction_number' => $payment['card_transaction_number'] ?? null,
                        'card_number' => $payment['card_number'] ?? null,
                        'card_type' => $payment['card_type'] ?? null,
                        'card_holder_name' => $payment['card_holder_name'] ?? null,
                        'card_month' => $payment['card_month'] ?? null,
                        'card_security' => $payment['card_security'] ?? null,
                        'cheque_number' => $payment['cheque_number'] ?? null,
                        'cheque_issued_date' => $payment['cheque_issued_date'] ?? null,
                        'cheque_due_date' => $payment['cheque_due_date'] ?? null,
                        'bank_account_number' => $payment['bank_account_number'] ?? null,
                        'note' => $payment['note'],
                        'created_by' => auth()->user()->id,
                        'payment_ref_no' => $this->generateReferenceNumber(),
                        'ref_no' => $payment['ref_no'] ?? null,
                        'paid_on' => date('Y-m-d')
                    ]);
                //update payment status
                $this->updatePaymentStatus($transaction->id, $transaction->final_total);
                }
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
        if($request->main_status == 'draft')
        {
            return redirect('/purchases/local/'.$transaction->id);
        }
        else
        {
            return redirect('/purchases/grn');
        }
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

    public function updateProductQuantity($location_id, 
    $product_id, $new_quantity,
                        $weight,
                        $width,
    $old_quantity = 0, $number_format = null)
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
            $variation_location_d->width += $width;
            $variation_location_d->save();

        }

        return true;
    }

    public function show($id)
    {
        if (!auth()->user()->can('purchase.view')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::where('id', $id)
                    ->with(['lines_of_purchase','account', 'lines_of_purchase.product', 'lines_of_purchase.store'])->first();

        $total_paid =  TransactionPayment::where('transaction_id',$id)->sum('amount');
        $due = $purchase->final_total - $total_paid;
        $qty = PurchaseLine::where('transaction_id', $id)->sum('quantity');
        $purchase->setAttribute('total_qty', $qty);
        $purchase->setAttribute('total_paid', $total_paid); 
        $purchase->setAttribute('due', $due);            
        return view('purchase.local.show', compact('purchase'));

    }

    private function updatePaymentStatus($transaction_id, $final_amount = null)
    {
        $status = $this->calculatePaymentStatus($transaction_id, $final_amount);
        Purchase::where('id', $transaction_id)
            ->update(['payment_status' => $status]);

        return $status;
    }

    private function calculatePaymentStatus($transaction_id, $final_amount = null)
    {
        $total_paid = $this->getTotalPaid($transaction_id);

        if (is_null($final_amount)) {
            $final_amount = Purchase::find($transaction_id)->final_total;
        }
        $transaction = Purchase::find($transaction_id);
        $status = 'due';
        if ($final_amount != 0 && $total_paid == 0 &&  $transaction->credit_note == 0) {
            $status = 'due';
        } elseif ($final_amount > $total_paid) {
            $status = 'partial';
        } else {
            $status = 'paid';
        }

        return $status;
    }

    private function getTotalPaid($transaction_id)
    {
        $total_paid = TransactionPayment::where('transaction_id', $transaction_id)
            ->select(DB::raw('SUM(amount) as total_paid'))
            ->first()
            ->total_paid;

        return $total_paid;
    }

    private function generateReferenceNumber()
    {
        $prefix = 'TP';
        $ref_count = rand(1000,9999);
        $ref_digits =  str_pad($ref_count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $prefix . $ref_year . '/' . $ref_digits;

        return $ref_number;
    }

    private function generateOrderNo()
    {
        $prefix = 'PO';
        $count = Purchase::where('status', 'local')->count() + 1;
        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $prefix.'/'.$ref_year . '-' . $ref_digits;

        return $ref_number;
    }

    public function document($id)
    {
        if (!auth()->user()->can('purchase.document')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::find($id);
        $documents = $purchase->documents;
        return view('purchase.local.document', compact('purchase', 'documents'));
    }

    public function saveDocument(Request $request)
    {
        if (!auth()->user()->can('purchase.document')) {
            abort(403, 'Unauthorized action.');
        }
        $id = $request->transaction_id;
        $purchase = Purchase::find($id);

        if($request->hasFile('doc')) {
            $files = $request->file('doc');
            foreach ($files as $key => $file) {
                if($file->isValid()) {
                    $new_file_name = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('public/documents', $new_file_name);
                    $docs = new PurchaseDocument();
                    $docs->purchase_id = $purchase->id;
                    $docs->docs = str_replace('public/documents/', '', $path);
                    $docs->save();
                }
            }
        }

        if($request->supplier)
        {
            $folderPath = public_path('storage/purchase/supplier/');
            $image_parts = explode(";base64,", $request->supplier);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $file = uniqid() . '.'.$image_type;
            $file_sav = $folderPath . $file;
           
            file_put_contents($file_sav, $image_base64);
            $purchase->supplier_image = $file;
            $purchase->save();
        }
        if($request->reciver)
        {
            $folderPath = public_path('storage/purchase/reciver/');
            $image_parts = explode(";base64,", $request->reciver);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $file = uniqid() . '.'.$image_type;
            $file_sav = $folderPath . $file;
            
            file_put_contents($file_sav, $image_base64);
            $purchase->reciver_image = $file;
            $purchase->save();
        }
        
        return redirect()->back();

    }

    public function getVat(Request $request)
    {
        $account = $request->type;

        $taxes =  Tax::orderBy('id', 'DESC');
        
        if(!empty($account))
        {
            $taxes->where('type', $account);
        }
        $tax_all = $taxes->get();
        $html = '<option value="" data-tax_amount="0" data-tax_type="fixed">None</option>';
        if (!empty($tax_all)) {
            foreach ($tax_all as $tax) {
                $html .= '<option value="' . $tax->id .'" data-tax_amount="'. $tax->tax_amount .'">' .$tax->name .'</option>';

            }
        }
        echo $html;
        exit;
    }

    public function edit($id)
    {
        if (!auth()->user()->can('purchase.update')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::where('id', $id)
        ->with(
            'account',
            'lines_of_purchase',
            'lines_of_purchase.product',
        )
        ->first();;
        $taxes = Tax::where('type', $purchase->vat_type)->get();
        
        $accounts = ContactLedger::orderBy('id', 'DESC')->get();
        $currency_details = $this->purchaseCurrencyDetails();
        $stores = Store::pluck('name', 'id');
        $units =  Unit::pluck('description', 'id');
        $taxes =  Tax::get();
        return view('purchase.local.edit', compact('taxes', 'purchase', 'accounts', 'currency_details','stores', 'units', 'taxes'));

    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('purchase.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $exchange_rate = 1;
            $user_id = 1;
            $currency_details = $this->purchaseCurrencyDetails();
            $transaction = Purchase::findOrFail($id);
            $before_status = $transaction->main_status;
            //unformat input values
            $transaction->status = isset($transaction->type) && $transaction->type != 1 ? 'import' : 'local';
            $transaction->transaction_date = date('Y-m-d h:i:s', strtotime($request->transaction_date));
            $transaction->delivery_date =  $request->delivery_date;
            $transaction->payment_status = 'due';
            $transaction->main_status =  $request->main_status;
            $transaction->invoice_no = $request->invoice_no;
            $transaction->type = $request->type;
            $transaction->purchase_no = $transaction->purchase_no;
            $transaction->debit_type = $request->debit_type;
            $transaction->purchase_type = $request->purchase_type;
            $transaction->account_type = $request->account_type;
            $transaction->account_id = $transaction->account_id;
            $transaction->vat_type = $request->vat_type;
            $transaction->final_total = $this->num_uf($request->final_total, $currency_details)*$exchange_rate;
            $transaction->tax_id = $request->tax_id ?? null;
            $transaction->tax_amount = $this->num_uf($request->tax_amount, $currency_details)*$exchange_rate ?? 0;
            $transaction->discount_type = $request->discount_type ?? null;
            $transaction->discount_amount = $request->discount_amount ?? null;
            $transaction->created_by = $user_id;
           
            DB::beginTransaction();
            $transaction->save();
            if($request->hasFile('doc')) {
                $files = $request->file('doc');
                foreach ($files as $key => $file) {
                    if($file->isValid()) {
                        $new_file_name = time() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('public/documents', $new_file_name);
                        $docs = new PurchaseDocument();
                        $docs->purchase_id = $transaction->id;
                        $docs->docs = str_replace('public/documents/', '', $path);
                        $docs->save();
                    }
                }
            }
            
            $updated_purchase_lines = [];
            
            $updated_purchase_line_ids = [0];
            //P => R (All items quantity update)
            //R => P (Existing minus)
            //R => R (Exisitng quantity update, New product add, minus deleted products)
            $purchases = $request->input('purchases');
            foreach ($purchases as $purchase) {
                $get_product = Product::find($purchase['product_id']);
                $get_product->purchase_rate = $purchase['rate'];
                $get_product->save();
                //update existing purchase line
                if (isset($purchase['purchase_line_id'])) {
                    $purchase_line = PurchaseLine::findOrFail($purchase['purchase_line_id']);
                    $updated_purchase_line_ids[] = $purchase_line->id;
                    
                    //Update quantity for existing products
                    if ($before_status == 'received' && $transaction->main_status == 'received') {
                     //if status received update existing quantity
                        $this->updateProductQuantity($purchase['store_id'], $purchase['product_id'],$purchase['quantity'], $purchase['weight'] ?? 0, $purchase['width'] ?? 0, $purchase_line->quantity);
                    } elseif ($before_status == 'received' && $transaction->main_status != 'received') {
                        //decrease quantity only if status changed from received to not received
                            $this->decreaseProductQuantity(
                                $purchase['store_id'], $purchase['product_id'],$purchase['quantity'],$purchase['weight'] ?? 0, $purchase['width'] ?? 0
                            );
                    } elseif ($before_status != 'received' && $transaction->main_status == 'received') {
                        $this->updateProductQuantity($purchase_line->store_id, $purchase['product_id'],$purchase['quantity'],$purchase['weight'] ?? 0, $purchase['width'] ?? 0,);
                    }
                } else {
                    //create newly added purchase lines
                    $purchase_line = new PurchaseLine();
                    $purchase_line->product_id = $purchase['product_id'];
                    
                    //Increase quantity only if status is received
                    if ($transaction->main_status == 'received') {
                        $this->updateProductQuantity($purchase['store_id'], $purchase['product_id'],$purchase['quantity'],$purchase['weight'] ?? 0, $purchase['width'] ?? 0, );
                    }
                }
                
                $purchase_line->quantity = $this->num_uf($purchase['quantity'], $currency_details);
                $purchase_line->umo = $purchase['umo'] ?? null;
                $purchase_line->width = isset($purchase['width']) ? $this->num_uf($purchase['width'], $currency_details)*$exchange_rate : null;
                $purchase_line->weight = isset($purchase['weight']) ? $this->num_uf($purchase['weight'], $currency_details)*$exchange_rate : null;
                $purchase_line->unit_id = isset($purchase['unit_id']) ? $purchase['unit_id'] : $purchase_line->unit_id;
                $purchase_line->exchange_rate = isset($purchase['exchange_rate']) ? $this->num_uf($purchase['exchange_rate'], $currency_details) : 1;
                $purchase_line->size = isset($purchase['size']) ? $this->num_uf($purchase['size'], $currency_details)*$exchange_rate : null;
                $purchase_line->gage = isset($purchase['gage']) ? $this->num_uf($purchase['gage'], $currency_details)*$exchange_rate : null;
                $purchase_line->tax_id = $purchase['tax_id'] ?? null;
                $purchase_line->tax_amount = isset($purchase['tax_amount']) ? $this->num_uf($purchase['tax_amount'], $currency_details)*$exchange_rate : null;
                $purchase_line->store_id = isset($purchase['store_id']) ? $purchase['store_id'] : $purchase_line->store_id;
                $purchase_line->rate_inc_tax = $this->num_uf($purchase['rate_inc_tax'], $currency_details)*$exchange_rate;
                $purchase_line->rate = $this->num_uf($purchase['rate'], $currency_details)*$exchange_rate;
                $purchase_line->pack_qty = isset($purchase['pack_qty']) ? $this->num_uf($purchase['pack_qty'], $currency_details) : 0;
                $purchase_line->amount = $this->num_uf($purchase['line_total'], $currency_details)*$exchange_rate;
                $updated_purchase_lines[] = $purchase_line;
                
            }
            //unset deleted purchase lines
            $delete_purchase_line_ids = [];
            if (!empty($updated_purchase_line_ids)) {
                $delete_purchase_lines = PurchaseLine::where('transaction_id', $transaction->id)
                            ->whereNotIn('id', $updated_purchase_line_ids)
                            ->get();

                if ($delete_purchase_lines->count()) {
                    foreach ($delete_purchase_lines as $delete_purchase_line) {
                        $delete_purchase_line_ids[] = $delete_purchase_line->id;

                        //decrease deleted only if previous status was received
                        if ($before_status == 'received') {
                            $this->decreaseProductQuantity(
                                $delete_purchase_line->product_id,
                                $delete_purchase_line->store_id,
                                $delete_purchase_line->quantity
                            );
                        }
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
            
            $this->updatePaymentStatus($transaction->id, $transaction->final_total);
            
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
        return redirect('/purchases/local/'.$transaction->id);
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

    public function printInvoice($id)
    {
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
        $transaction = Purchase::where('id', $id)
        ->with(['lines_of_purchase', 'lines_of_purchase.product'])->first();
        $customer = $transaction->account;
        $output['is_enabled'] = true;
        $output['html_content'] = view('purchase.local.receipt', compact('transaction', 'customer'))->render();    
       
        return $output;
    }

}