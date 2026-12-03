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
class GRNController extends Controller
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
                @can("purchase.view")
                <a href="{{action(\'PurchaseController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("purchase.update")
                <a href="{{action(\'PurchaseController@edit\', [$id])}}" class=""><i class="fa fa-edit" style="font-size:4rem;color:#a000ff;"></i></a>
                @endcan
                @can("purchase.document")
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
        return view('purchase.local.grn');
    }

    public function grn($id)
    {
        if (!auth()->user()->can('purchase.grn')) {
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
        $ref_no = $this->generateOrderNo();
        return view('purchase.local.edit_grn', compact('ref_no','taxes', 'purchase', 'accounts', 'currency_details','stores', 'units', 'taxes'));
    }

    private function generateOrderNo()
    {
        $prefix = 'PO';
        $count = Purchase::where('status', 'local')->count() + 1;
        $ref_digits =  str_pad($count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $ref_year . '-' . $ref_digits;

        return $ref_number;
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
        return view('purchase.local.grn_create', compact('ref_no', 'payment_line', 'payment_types', 'taxes', 'accounts'));
    }

    public function payment_types()
    {
        $payment_types = ['cash' => __('Cash'), 'credit' => 'Credit', 'card' => __('Card'), 'cheque' => __('Cheque'), 'bank_transfer' => __('Bank Transfer'), 'other' => __('Other')];
        return $payment_types;
    }

    public function getPO()
    {
        
        if (request()->ajax()) {
            $term = request()->input('term', '');

            $po = Purchase::where('status', 'local')
                ->where('main_status', 'draft');
                
                
            if (!empty($term)) {
                $po->where(function ($query) use ($term) {
                        $query->where('purchase_no', 'like', '%'. $term . '%');
                });
            }
            $po->groupBy('id');
           
            $po = $po->select(
            'id as transaction_id',
            'purchase_no',
            'payment_status',
            'final_total as total'
            )->get();

            return json_encode($po);
        }
    }

    public function getPoDetails($id)
    {
        $output = [];
        $sell_details = PurchaseLine::
                        with(['product'])
                        ->where('purchase_lines.transaction_id', $id)
                        ->get();
        $purchase = Purchase::where('main_status', 'draft')
        ->where('status', 'local')
                    ->where('id', $id)->first();
        $account = $purchase->account;   
            $currency_details = $this->purchaseCurrencyDetails();
            $row_count = $sell_details->count();
            $stores = Store::pluck('name', 'id');
            $units =  Unit::pluck('description', 'id');
            $output['success'] = true;
            $output['sell_details'] = $sell_details;
            $output['purchase'] = $purchase;
            $output['account'] = $account;
            $output['sub_total'] = $sell_details->sum('amount');
            $output['html_content'] =  view('purchase.local.partial.grn_row_data')
                        ->with(compact('sell_details', 'row_count', 'purchase', 'currency_details', 'stores', 'units'))
                        ->render();
        

        return $output;
    }

}
