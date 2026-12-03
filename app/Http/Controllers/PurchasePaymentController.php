<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactLedger;
use App\Models\Transactions;
use App\Models\TransactionPayment;
use App\Models\Purchase;
use DB;
use Carbon\Carbon;
class PurchasePaymentController extends Controller
{
    public function __construct()
    {
        $this->dummyPaymentLine = ['method' => 'cash', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '', 'cheque_due_date' => '', 'cheque_issued_date' => '',
        'is_return' => 0, 'transaction_no' => ''];
    }
    public function index()
    {
        if (!auth()->user()->can('payment.create')) {
            abort(403, 'Unauthorized action.');
        }
        $customers = ContactLedger::orderBy('id', 'DESC')->pluck('account_name', 'id');
        $payment_line = $this->dummyPaymentLine;
        $payment_types = $this->payment_types();
        return view('purchase.payment.index', compact(
            'customers',
            'payment_line',
            'payment_types'
        ));
    }

    public function payment_types()
    {
        $payment_types = ['cash' => __('Cash'), 'card' => __('Card'), 'cheque' => __('Cheque'), 'bank_transfer' => __('Bank Transfer'), 'other' => __('Other')];


        return $payment_types;
    }

    public function getTransactions(Request $request)
    {
        $contact_id = $request->get('contact_id');
        $transactions = Purchase::where('status', 'local')
                    ->where('main_status', 'received')
                    ->where('account_id', $contact_id)->whereIn('payment_status', ['due', 'partial'])
                ->pluck('grn_no', 'id');
        return $transactions;    
    }

    public function getDetail(Request $request)
    {
        $id = $request->input('id');
        $query = Purchase::where('id', $id)
        ->select(
            'final_total',
            DB::raw('(SELECT SUM(tp.amount) FROM transaction_payments as tp WHERE tp.transaction_id = purchases.id AND tp.type = "local") as total_paid'),
        )->first();
        $return = Purchase::where('purchase_id', $id)
        ->sum('final_total');
        $output = [
            'final_total' => $query->final_total,
            'total_paid' => $query->total_paid,
            'return_amount' => $return,
            'due_amount' => $query->final_total - $query->total_paid - $return
        ];

        return $output;   
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('payment.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $transaction_id = $request->input('transaction_id');
            $transaction = Purchase::findOrFail($transaction_id);

            if ($transaction->payment_status != 'paid') {
                $inputs = $request->only(['amount','paid_on','note',
                'customer_id']);
         
                $inputs['transaction_id'] = $transaction->id;
                $inputs['amount'] = $this->num_uf($inputs['amount']);
                $inputs['created_by'] = auth()->user()->id;
                $inputs['type'] = 'local';

                if($request->mode === 'cash')
                {
                    TransactionPayment::create([
                            'transaction_id' => $transaction->id,
                            'payment_ref_no' => $this->generateReferenceNumber(),
                            'type' => 'local',
                            'method'   => 'cash',
                            'amount' => $this->num_uf($inputs['amount']),
                            'paid_on' => $inputs['paid_on'],
                            'note' => $inputs['note'] ?? null,
                            'payment_for' => $inputs['customer_id'] ?? null,
                        ]);
                }
                else
                {
                     foreach ($request->details as $detail) {

                        if ($request->mode === 'cheque') {

                            if (!empty($detail['cheque_number']) && !empty($detail['amount'])) {
                                TransactionPayment::create([
                                    'transaction_id' => $transaction->id,
                                    'type' => 'local',
                                    'method'   => 'cheque',
                                    'amount' => $this->num_uf($detail['amount']),
                                    'payment_ref_no' => $this->generateReferenceNumber(),
                                    'paid_on' => $inputs['paid_on'],

                                    'cheque_number'     => $detail['cheque_number'],
                                    'bank_code'         => $detail['bank_code'] ?? null,
                                    'branch_code'       => $detail['branch_code'] ?? null,
                                    'bank_name'           => $detail['bank_name'] ?? null,
                                    'branch_name'         => $detail['branch_name'] ?? null,
                                    'cheque_due_date'   => $detail['cheque_due_date'] ?? null,
                                    'cheque_issued_date' => $detail['cheque_date'],

                                    'bank_account_number' => null,
                                    'bank_name'            => null,

                                    'note' => $inputs['note'] ?? null,
                                    'payment_for' => $inputs['customer_id'] ?? null,
                                ]);
                            }
                        
                        }

                        elseif ($request->mode === 'C') {

                            /*
                            * Validate bank information
                            */
                            if (!empty($detail['bank_account_number']) && !empty($detail['bank_name']) && !empty($detail['amount'])) {

                                TransactionPayment::create([
                                    'transaction_id' => $transaction->id,
                                    'type' => 'local',

                                    'method'   => 'bank_transfer',
                                    'amount' => $this->num_uf($detail['amount']),
                                    'payment_ref_no' => $this->generateReferenceNumber(),
                                    'paid_on' => $inputs['paid_on'],

                                    'cheque_number'      => null,
                                    'cheque_due_date'    => null,
                                    'cheque_issued_date' => null,

                                    'bank_account_number' =>
                                        $detail['bank_account_number'],

                                    'bank_name' =>
                                        $detail['bank_name'],
                                        'branch_name' =>
                                        $detail['branch_name'],

                                    'note' => $inputs['note'] ?? null,
                                    'payment_for' => $inputs['customer_id'] ?? null,
                                ]);
                            }
                        }
                    }

                }

                //update payment status
                $this->updatePaymentStatus($transaction_id, $transaction->final_total);
                $payment = TransactionPayment::where('transaction_id', $transaction_id)->latest()->first();
            }

            $output = ['success' => true,
                            'msg' => __('Payment Added Success')
                        ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                          'msg' => __('Something Went Wrong')
                      ];
        }

        return redirect('/payments/' . $payment->id)->with('status', $output);
    }

    private function generateReferenceNumber()
    {
        $prefix = 'PA';
        $ref_count = TransactionPayment::count() + 1;
        $ref_digits =  str_pad($ref_count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $prefix . $ref_year . '/' . $ref_digits;

        return $ref_number;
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

    public function show($id)
    {
        
        $payment_detail = TransactionPayment::where('id', $id)
            ->first();
        $transaction = Purchase::find($payment_detail->transaction_id);
        $return = Purchase::where('purchase_id', $transaction->id)->get();
        $query = Purchase::where('id', $payment_detail->transaction_id)
        ->select(
            'final_total',
            DB::raw('(SELECT SUM(tp.amount) FROM transaction_payments as tp WHERE tp.transaction_id = purchases.id AND tp.type = "local") as total_paid'),
        )->first();
        $returns = Purchase::where('purchase_id', $payment_detail->transaction_id)
        ->sum('final_total');
        $output = [
            'final_total' => $query->final_total,
            'total_paid' => $query->total_paid,
            'return_amount' => $returns,
            'due_amount' => $query->final_total - $query->total_paid - $returns
        ];
        return view('purchase.payment.show', compact('payment_detail', 'transaction', 'return', 'output'));
    }
}
