<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bank;
use DB;
use Yajra\DataTables\Facades\DataTables;
class BankController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('bank.view') && !auth()->user()->can('bank.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $banks = Bank::select(['code', 'name', 'abbre','no_of_branch', 'rec', 'id']);

            return Datatables::of($banks)
                ->addColumn(
                    'action',
                    '
                    @can("bank.update")
                    <button data-href="{{action(\'BankController@edit\', [$id])}}" class="btn-primary edit_bank_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>
                    @endcan
                   '
                )
                ->removeColumn('id')
                ->rawColumns([5])
                ->make(false);
        }
        return view('bank.index');
    }

    public function create()
    {
        if (!auth()->user()->can('bank.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('bank.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('bank.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $bank =  new Bank();
            $bank->code = $request->code;
            $bank->name = $request->name;
            $bank->abbre = $request->abbre;
            $bank->no_of_branch = $request->no_of_branch;
            $bank->rec = $request->rec;
            $bank->save();

            $output = ['success' => true,
                            'data' => $bank,
                            'msg' => __("Added Success")];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return $output;
    }

    public function edit($id)
    {
        if (!auth()->user()->can('bank.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $bank = Bank::find($id);

            return view('bank.edit')
                ->with(compact('bank'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('bank.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $bank = Bank::find($id);
                $bank->code = $request->code;
                $bank->name = $request->name;
                $bank->abbre = $request->abbre;
                $bank->no_of_branch = $request->no_of_branch;
                $bank->rec = $request->rec;
                $bank->save();

                $output = ['success' => true,
                            'msg' => __("Updated Success")
                            ];
            } catch (\Exception $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => __("Something Went Wrong")
                        ];
            }

            return $output;
        }
    }
}
