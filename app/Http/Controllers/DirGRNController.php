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
class DirGRNController extends Controller
{
    public function __construct()
    {
        $this->dummyPaymentLine = ['method' => 'credit', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '', 'cheque_due_date' => '', 'cheque_issued_date' => '',
        'is_return' => 0, 'transaction_no' => ''];
    }

    public function index()
    {
        if (!auth()->user()->can('grn.create') && !auth()->user()->can('grn.view')) {
            abort(403, 'Unauthorized action.');
        }

        $purchases = Purchase::orderBy('purchases.id', 'DESC')
        ->leftJoin('contact_ledgers', 'purchases.account_id', '=', 'contact_ledgers.id')
        ->where('purchases.main_status', 'received')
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
                @can("grn.view")
                <a href="{{action(\'PurchaseController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("grn.update")
                <a href="{{action(\'PurchaseController@edit\', [$id])}}" class=""><i class="fa fa-edit" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("grn.document")
                <a href="{{action(\'PurchaseController@document\', [$id])}}" class=""><i class="fa fa-file" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("purchase-payment.create")
                @if($payment_status != "paid")
                    <a href="{{action(\'TransactionPaymentController@addPayment\', [$id])}}" class="add_payment_modal"><i class="fa fa-money" aria-hidden="true"></i></a>
                @else
                    <a href="{{action(\'TransactionPaymentController@show\', [$id])}}" class="view_payment_modal"><i class="fa fa-money" aria-hidden="true" ></i></a>
                @endif
                @endcan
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
            ->editColumn(
                'main_status', function($row) {
                    $main_status = 'PO';
                if($row->main_status == 'received')
                {
                    $main_status = 'GRN';
                }
                return $main_status;
            })
            ->rawColumns(['action','main_status', 'final_total', 'total_paid', 'due'])
            ->make(true);
        }
        return view('purchase.dgrn.index');
    }

    public function filter()
    {
        return view('purchase.dgrn.filter');
    }

    public function create(Request $request)
    {
        if (!auth()->user()->can('grn.create')) {
            abort(403, 'Unauthorized action.');
        }
        $type = $request->type;
        $accounts = ContactLedger::orderBy('id', 'DESC')
        ->whereIn('ledger_type', [1, 3])
        ->select([
            'account_no',
            'account_name',
            'contact',
            'phone',
            'id',
        ])->get();
        $payment_line = $this->dummyPaymentLine;
        $payment_types = $this->payment_types();
        $taxes = Tax::get();
        $ref_no = $this->generateGRNNo($type); 
        return view('purchase.dgrn.create', compact('payment_line', 'payment_types', 'taxes', 'accounts', 'ref_no'));
    }

    public function createStore(Request $request)
    {
        if (!auth()->user()->can('grn.create')) {
            abort(403, 'Unauthorized action.');
        }
        $type = $request->type;
        $accounts = ContactLedger::orderBy('id', 'DESC')
        ->whereIn('ledger_type', [1, 3])
        ->select([
            'account_no',
            'account_name',
            'contact',
            'phone',
            'id',
        ])->get();
        $payment_line = $this->dummyPaymentLine;
        $payment_types = $this->payment_types();
        $taxes = Tax::get();
        $ref_no = $this->generateGRNNo($type); 
        return view('purchase.dgrn.create_store', compact('payment_line', 'payment_types', 'taxes', 'accounts', 'ref_no'));
    }



     private function generateGRNNo($type)
    {
        $count = Purchase::where('status', 'local')->where('main_status', 'received')->where('type', $type)->count() + 1;
        $ref_digits =  str_pad($count, 3 , 0, STR_PAD_LEFT);

        if($type == 1){
            $ref_number = '26-27-S'. $ref_digits;
        }else{
            $ref_number = '26-27-F'. $ref_digits;
        }

        return $ref_number;
    }

    public function payment_types()
    {
        $payment_types = ['cash' => __('Cash'), 'credit' => 'Credit', 'card' => __('Card'), 'cheque' => __('Cheque'), 'bank_transfer' => __('Bank Transfer'), 'other' => __('Other')];
        return $payment_types;
    }

     public function store(Request $request)
    {
        if (!auth()->user()->can('grn.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $exchange_rate = 1;
            $user_id = 1;
            $currency_details = $this->purchaseCurrencyDetails();
            $transaction = new Purchase();
            //unformat input values
            $transaction->main_status = 'received';
            $transaction->status = 'local';
            $transaction->transaction_date = date('Y-m-d h:i:s', strtotime($request->transaction_date));
            $transaction->delivery_date =  $request->delivery_date;
            $transaction->payment_status = 'due';
            // $transaction->main_status =  $request->main_status;
            
            $transaction->purchase_no = $request->purchase_no;
            $transaction->type = $request->type;
            $transaction->invoice_no = $request->invoice_no;
            $transaction->grn_no = $request->grn_no;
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
                        $purchase['quantity']
                    );
                }
            }
            if (!empty($purchase_lines)) {
                $transaction->lines_of_purchase()->createMany($purchase_lines);
            }
            
            // if($transaction->main_status == 'received'){
            //     $payments = $request->input('payment');
            
            //     foreach ($payments as $payment) {
            //         TransactionPayment::create([
            //             'type' => 'local',
            //             'transaction_id' => $transaction->id,
            //             'amount' => $payment['method'] !==  'credit' ? $this->num_uf($payment['amount']) : 0,
            //             'credit_amount' => $payment['method'] ==  'credit' ? $this->num_uf($payment['amount']) : null,
            //             'method' => $payment['method'],
            //             'card_transaction_number' => $payment['card_transaction_number'] ?? null,
            //             'card_number' => $payment['card_number'] ?? null,
            //             'card_type' => $payment['card_type'] ?? null,
            //             'card_holder_name' => $payment['card_holder_name'] ?? null,
            //             'card_month' => $payment['card_month'] ?? null,
            //             'card_security' => $payment['card_security'] ?? null,
            //             'cheque_number' => $payment['cheque_number'] ?? null,
            //             'cheque_issued_date' => $payment['cheque_issued_date'] ?? null,
            //             'cheque_due_date' => $payment['cheque_due_date'] ?? null,
            //             'bank_account_number' => $payment['bank_account_number'] ?? null,
            //             'note' => $payment['note'],
            //             'created_by' => auth()->user()->id,
            //             'payment_ref_no' => $this->generateReferenceNumber(),
            //             'ref_no' => $payment['ref_no'] ?? null,
            //             'paid_on' => date('Y-m-d')
            //         ]);
            //     //update payment status
            //     $this->updatePaymentStatus($transaction->id, $transaction->final_total);
            //     }
            // }
            
            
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
        return redirect('/purchases/local/'.$transaction->id)->with(['status', $output]);
        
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
            $variation_location_d->save();

        }

        return true;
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
}
