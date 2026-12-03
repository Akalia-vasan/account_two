<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactLedger;
use App\Models\Product;
use App\Models\Currency;
use App\Models\Purchase;
use App\Models\Representative;
use App\Models\Store;
use App\Models\Unit;
use App\Models\Tax;
use Carbon\Carbon;
use App\Models\TransactionPayment;
use App\Models\RequestWorkflow;
use DB;
use Yajra\DataTables\Facades\DataTables;
use App\Mail\RequestMail;
use App\Mail\RejectMail;
use App\Mail\ApprovedMail;
use Illuminate\Support\Facades\Mail;
class PurchaseRequestController extends Controller
{
    public function __construct()
    {
        $this->dummyPaymentLine = ['method' => 'credit', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '', 'cheque_due_date' => '', 'cheque_issued_date' => '',
        'is_return' => 0, 'transaction_no' => ''];
    }

    public function index()
    {
        if (!auth()->user()->can('purchase-request.create') && !auth()->user()->can('purchase-request.view')) {
            abort(403, 'Unauthorized action.');
        }
        $purchases = Purchase::orderBy('purchases.id', 'DESC')
        ->where('purchases.main_status', 'draft')
        ->join('representatives', 'purchases.staff_id', '=', 'representatives.id')
        ->join('stores', 'purchases.store_id', '=', 'stores.id')
        ->where('purchases.status', 'non_purchase')
        ->select(
            'purchases.id',
            'purchases.transaction_date',
            'purchases.invoice_no',
            'representatives.name as staff_name',
            'stores.name as store_name',
            'purchases.approval_status'
        )->get();
        if (request()->ajax()) {
            return Datatables::of($purchases)
            ->addColumn(
                'action',
                '
                @can("purchase-request.view")
                <a href="{{action(\'PurchaseRequestController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("purchase-request.purchase")
                <a href="{{action(\'PurchaseRequestController@getPurchase\', [$id])}}" class=""><i class="fa fa-truck" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
               '
            )
            ->editColumn('transaction_date', function ($row) {
                return Carbon::parse($row->transaction_date)->format('d-m-Y');
            })
            ->editColumn('approval_status', function ($row) {
                $status = 'Pending';
                if ($row->approval_status == 1) {
                    $status = 'Approved';
                } elseif ($row->approval_status == 2) {
                    $status = 'Rejected';
                }
                return $status;
            })
            ->rawColumns(['action', 'approval_status', 'transaction_date'])
            ->make(true);
        }
        return view('purchase_requests.index');
    }

    public function create()
    {
        if (!auth()->user()->can('purchase-request.create')) {
            abort(403, 'Unauthorized action.');
        }
        $staffs = Representative::pluck('name', 'id');
        $stores = Store::pluck('name', 'id');
        $products = Product::all();
        $currencies = Currency::all();
        $units = Unit::all();
        $taxes = Tax::all();
        $ref_no = $this->generateRefNo();
        return view('purchase_requests.create', compact('products', 'currencies', 'units', 'taxes', 'staffs', 'stores', 'ref_no'));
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
                $units =  Unit::pluck('description', 'id');
                return view('purchase_requests.row_data_form')
                    ->with(compact(
                        'product',
                        'row_count',
                        'currency_details', 'units', 'type'
                    ));
                
            }
        }
    }

    public function generateRefNo()
    {
        $last_purchase = Purchase::orderBy('id', 'desc')->where('status',  'non_purchase')->first();
        if ($last_purchase) {
            $last_ref_no = $last_purchase->invoice_no;
            $last_number = intval(substr($last_ref_no, 3));
            $new_number = str_pad($last_number + 1, 4, '0', STR_PAD_LEFT);
            return 'PR-' . $new_number;
        } else {
            return 'PR-0001';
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
            $transaction->status = 'non_purchase';
            $transaction->transaction_date = date('Y-m-d h:i:s', strtotime($request->transaction_date));
            $transaction->delivery_date =  $request->delivery_date ?? null;
            $transaction->payment_status = 'due';
            $transaction->main_status =  'draft';
            $transaction->invoice_no = $request->invoice_no;
            $transaction->staff_id = $request->staff_id ?? null;
            $transaction->store_id = $request->store_id ?? null;
            $transaction->type = $request->type ?? null;

            $purchase_no =  null;

            $transaction->purchase_no = $purchase_no;
            $transaction->debit_type = $request->debit_type ?? null;
            $transaction->purchase_type = $request->purchase_type ?? null;
            $transaction->account_type = $request->account_type ?? null;
            $transaction->account_id = $request->account_id ?? null;
            $transaction->vat_type = $request->vat_type ?? null;
            $transaction->final_total = $this->num_uf($request->final_total, $currency_details)*$exchange_rate;
            $transaction->tax_id = $request->tax_id ?? null;
            $transaction->tax_amount = $this->num_uf($request->tax_amount, $currency_details)*$exchange_rate ?? 0;
            $transaction->discount_type = $request->discount_type ?? 'percentage';
            $transaction->discount_amount = $request->discount_amount ?? null;
            $transaction->created_by = $user_id;
            $transaction->details = $request->details ?? null;
           
            DB::beginTransaction();
            $transaction->save();
            
            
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

            }
            if (!empty($purchase_lines)) {
                $transaction->lines_of_purchase()->createMany($purchase_lines);
            }

            
            DB::commit();
            $output = ['success' => 1,
                            'msg' => __('Add success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
       
        }

         return redirect('/purchase-request/' . $transaction->id)->with('status', $output);
    }

    public function num_uf($number, $currency_details)
    {
        if (is_numeric($number)) {
            return $number;
        }
        $thousand_separator = $currency_details->thousand_separator ?? ',';
        $decimal_separator = $currency_details->decimal_separator ?? '.';

        // Remove thousand separators
        $number = str_replace($thousand_separator, '', $number);

        // Replace decimal separator with a dot
        if ($decimal_separator !== '.') {
            $number = str_replace($decimal_separator, '.', $number);
        }

        return floatval($number);
    }

    public function show($id)
    {
        if (!auth()->user()->can('purchase-request.view')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::with(['lines_of_purchase', 'lines_of_purchase.product', 'lines_of_purchase.unit','lines_of_purchase.store'])
            ->where('id', $id)
            ->first();
        if (!$purchase) {
            abort(404, 'Purchase request not found.');
        }
        return view('purchase_requests.show', compact('purchase'));
    }

    public function approval($id)
    {
        if (!auth()->user()->can('purchase-request.approval')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::with(['lines_of_purchase', 'lines_of_purchase.product', 'lines_of_purchase.unit','lines_of_purchase.store'])
            ->where('id', $id)
            ->first();
        if (!$purchase) {
            abort(404, 'Purchase request not found.');
        }
        return view('purchase_requests.view', compact('purchase'));
    }

    public function approve(Request $request, $id)
    {
        if (!auth()->user()->can('purchase-request.approve')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::findOrFail($id);
        $purchase->approval_status = 1;
        $purchase->approved_by = auth()->user()->id;
        $purchase->approval_reason = $request->approval_reason;
        $purchase->approved_at = now();
        $purchase->save();
        $workflow = new RequestWorkflow();
        $workflow->request_id = $purchase->id;
        $workflow->status = 1;
        $workflow->approved_by = 'P.Jeyarajan';
        $workflow->approval_reason = $request->approval_reason;
        $workflow->approved_at = now();
        $workflow->save();
        $data = [
            'ref_no' => $purchase->invoice_no,
            'staff' => $purchase->staff_id ? Representative::find($purchase->staff_id)->name : '',
            'date' => date('m/d/Y', strtotime($purchase->transaction_date)),
            'reason' => $purchase->approval_reason,
            'approver' => $purchase->approver->first_name,
            'url' => url('/purchase-request/' . $purchase->id),
        ];

        Mail::to(['jpack@jeyagroup.com'])->send(new ApprovedMail($data));

        return redirect()->back()->with('status', ['success' => 1, 'msg' => 'Purchase request approved successfully.']);
    }

    public function reject(Request $request, $id)
    {
        if (!auth()->user()->can('purchase-request.reject')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::findOrFail($id);
        $purchase->approval_status = 2;
        $purchase->approved_by = auth()->user()->id;
        $purchase->approval_reason = $request->approval_reason;
        $purchase->approved_at = now();
        $purchase->save();

        $workflow = new RequestWorkflow();
        $workflow->request_id = $purchase->id;
        $workflow->status = 2;
        $workflow->approved_by = 'P.Jeyarajan';
        $workflow->approval_reason = $request->approval_reason;
        $workflow->approved_at = now();
        $workflow->save();

        $data = [
            'ref_no' => $purchase->invoice_no,
            'staff' => $purchase->staff_id ? Representative::find($purchase->staff_id)->name : '',
            'date' => date('m/d/Y', strtotime($purchase->transaction_date)),
            'reason' => $purchase->approval_reason,
            'approver' => $purchase->approver->first_name,
            'url' => url('/purchase-request/' . $purchase->id),
        ];
        
        // Send email to the approver
        Mail::to(['jpack@jeyagroup.com'])->send(new RejectMail($data));

        return redirect()->back()->with('status', ['success' => 1, 'msg' => 'Purchase request rejected successfully.']);
    }

    public function sendApprovalEmail($id)
    {
        if (!auth()->user()->can('purchase-request.sent-mail')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::findOrFail($id);

        $workflow = new RequestWorkflow();
        $workflow->request_id = $purchase->id;
        $workflow->status = 0;
        $workflow->save();
        $data = [
            'ref_no' => $purchase->invoice_no,
            'staff' => $purchase->staff_id ? Representative::find($purchase->staff_id)->name : '',
            'date' => date('m/d/Y', strtotime($purchase->transaction_date)),
            'reason' => $purchase->details,
            'url' => url('/purchase-request/check/' . $purchase->id),
        ];
        
        // Send email to the approver
        Mail::to(['jtrade243@gmail.com'])->send(new RequestMail($data));
        return redirect()->back()->with('status', ['success' => 1, 'msg' => 'Approval email sent successfully.']);
    }

    public function check($id)
    {
        if (!auth()->user()->can('purchase-request.check')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::with(['lines_of_purchase', 'lines_of_purchase.product', 'lines_of_purchase.unit','lines_of_purchase.store', 'flows'])
            ->where('id', $id)
            ->first();
        if (!$purchase) {
            abort(404, 'Purchase request not found.');
        }

         return view('purchase_requests.check', compact('purchase'));
    }

    public function yes(Request $request, $id)
    {
        if (!auth()->user()->can('purchase-request.check')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::findOrFail($id);
        $workflow = RequestWorkflow::where('request_id', $id)->first();
        $workflow->status = 1;
        $workflow->approved_by = 'S.Janahan';
        $workflow->approval_reason = $request->approval_reason;
        $workflow->approved_at = now();
        $workflow->save();
        $purchase->approval_status = 1;
        $purchase->save();
        $data = [
            'ref_no' => $purchase->invoice_no,
            'staff' => $purchase->staff_id ? Representative::find($purchase->staff_id)->name : '',
            'date' => date('m/d/Y', strtotime($purchase->transaction_date)),
            'reason' => $workflow->approval_reason,
            'approver' => 'S.Janahan',
            'url' => url('/purchase-request/approval/' . $purchase->id),
        ];

        Mail::to(['pjr@jeyagroup.com'])->send(new RequestMail($data));

        return redirect()->back()->with('status', ['success' => 1, 'msg' => 'Approved successfully.']);
    }

    public function no(Request $request, $id)
    {
        if (!auth()->user()->can('purchase-request.check')) {
            abort(403, 'Unauthorized action.');
        }
        $purchase = Purchase::findOrFail($id);
        $workflow = RequestWorkflow::where('request_id', $id)->first();
        $workflow->status = 2;
        $workflow->approved_by = 'S.Janahan';
        $workflow->approval_reason = $request->approval_reason;
        $workflow->approved_at = now();
        $workflow->save();
        $purchase->approval_status = 2;
        $purchase->save();
        $data = [
            'ref_no' => $purchase->invoice_no,
            'staff' => $purchase->staff_id ? Representative::find($purchase->staff_id)->name : '',
            'date' => date('m/d/Y', strtotime($purchase->transaction_date)),
            'reason' => $workflow->approval_reason,
            'approver' => 'S.Janahan',
            'url' => url('/purchase-request/' . $purchase->id),
        ];

        Mail::to(['jpack@jeyagroup.com'])->send(new RejectMail($data));

        return redirect()->back()->with('status', ['success' => 1, 'msg' => 'Approved successfully.']);
    }

    public function getPurchase($id)
    {
        if (!auth()->user()->can('purchase-request.purchase')) {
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
        
        return view('purchase_requests.purchase', compact('taxes', 'purchase', 'accounts', 'currency_details','stores', 'units', 'taxes'));
    }

    public function payment_types()
    {
        $payment_types = ['cash' => __('Cash'), 'credit' => 'Credit', 'card' => __('Card'), 'cheque' => __('Cheque'), 'bank_transfer' => __('Bank Transfer'), 'other' => __('Other')];
        return $payment_types;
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

     public function storePurchase(Request $request)
    {
        if (!auth()->user()->can('purchase-request.purchase')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $exchange_rate = 1;
            $user_id = 1;
            $currency_details = $this->purchaseCurrencyDetails();
            $transaction = new Purchase();
            //unformat input values
            $transaction->main_status = 'draft';
            $transaction->status = 'local';
            $transaction->transaction_date = date('Y-m-d h:i:s', strtotime($request->transaction_date));
            $transaction->delivery_date =  $request->delivery_date;
            $transaction->payment_status = 'due';
            // $transaction->main_status =  $request->main_status;
            
            $transaction->purchase_no = $request->purchase_no;
            $transaction->type = $request->type;

            $invoice_no = $request->invoice_no;
            if(empty($request->invoice_no))
            {
                $invoice_no = $this->generateGRNNo();
            }

            $transaction->invoice_no = $invoice_no;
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
            $transaction->request_id = $request->request_id;
           
            DB::beginTransaction();
            $transaction->save();
            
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
                'rate_inc_tax' => isset($purchase['rate_inc_tax']) ? $this->num_uf($purchase['rate_inc_tax'], $currency_details)*$exchange_rate : 0,
                'rate' => $this->num_uf($purchase['rate'], $currency_details)*$exchange_rate,
                'pack_qty' => isset($purchase['pack_qty']) ? $this->num_uf($purchase['pack_qty'], $currency_details) : 0,
                'amount' => $this->num_uf($purchase['line_total'], $currency_details)*$exchange_rate,
                
                ];
                $purchase_lines[] = $new_purchase_line;

                // if($transaction->main_status == 'received')
                // {
                //     $this->updateProductQuantity(
                //         $purchase['store_id'], 
                //         $purchase['product_id'],
                //         $purchase['quantity']
                //     );
                // }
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
        return redirect('/purchases/local/'.$transaction->id)->with(['status', $output]);
        
    }

    private function generateGRNNo()
    {
        $prefix = 'PO';
        $count = Purchase::where('status', 'local')->count() + 1;
        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $prefix.'/'.$ref_year . '-' . $ref_digits;

        return $ref_number;
    }

}
