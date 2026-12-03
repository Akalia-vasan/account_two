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
use Illuminate\Support\Facades\Http;
class SellController extends Controller
{
    public function __construct()
    {
        $this->dummyPaymentLine = ['method' => 'credit', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '', 'cheque_due_date' => '', 'cheque_issued_date' => '',
        'is_return' => 0, 'transaction_no' => ''];
    }
    public function index()
    {
        if (!auth()->user()->can('sale.view') && !auth()->user()->can('sale.create')) {
            abort(403, 'Unauthorized action.');
        }
        $start = request()->start_date ?? date('m/d/Y');
        $end = request()->end_date ?? date('m/d/Y');
        $q = Transaction::orderBy('transactions.id', 'DESC')
        ->where('transactions.type', 'sell')
        ->where('transactions.status', 'final')
        ->where('transactions.is_direct_sale', 0)
        ->leftJoin('contact_ledgers', 'transactions.account_id', '=', 'contact_ledgers.id')
        ->select(
            'transactions.id',
            'transactions.transaction_date',
            'transactions.invoice_no',
            'transactions.bill_no',
            'contact_ledgers.account_name',
            'transactions.final_total',
        );

        if(!empty($start) && !empty($end))
        {
            $q->whereDate('transactions.transaction_date', '>=',  $start)
            ->whereDate('transactions.transaction_date', '<=',  $end);
        }
        
        
        $sells = $q->get();
        if (request()->ajax()) {
            return Datatables::of($sells)
            ->addColumn(
                'action',
                '
                @can("sale.view")
                <a href="{{action(\'SellController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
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
        return view('sale.index');
    }

    public function create(Request $request)
    {
        if (!auth()->user()->can('sale.create')) {
            abort(403, 'Unauthorized action.');
        }
        $type = $request->get('type');

        $reps = Representative::all();
        $stores = Store::pluck('name', 'id')->toArray();
        $invoice_no = $this->generateInvoice();
        $entry_no = $this->getEntryNo($type);
        $payment_lines[] = $this->dummyPaymentLine;
        $payment_types = $this->payment_types();
        $taxes = Tax::forBusinessDropdown(true, true);
        $tax = Tax::where('name', 'Vat')->first();
        $ledgers = ContactLedger::orderBy('id')->get();
        return view('sale.create', compact('entry_no', 'tax','reps', 'stores', 'payment_lines', 'payment_types', 'taxes', 'invoice_no', 'ledgers'));
    }

    public function createNoneVat(Request $request)
    {
        if (!auth()->user()->can('sale.create')) {
            abort(403, 'Unauthorized action.');
        }
        $type = $request->get('type');

        $reps = Representative::all();
        $stores = Store::pluck('name', 'id')->toArray();
        $invoice_no = $this->generateInvoice();
        $entry_no = $this->getEntryNo($type);
        $payment_lines[] = $this->dummyPaymentLine;
        $payment_types = $this->payment_types();
        $taxes = Tax::forBusinessDropdown(true, true);
        $tax = Tax::where('name', 'Vat')->first();
        $ledgers = ContactLedger::orderBy('id')->get();
        return view('sale.create_non_vat', compact('entry_no', 'tax','reps', 'stores', 'payment_lines', 'payment_types', 'taxes', 'invoice_no', 'ledgers'));
    }



    public function getEntryNo($type)
    {
        $entry = '';
        if($type == 1)
        {
            $count = Transaction::where('type', 'sell')->where('is_direct_sale', 0)->where('credit_type', 'V')->count();
            $entry = $count + 1;

        }
        else
        {
            $count = Transaction::where('type', 'sell')->where('is_direct_sale', 0)->where('credit_type', 'N')->count();
            $entry = $count + 1;
        }
        return $entry;
    }

    public function generateInvoice()
    {
        $prefix = 'IN';
        $count = Transaction::where('type', 'sell')->where('is_direct_sale', 0)->count() + 1;
        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $prefix.'/'.$ref_year . '-' . $ref_digits;

        return $ref_number;
    }

    public function payment_types()
    {
        $payment_types = ['cash' => __('Cash'), 'credit' => 'Credit', 'card' => __('Card'), 'cheque' => __('Cheque'), 'bank_transfer' => __('Bank Transfer'), 'other' => __('Other')];


        return $payment_types;
    }
    public function getProducts()
    {
        if (request()->ajax()) {
            $term = request()->input('term', '');
            $store_id = request()->input('location_id', '');

            $check_qty = request()->input('check_qty', false);
            $products = Product::leftjoin('product_stocks AS VLD','products.id', '=', 'VLD.product_id');


            //Include search
            if (!empty($term)) {
                $products->where(function ($query) use ($term) {
                    $query->where('products.name', 'like', '%' . $term .'%');
                    $query->orWhere('products.code', 'like', '%' . $term .'%');
                });
            }

       
            
            $products = $products->select(
                'products.id as product_id',
                'products.name',
                'VLD.qty_available',
                'products.retail_price as selling_price',
                'products.code as sub_sku',
            )
                        ->orderBy('VLD.qty_available', 'desc')->groupBy('products.id')
                        ->get();          
            return json_encode($products);
        }
    }

    public function getProductRow($product_id)
    {
        $output = [];
        try {
            $row_count = request()->get('product_row');
            $row_count = $row_count;
            $quantity = 1;
            $is_direct_sell = false;

            
            
            $product = $this->getDetailsProduct($product_id);
            $product->formatted_qty_available = $product->qty_available;
            //Get customer group and change the price accordingly
            $customer_id = request()->get('customer_id', null);
            // $cg = $this->contactUtil->getCustomerGroup($business_id, $customer_id);
            // $percent = (empty($cg) || empty($cg->amount)) ? 0 : $cg->amount;
            $product->default_sell_price = $product->default_sell_price;
			$product->quantity_ordered = $quantity;
            $currency_details = $this->purchaseCurrencyDetails();
            $units = Unit::pluck('code', 'id');
            $stores = Store::pluck('name', 'id');
            $output['success'] = true;
            $output['product'] = $product;
            $output['html_content'] =  view('sale.product_row')
                    ->with(compact('product', 'row_count','units', 'currency_details', 'stores', 'customer_id'))
                    ->render();

            $output['enable_sr_no'] = $product->serial_status;
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());

            $output['success'] = false;
            $output['msg'] = __('Item out of stock');
        }

        return $output;
    }

    public function getPromotionRow(Request $request)
    {

        if($request->ajax()) {
            $product_id = $request->product_id;
            $location_id = $request->location_id;
            $buy_product =  Product::leftjoin('product_stocks AS VLD','products.id', '=', 'VLD.product_id')
            // ->where('VLD.store_id', $location_id)
            ->where('products.id', $product_id);  
           
            $buy_product_available_qty = $buy_product->select('VLD.qty_available')->first();

            $output = ['success' => false,
                    'msg' => __("messages.something_went_wrong"),
                    'product_id' => $product_id,
                ];
            return $output;
        }
    }

    public function getDetailsProduct($product_id, $location_id = null, $check_qty = true)
    {
        $product = Product::find($product_id);
        $query = Product::leftjoin('product_stocks AS vld', 'products.id', '=', 'vld.product_id')
        ->leftjoin('purchase_lines AS PL', 'vld.product_id', '=', 'PL.product_id')
            ->where('products.id', $product_id);
            

        // //Add condition for check of quantity. (if stock is not enabled or qty_available > 0)
        // if ($check_qty) {
        //     $query->where(function ($query) use ($location_id) {
        //         $query->Where('vld.qty_available', '>', 0);
        //     });
        // }

        // if (!empty($location_id)) {
        //     //Check for enable stock, if enabled check for location id.
        //     $query->where(function ($query) use ($location_id) {
        //         $query->where('vld.store_id', $location_id);
        //     });
        // }

        $products = $query->select(
            "products.name as product_name",
            'products.id as product_id',
            'products.vat_percentage as vat',
            'products.unit_id',
            'products.is_weight',
            'products.name as product_actual_name',
            'products.code as sub_sku',
            'products.retail_price as default_sell_price',
            'vld.qty_available',
            
        )
            ->first();

        return $products;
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
        if (!auth()->user()->can('sale.create')) {
            abort(403, 'Unauthorized action.');
        }
        $input = $request->except('_token');
        $discount = [
            'discount_type' => $input['discount_type'],
            'discount_amount' => $input['discount_amount']
        ];


        if (empty($request->input('transaction_date'))) {
            $input['transaction_date'] =  Carbon::now();
        } else {
            $input['transaction_date'] = $this->uf_date($request->input('transaction_date'));
        }
        

        $transaction = new Transaction();
        // $transaction->store_id = $input['store_id'];
        $transaction->type = 'sell';
        $transaction->status = 'final';
        
        // $transaction->total_before_tax = $invoice_total['total_before_tax'];
        $transaction->transaction_date = $input['transaction_date'];
        $transaction->tax_id = $input['tax_rate_id'];
        $transaction->entry_no = $input['entry_no'] ;
        $transaction->invoice_no = $this->generateNo($input['credit_type']);
        $transaction->bill_no = $input['bill_no'];
        $transaction->po_no = $input['po_no'];
        $transaction->aod_no = $input['aod_no'];
        $transaction->credit_type = $input['credit_type'];
        $transaction->sale_type = $input['sale_type'] ?? null;
        $transaction->account_type = $input['account_type'] ?? null;
        $transaction->account_id = $input['account_id'];
        $transaction->rep_id = $input['rep_id'];
     
        $transaction->vat_type = $input['vat_type'];
        $transaction->discount_type = $input['discount_type'];
        $transaction->discount = $this->num_uf($input['discount_amount']);
        $transaction->tax_amount = $this->num_uf($input['tax_calculation_amount']);
        $transaction->final_total = $this->num_uf($input['final_total']);
        $transaction->tax_before_total = $this->num_uf($input['tax_before_total']);
        $transaction->created_by = auth()->user()->id;
        $transaction->delivery_date = $input['delivery_date'];
        $transaction->deliver_store_id = $input['deliver_store_id'];
        $transaction->save();

        $this->createOrUpdateSellLines($transaction, $input['products']);
       
        if ($transaction->status == 'final') {
            $payments = $request->input('payment');
            foreach ($payments as $payment) {
                TransactionPayment::create([
                    'type' => 'sell',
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
                ]);
            }
            //update payment status
            $this->updatePaymentStatus($transaction->id, $transaction->final_total);
        }

        return Http::acceptJson()
            ->post("http://localhost/account_jt/public/store-invoice", $input);
        // if ($transaction->status == 'final') {
        //     //update product stock
        //     foreach ($input['products'] as $product) {
        //         // if ($product['enable_stock']) {
        //             ProductStock::where('product_id', $product['product_id'])
        //             ->where('store_id', $input['store_id'])
        //             ->decrement('qty_available', $product['quantity']);
        //             // $this->decreaseProductQuantity(
        //             //     $product['product_id'],
        //             //     $product['tag_no'],
        //             //     $input['location_id'],
        //             //     $this->num_uf($product['quantity'])
        //             // );
        //     }
        // }
        // $receipt = $this->receiptContent($transaction->store_id, $transaction->id);
        // $msg = 'success';
        // $output = ['success' => 1, 'msg' => $msg, 'receipt' => $receipt];
        return redirect('invoices/'.$transaction->id);
    }

    public function generateNo($vat)
    {
        if($vat == 'V')
        {
            $count = Transaction::where('type', 'sell')->where('is_direct_sale', 0)->where('credit_type', 'V')->count() + 1;
            $prefix = date('y') . strtoupper(date('M')) . '_JTL1_';
        }
        else
        {
            $count = Transaction::where('type', 'sell')->where('is_direct_sale', 0)->where('credit_type', 'N')->count() + 1;
            $ref_year = Carbon::now()->year;
            $prefix = date('y') . strtoupper(date('M')) . '_JTL2_';
        }
        
        $ref_digits =  str_pad($count, 5, 0, STR_PAD_LEFT);

        
        $ref_number = $prefix. $ref_digits;

        return $ref_number;
    }

    private function receiptContent(
        $location_id,
        $transaction_id,
        $printer_type = null
    ) {
    
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
        $transaction = Transaction::where('id', $transaction_id)
        ->with(['sell_lines', 'sell_lines.product'])->first();
        $customer = $transaction->customer;

        $output['is_enabled'] = true;
        $layout = 'receipt';
            $output['html_content'] = view('sale.receipt', compact('transaction', 'customer'))->render();    
        return $output;
    }

    private function updatePaymentStatus($transaction_id, $final_amount = null)
    {
        $status = $this->calculatePaymentStatus($transaction_id, $final_amount);
        Transaction::where('id', $transaction_id)
            ->update(['payment_status' => $status]);

        return $status;
    }

    private function calculatePaymentStatus($transaction_id, $final_amount = null)
    {
        $total_paid = $this->getTotalPaid($transaction_id);

        if (is_null($final_amount)) {
            $final_amount = Transaction::find($transaction_id)->final_total;
        }
        $transaction = Transaction::find($transaction_id);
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

    public function createOrUpdateSellLines($transaction, $products, $return_deleted = false)
    {
        $lines_formatted = [];
        $modifiers_array = [];
        $edit_ids = [0];
        $modifiers_formatted = [];
        foreach ($products as $product) {

                $line = [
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

    /**
     * Adjust the quantity of product and its variation
     *
     * @param int $location_id
     * @param int $product_id
     * @param int $variation_id
     * @param float $increment_qty
     *
     * @return boolean
     */
    private function adjustQuantity($location_id, $product_id, $tag, $increment_qty)
    {
        if ($increment_qty != 0) {
            $enable_stock = Product::find($product_id)->enable_stock;

            if ($enable_stock == 1) {
                //Adjust Quantity in variations location table
                ProductStock::where('tag_no', $tag)
                    ->where('product_id', $product_id)
                    ->where('store_id', $location_id)
                    ->increment('qty_available', $increment_qty);

                //TODO:Update quantity in products table
                // Product::where('id', $product_id)
                //     ->increment('total_qty_available', $increment_qty);
            }
        }
    }

    public function show($id)
    {
        $purchase = Transaction::where('id', $id)
        ->where('type', 'sell')
        ->with(['sell_lines','customer', 'sell_lines.product'])->first();
        $total = $purchase->final_total;
        $paid_amount = TransactionPayment::where('type', 'sell')->where('transaction_id', $purchase->id)->sum('amount');
        $due_amount = $total - $paid_amount;
        return view('sale.show', compact('purchase', 'total', 'paid_amount', 'due_amount'));
    }

    
    public function printInvoice($id)
    {
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
        $purchase = Transaction::where('id', $id)
        ->with(['sell_lines', 'sell_lines.product'])->first();
        $purchase->status = 'final';
        $purchase->save();
        $customer = $purchase->customer;
        $output['is_enabled'] = true;
        $layout = 'receipt';
            $output['html_content'] = view('sale.receipt', compact('purchase', 'customer'))->render();    
        return $output;
    }

    public function quotationInvoice($id)
    {
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
        $transaction = Transaction::where('id', $id)
        ->with(['sell_lines', 'sell_lines.product'])->first();
       
        
        $customer = $transaction->customer;
        $output['is_enabled'] = true;
        $layout = 'receipt';
            $output['html_content'] = view('sale.quotation_receipt', compact('transaction', 'customer'))->render();    
        return $output;
    }

    public function generateQuo()
    {
        $prefix = 'QU';
        $count = Transaction::where('type', 'sell')->where('status', 'draft')->count() + 1;
        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $prefix.'/'.$ref_year . '-' . $ref_digits;

        return $ref_number;
    }

    public function filter()
    {
        return view('sale.filter');
    }

}
