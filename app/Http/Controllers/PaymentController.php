<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactLedger;
use App\Models\Transaction;
use App\Models\TransactionPayment;
use App\Models\Bank;
use App\Models\Branch;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
class PaymentController extends Controller
{
    public function index()
    {
        $ledgers = ContactLedger::orderBy('id')->get();
        return view('payment.purchase.index', compact('ledgers'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'mode' => 'required|in:cash,cheque',
            'amount'      => 'required|numeric|min:0.01',
            'narration'   => 'nullable|string',

            // Selected invoices
            'transaction_ids'   => 'nullable|array',
            'transaction_ids.*' => 'exists:transactions,id',

        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {


            $mode = strtolower($request->mode);

            /*
            |--------------------------------------------------------------------------
            | Validate payment
            |--------------------------------------------------------------------------
            */

            if ($mode === 'cash') {

                $request->validate([
                    'amount' => 'required|numeric|min:0.01',
                ]);

                $payments = [
                    [
                        'amount' => (float) $request->amount,
                        'cheque_number' => null,
                        'bank_name' => null,
                        'cheque_due_date' => null,
                    ]
                ];

            } elseif ($mode === 'cheque') {

                

                /*
                |--------------------------------------------------------------------------
                | Multiple cheques
                |--------------------------------------------------------------------------
                */

                $payments = [];

                foreach ($request->cheques as $cheque) {

                    $payments[] = [
                        'type' => 'sell',
                        'amount' => (float) $cheque['amount'],
                        'cheque_number' => $cheque['cheque_no'],
                        'bank_code' => $cheque['bank_code'],
                        'branch_code' => $cheque['branch_code'],
                        'bank_name' => $cheque['bank_name'],
                        'branch_name' => $cheque['branch_name'],
                        'cheque_due_date' => $cheque['cheque_date'],
                    ];
                }

            } else {

                throw new \Exception('Invalid payment mode.');

            }


            /*
            |--------------------------------------------------------------------------
            | Get invoices
            |--------------------------------------------------------------------------
            */

            if (!empty($request->transaction_ids)) {

                $transactions = Transaction::whereIn(
                        'id',
                        $request->transaction_ids
                    )
                    ->lockForUpdate()
                    ->get();

            } else {

                /*
                |--------------------------------------------------------------------------
                | No invoice selected
                | Automatically pay oldest due invoices first
                |--------------------------------------------------------------------------
                */

                $transactions = Transaction::query()
                    ->where(function ($query) {
                        $query->whereNull('payment_status')
                            ->orWhereIn('payment_status', [
                                'due',
                                'partial'
                            ]);
                    })
                    ->orderBy('transaction_date', 'asc')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();
            }


            if ($transactions->isEmpty()) {

                throw new \Exception(
                    'No outstanding invoice found.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Process each payment
            |--------------------------------------------------------------------------
            */

            foreach ($payments as $paymentData) {

                $remainingPayment = $paymentData['amount'];

                /*
                |--------------------------------------------------------------------------
                | Apply this cheque/cash to invoices
                |--------------------------------------------------------------------------
                */

                foreach ($transactions as $transaction) {

                    if ($remainingPayment <= 0) {
                        break;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Already paid amount
                    |--------------------------------------------------------------------------
                    */

                    $alreadyPaid = TransactionPayment::where(
                            'transaction_id',
                            $transaction->id
                        )
                        ->sum('amount');


                    $invoiceTotal = (float) $transaction->final_total;

                    $invoiceBalance = $invoiceTotal - $alreadyPaid;


                    /*
                    |--------------------------------------------------------------------------
                    | Skip fully paid invoice
                    |--------------------------------------------------------------------------
                    */

                    if ($invoiceBalance <= 0) {
                        continue;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Amount allocated to this invoice
                    |--------------------------------------------------------------------------
                    */

                    $paymentForInvoice = min(
                        $remainingPayment,
                        $invoiceBalance
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Save payment
                    |--------------------------------------------------------------------------
                    */

                    $transactionPayment = new TransactionPayment();

                    $transactionPayment->transaction_id =
                        $transaction->id;

                    $transactionPayment->payment_ref_no =
                        $this->generateReferenceNumber();

                    $transactionPayment->paid_on =
                        $request->date;

                    $transactionPayment->method =
                        $mode;
                    $transactionPayment->type =
                        'sell';

                    $transactionPayment->amount =
                        $paymentForInvoice;

                    $transactionPayment->note =
                        $request->narration;


                    /*
                    |--------------------------------------------------------------------------
                    | Cheque details
                    |--------------------------------------------------------------------------
                    */

                    if ($mode === 'cheque') {

                        $transactionPayment->cheque_number =
                            $paymentData['cheque_number'];
                        $transactionPayment->bank_code =
                            $paymentData['bank_code'];
                        $transactionPayment->branch_code =
                            $paymentData['branch_code'];    
                        $transactionPayment->bank_name =
                            $paymentData['bank_name'];
                        $transactionPayment->branch_name =
                            $paymentData['branch_name'];
                        $transactionPayment->cheque_due_date =
                            $paymentData['cheque_due_date'];
                    }


                    $transactionPayment->created_by =
                        auth()->id();

                    $transactionPayment->save();


                    /*
                    |--------------------------------------------------------------------------
                    | Update transaction status
                    |--------------------------------------------------------------------------
                    */

                    $newPaidAmount =
                        $alreadyPaid + $paymentForInvoice;


                    if ($newPaidAmount >= $invoiceTotal) {

                        $paymentStatus = 'paid';

                    } elseif ($newPaidAmount > 0) {

                        $paymentStatus = 'partial';

                    } else {

                        $paymentStatus = 'due';
                    }


                    $transaction->payment_status =
                        $paymentStatus;

                    $transaction->save();


                    /*
                    |--------------------------------------------------------------------------
                    | Remaining amount from current cheque
                    |--------------------------------------------------------------------------
                    */

                    $remainingPayment -=
                        $paymentForInvoice;
                }


                /*
                |--------------------------------------------------------------------------
                | If this cheque has remaining amount
                |--------------------------------------------------------------------------
                */

                if ($remainingPayment > 0) {

                    $customer = ContactLedger::find(
                        $request->account_id
                    );

                    if ($customer) {

                        $customer->balance +=
                            $remainingPayment;

                        $customer->save();
                    }
                }
            }




            return redirect()
                ->back()
                ->with(
                    'success',
                    'Payment saved successfully.'
                );


        } catch (\Throwable $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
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

    public function getTotalPaid($transaction_id)
    {
        $total_paid = TransactionPayment::where('transaction_id', $transaction_id)
                ->select(DB::raw('SUM(IF( is_return = 0, amount, amount*-1))as total_paid'))
                ->first()
                ->total_paid;

        return $total_paid;
    }

    public function getDetails(Request $request)
    {
        $account = $request->account_id;
        $transactions = Transaction::where('transactions.account_id', $account)
        ->where('transactions.type', 'sell')
        ->where('transactions.status', 'final')
        ->whereIn('transactions.payment_status', ['partial', 'due'])
        ->where('transactions.is_direct_sale', 0)
        ;

        $data = $transactions->get();
        $data = $data->transform(function($item) {
            $payments = TransactionPayment::where('transaction_id',$item->id)
            ->sum('amount');
         
            $due = $item->final_total - $payments;
            return [
                'id' => $item->id,
                'acc_id' => $item->account_id,
                'invoice_no' => $item->invoice_no,
                'transaction_date' => date('Y-m-d', strtotime($item->transaction_date)),
                'final_total' => $item->final_total,
                'paid' => $payments,
                'due' => $due,
            ];

        });
        $output['transactions'] = $data;

        return $output;
    }

    public function getBank(Request $request)
    {
        $code = $request->code;

        $bank = Bank::where('code', $code)->first();

        return isset($bank) ? $bank->abbre : '';
    }

    public function getBranch(Request $request)
    {
        $code = $request->code;

        $bank = Branch::where('code', $code)->first();

        return isset($bank) ? $bank->abbre : '';
    }

    public function getChque(Request $request)
    {
        $code = $request->chequ_no;

        $payment = TransactionPayment::orderBy('id', 'DESC')->where('method', 'cheque')
        ->where('cheque_number', $code)->first();

        return $payment;
    }

}
