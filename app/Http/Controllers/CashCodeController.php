<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashCode;
use DB;
use Yajra\DataTables\Facades\DataTables;
class CashCodeController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('cash-code.view') && !auth()->user()->can('cash-code.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $codes = CashCode::select(['code','name', 'id']);

            return Datatables::of($codes)
                ->addColumn(
                    'action',
                    '
                    @can("cash-code.update")
                    <button data-href="{{action(\'CashCodeController@edit\', [$id])}}" class="btn-primary edit_code_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>
                    @endcan  
                   '
                )
                ->removeColumn('id')
                ->rawColumns([2])
                ->make(false);
        }
        return view('cash_code.index');
    }

    public function create()
    {
        if (!auth()->user()->can('cash-code.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('cash_code.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('cash-code.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $codde =  new CashCode();
            $codde->name = $request->name;
            $codde->code = $request->code;
            $codde->save();

            $output = ['success' => true,
                            'data' => $codde,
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
        if (!auth()->user()->can('cash-code.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $code = CashCode::find($id);

            return view('cash_code.edit')
                ->with(compact('code'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('cash-code.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $codde = CashCode::findOrFail($id);
                $codde->name = $request->name;
                $codde->code = $request->code;
                $codde->save();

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
