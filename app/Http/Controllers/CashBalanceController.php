<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashCode;
use App\Models\CashBalance;
use Yajra\DataTables\Facades\DataTables;
class CashBalanceController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('cash-balance.view') && !auth()->user()->can('cash-balance.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $cashes = CashBalance::select([ 'date', 'ref_no', 'id']);

            return Datatables::of($cashes)
                ->addColumn(
                    'action',
                    '
                    @can("petty-cash.update")
                    <a href="{{action(\'CashBalanceController@edit\', [$id])}}"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></a>
                    <a href="{{action(\'CashBalanceController@show\', [$id])}}"><i class="glyphicon glyphicon-eye-open" style="font-size:4rem;"></i></a>
                    @endcan  
                   '
                )
                ->removeColumn('id')
                ->rawColumns([2])
                ->make(false);
        }
        return view('cash_balance.index');
    }

    public function create()
    {
        if (!auth()->user()->can('cash-balance.create')) {
            abort(403, 'Unauthorized action.');
        }
        $ref_no = $this->generateRefNo();
        $cash = CashBalance::orderBy('id', 'desc')->first();
        return view('cash_balance.create', compact('ref_no', 'cash'));
    }

    public function generateRefNo()
    {
        $lastCash = CashBalance::orderBy('id', 'desc')->first();
        if ($lastCash) {
            $lastRefNo = $lastCash->ref_no;
            $lastNumber = (int)substr($lastRefNo, 3); // Assuming the format is "PC-0001"
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            return $newNumber;
        } else {
            return '0001';
        }
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('cash-balance.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
             
            $cash = new CashBalance();
            $cash->ref_no = $request->ref_no;
            $cash->date = $request->date;
            
            
            $cash->save();
            
            foreach ($request->cash as $line) {
                $lines = new \App\Models\CashBalanceLine();
                $lines->cash_balance_id = $cash->id;
                $lines->cash_code_id = $line['code_id'];
                $lines->bf_amount = $this->num_uf($line['bf_amount']);
                $lines->add_amount = $this->num_uf($line['add_amount']);
                $lines->deduct_amount = $this->num_uf($line['deduct_amount']);
                $lines->balance_amount = $this->num_uf($line['balance_amount']);
                $lines->save();  
            }
        } catch (\Exception $e) {
            DB::rollBack();
        }

         return redirect()->back()->with('success', __('Created successfully'));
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

    public function edit($id)
    {


    }

    public function show($id)
    {
        if (!auth()->user()->can('cash-balance.view')) {
            abort(403, 'Unauthorized action.');
        }
        $cash = CashBalance::findOrFail($id);
        return view('cash_balance.show', compact('cash'));
    }

}
