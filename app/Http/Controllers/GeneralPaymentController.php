<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GeneralPayment;
use App\Models\GeneralPaymentLines;
use App\Models\TransactionPayment;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\ValidationException;
class GeneralPaymentController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('general-payment.view') && !auth()->user()->can('general-payment.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $ledgers = GeneralPayment::
            select(['date','entity_id', 'type', 'amount',  'id']);

            return Datatables::of($ledgers)
                ->addColumn(
                    'action',
                    '
                    @can("general-ledger.update")
                    <a href="{{action(\'GeneralPaymentController@show\', [$id])}}" class="edit_group_button"><i class="fa fa-eye" style="font-size:4rem;color:blue;"></i></a>
                    @endcan
                    '
                )
                ->removeColumn('id')
                ->rawColumns([4])
                ->make(false);
        }
        return view('general_payments.index');
    }

    public function create()
    {
        if (!auth()->user()->can('general-payment.create')) {
            abort(403, 'Unauthorized action.');
        }
        $entity_no = $this->getEntities();
        return view('general_payments.create', compact('entity_no'));
    }

    public function getAccounts(Request $request)
    {
        $type = $request->input('type');
        $accounts = DB::table('contact_ledgers')
            ->where('ledger_type', $type)
            ->get();

        return response()->json($accounts);
    }

    public function getEntities()
    {
        $entities = DB::table('general_payments')
            ->count() + 1;

        return $entities;
    }

     public function store(Request $request)
    {
        try {

            /*
             * ------------------------------------------------------
             * 1. Calculate General Payment Amount
             * ------------------------------------------------------
             */
            $paymentAmount = collect($request->payments)
                ->sum(function ($line) {
                    return (float) $line['amount'];
                });

            

            /*
             * ------------------------------------------------------
             * 2. Create General Payment Header
             * ------------------------------------------------------
             */
            $payment = GeneralPayment::create([
                'date'      => $request->date,
                'entity_id' => $request->entity_id,
                'type'      => $request->type,
                'mode'      => $request->mode,
                'payment_account_id'    => $request->payment_account_id,
                'amount'    => $paymentAmount,
            ]);

            /*
             * ------------------------------------------------------
             * 3. Create Payment Lines
             * ------------------------------------------------------
             */
            foreach ($request->payments as $line) {
                if(!empty($line['type']) && !empty($line['account_id']) && !empty($line['amount'])) {
                    GeneralPaymentLines::create([
                        'general_payment_id' => $payment->id,
                        'type'               => $line['type'],
                        'account_id'         => $line['account_id'],
                        'description'        => $line['narration'] ?? null,
                        'amount'             => $line['amount'],
                    ]);
                }
            }


            
            /*
             * ------------------------------------------------------
             * 8. Save Cheque / Bank Details
             * ------------------------------------------------------
             */

            foreach ($request->details as $detail) {

                if ($request->mode === 'Q') {

                    if (!empty($detail['cheque_number']) && !empty($detail['amount'])) {
                        TransactionPayment::create([
                            'transaction_id' => $payment->id,
                            'type' => 'general',
                            'method'   => 'cheque',
                            'amount' => $this->num_uf($detail['amount']),
                            'paid_on' => $request->date,

                            'cheque_number'     => $detail['cheque_number'],
                            'bank_code'         => $detail['bank_code'] ?? null,
                            'branch_code'       => $detail['branch_code'] ?? null,
                            'bank_name'           => $detail['bank_name'] ?? null,
                            'branch_name'         => $detail['branch_name'] ?? null,
                            'cheque_due_date'   => $detail['cheque_date'] ?? null,
                            'cheque_issued_date' => $detail['cheque_date'],

                            'bank_account_number' => null,
                            'bank_name'            => null,

                            'note' => $detail['note'] ?? null,
                        ]);
                    }
                   
                }

                elseif ($request->mode === 'C') {

                    /*
                     * Validate bank information
                     */
                    if (!empty($detail['bank_account_number']) && !empty($detail['bank_name']) && !empty($detail['amount'])) {

                        TransactionPayment::create([
                            'transaction_id' => $payment->id,
                            'type' => 'general',
                            'paid_on' => $request->date,

                            'method'   => 'bank_transfer',
                            'amount' => $this->num_uf($detail['amount']),

                            'cheque_number'      => null,
                            'cheque_due_date'    => null,
                            'cheque_issued_date' => null,

                            'bank_account_number' =>
                                $detail['bank_account_number'],

                            'bank_name' =>
                                $detail['bank_name'],
                                'branch_name' =>
                                $detail['branch_name'],

                            'note' => $detail['note'] ?? null,
                        ]);
                    }
                }
            }


            /*
             * ------------------------------------------------------
             * 10. Response
             * ------------------------------------------------------
             */
            return redirect()
                ->route('general-payment.create')
                ->with('status', 'Payment saved successfully.');

        } catch (ValidationException $e) {

            DB::rollBack();

            throw $e;

        } catch (\Throwable $e) {

            DB::rollBack();

            return redirect()
                ->route('general-payment.create')
                ->with('status', $e->getMessage());
        }
    }

    public function show($id)
    {
        if (!auth()->user()->can('general-payment.view')) {
            abort(403, 'Unauthorized action.');
        }
        $payment = GeneralPayment::with('lines')->findOrFail($id);
        return view('general_payments.show', compact('payment'));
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
