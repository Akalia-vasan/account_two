<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Bank;
use DB;
use Yajra\DataTables\Facades\DataTables;
class BranchController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('branch.view') && !auth()->user()->can('branch.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $branches = Branch::join('banks', 'branches.bank_id', '=', 'banks.id')
            ->select([
                'banks.code as bank_code', 
                'banks.name as bank_name',
                'branches.code as branch_code', 
                'branches.name as branch_name', 
                'branches.abbre',
                'branches.c_mode',
                'branches.c_days',
                'branches.rec', 
                'branches.id'
            ])->get();

            return Datatables::of($branches)
                ->addColumn(
                    'action',
                    '
                    <button data-href="{{action(\'BranchController@edit\', [$id])}}" class="btn-primary edit_bank_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>   
                   '
                )
                ->removeColumn('id')
                ->rawColumns([8])
                ->make(false);
        }
        return view('branch.index');
    }

    public function create()
    {
        if (!auth()->user()->can('branch.create')) {
            abort(403, 'Unauthorized action.');
        }
        $banks = Bank::all();
        return view('branch.create', compact('banks'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('branch.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $branch =  new Branch();
            $branch->bank_id = $request->bank_id;
            $branch->code = $request->code;
            $branch->name = $request->name;
            $branch->abbre = $request->abbre;
            $branch->c_mode = $request->c_mode;
            $branch->c_days = $request->c_days;
            $branch->rec = $request->rec;
            $branch->save();

            $output = ['success' => true,
                            'data' => $branch,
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
        if (!auth()->user()->can('branch.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $branch = Branch::find($id);
            $banks = Bank::all();
            return view('branch.edit')
                ->with(compact('branch', 'banks'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('branch.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $branch = Branch::find($id);
                $branch->bank_id = $request->bank_id;
                $branch->code = $request->code;
                $branch->name = $request->name;
                $branch->abbre = $request->abbre;
                $branch->c_mode = $request->c_mode;
                $branch->c_days = $request->c_days;
                $branch->rec = $request->rec;
                $branch->save();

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
