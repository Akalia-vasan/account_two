<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bank;
use App\Models\BankTransaction;
use App\Models\BankTransactionLine;
use App\Models\TransactionPayment;
use App\Models\ContactLedger;
use Carbon\Carbon;
class BankTransactionController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('bank-transaction.view') && !auth()->user()->can('bank-transaction.create')) {
            abort(403, 'Unauthorized action.');
        }
        $transactions = BankTransaction::with('bank')->orderBy('transaction_date', 'desc')->get();
        if(request()->ajax()){
            return datatables()->of($transactions)
                ->addColumn('bank_name', function($row){
                    return $row->bank ? $row->bank->account_name. '-'. $row->bank->account_no : '';
                })
                ->addColumn('source', function($row){
                    return 'Cash & Cheque In Hand';
                })
                ->addColumn('action',
                    '@can("bank-transaction.view")
                    <a href="{{action(\'BankTransactionController@show\', [$id])}}" class=""><i class="fa fa-eye" style="font-size:4rem;color:#a000ff;"></i></a>
                    @endcan'                    
                )
                ->rawColumns(['bank_name', 'source', 'action'])
                ->make(true);
        }
        return view('bank_transactions.index');
    }

    public function create()
    {
        if (!auth()->user()->can('bank-transaction.create')) {
            abort(403, 'Unauthorized action.');
        }
        $banks = ContactLedger::where('general_leger_type_id', 8)->get(['id', 'account_no', 'account_name']);
        $ref_no = $this->getEntity();
        return view('bank_transactions.create', compact('banks', 'ref_no'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('bank-transaction.create')) {
            abort(403, 'Unauthorized action.');
        }
    //    try {
            $request->validate([
                'transaction_date' => 'required|date',
                'mode' => 'required|string|max:20',
            ]);

            
            $bankTransaction = new BankTransaction();
            $bankTransaction->ref_no = $request->ref_no;
            $bankTransaction->bank_id = $request->bank_id;
            $bankTransaction->transaction_date = $request->transaction_date;
            $bankTransaction->mode = $request->mode;
            $bankTransaction->bank_code = $request->bank_code;
            $bankTransaction->bank_name = $request->bank_name;
            $bankTransaction->source_code = '12501';
            $bankTransaction->source_name = 'Cash & cheque in hand';
            $bankTransaction->save();

            if ($request->mode === 'cheque') 
            {
                $transactions = $request->cheques;
            }
            else
            {
                $transactions = $request->cash;
            }

            
         
            if ($transactions) {
                foreach ($transactions as $transaction) {
                    if($transaction['amount'] > 0)
                    {
                        $payments = new TransactionPayment();
                        $payments->type = 'deposit';
                        $payments->payment_ref_no = $this->generateReferenceNumber();
                        $payments->paid_on = $request->transaction_date;
                        $payments->transaction_id = $bankTransaction->id;
                        $payments->amount = $this->num_uf($transaction['amount']) ?? 0;
                        $payments->method = $request->mode;

                        if ($request->mode === 'cheque') {
                            $payments->cheque_number = $transaction['cheque_no'];
                            $payments->bank_code = $transaction['bank_code'];
                            $payments->branch_code = $transaction['branch_code'];
                            $payments->cheque_due_date = $transaction['cheque_date'];
                        }
                        $payments->bank_name = $transaction['bank_name'];
                        $payments->branch_name = $transaction['branch_name'];
                        $payments->note = $request->mode == 'cash' ? $transaction['note'] : $transaction['cheque_no'] . $transaction['bank_code'] .$transaction['branch_code'];
                        $payments->save();
                    }
                    
             
                }
            }
    //    } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Error creating bank transaction: ' . $e->getMessage());
    //     }
        return redirect()->route('bank-deposits.index')->with('success', 'Bank transaction created successfully.');
    }

    private function generateReferenceNumber()
    {
        $ref_count = rand(1000,9999);
        $ref_digits =  str_pad($ref_count, 4, 0, STR_PAD_LEFT);

        $ref_year = Carbon::now()->year;
        $ref_number = $ref_year . '/' . $ref_digits;

        return $ref_number;
    }

    private function getEntity()
    {
        $transactions = BankTransaction::count();
        $entity  = $transactions + 1;

        return $entity;
    }

    public function show($id)
    {
        $transaction = BankTransaction::with('bank', 'bankTransactionLines')->findOrFail($id);
        return view('bank_transactions.show', compact('transaction'));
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


}
