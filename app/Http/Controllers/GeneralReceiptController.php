<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GeneralReceipt;
use App\Models\GeneralReceiptLine;
use App\Models\TransactionPayment;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\ValidationException;
class GeneralReceiptController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('general-receipt.view') && !auth()->user()->can('general-receipt.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $ledgers = GeneralReceipt::
            select(['date','entity_id', 'mode', 'amount',  'id']);

            return Datatables::of($ledgers)
                ->addColumn(
                    'action',
                    '
                    @can("general-receipt.update")
                    <a href="{{action(\'GeneralReceiptController@show\', [$id])}}" class="edit_group_button"><i class="fa fa-eye" style="font-size:4rem;color:blue;"></i></a>
                    @endcan
                    '
                )
                ->removeColumn('id')
                ->rawColumns([4])
                ->make(false);
        }
        return view('general_receipts.index');
    }

    public function create()
    {
        if (!auth()->user()->can('general-receipt.create')) {
            abort(403, 'Unauthorized action.');
        }
        $entity_no = $this->getEntities();
        return view('general_receipts.create', compact('entity_no'));
    }

   

    public function getEntities()
    {
        $entities = DB::table('general_receipts')->count() + 1;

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
            $payment = GeneralReceipt::create([
                'date'      => $request->date,
                'entity_id' => $request->entity_id,
                'mode'      => $request->mode,
                'account_id' => 1104,
                'amount'    => $paymentAmount,
            ]);

            /*
             * ------------------------------------------------------
             * 3. Create Payment Lines
             * ------------------------------------------------------
             */
            foreach ($request->payments as $line) {
                if(!empty($line['type']) && !empty($line['account_id']) && !empty($line['amount'])) {
                    GeneralReceiptLine::create([
                        'general_receipt_id' => $payment->id,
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
            if ($request->mode == 'cheque'){
                foreach ($request->details as $detail) {
                    if (!empty($detail['cheque_number']) && !empty($detail['amount'])) {
                        TransactionPayment::create([
                            'transaction_id' => $payment->id,
                            'type' => 'receipt',
                            'method'   => 'cheque',
                            'amount' => $this->num_uf($detail['amount']),
                            'paid_on' => $request->date,

                            'cheque_number'     => $detail['cheque_number'],
                            'bank_code'         => $detail['bank_code'] ?? null,
                            'branch_code'       => $detail['branch_code'] ?? null,
                            'bank_name'           => $detail['bank_name'] ?? null,
                            'branch_name'         => $detail['branch_name'] ?? null,
                            'cheque_due_date'   => $detail['cheque_due_date'] ?? null,
                            'cheque_issued_date' => $detail['cheque_date'],

                            'bank_account_number' => null,
                            'bank_name'            => null,

                            'note' => $detail['note'] ?? null,
                        ]);
                    }
                }
            }
            
            return redirect()
                ->route('general-receipt.create')
                ->with('status', 'Receipt saved successfully.');

        } catch (ValidationException $e) {

            DB::rollBack();

            throw $e;

        } catch (\Throwable $e) {

            DB::rollBack();

            return redirect()
                ->route('general-receipt.create')
                ->with('status', $e->getMessage());
        }
    }

    public function show($id)
    {
        if (!auth()->user()->can('general-receipt.view')) {
            abort(403, 'Unauthorized action.');
        }
        $payment = GeneralReceipt::with('lines')->findOrFail($id);
        return view('general_receipts.show', compact('payment'));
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

                  