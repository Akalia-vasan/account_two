<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditType;
use DB;
use Yajra\DataTables\Facades\DataTables;
class CreditTypeController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {

            $types = CreditType::select(['code', 'name', 'id']);

            return Datatables::of($types)
                ->addColumn(
                    'action',
                    '
                    <button data-href="{{action(\'CreditTypeController@edit\', [$id])}}" class="btn-primary edit_credit_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>   
                   '
                )
                ->removeColumn('id')
                ->rawColumns([2])
                ->make(false);
        }
        return view('credit.index');
    }

    public function create()
    {
        return view('credit.create');
    }

    public function store(Request $request)
    {
        $msg = 'Created';
        try {
            $type =  new CreditType();
            $type->code = $request->code;
            $type->name = $request->name;
            $type->save();

            $output = ['success' => true,
                            'data' => $type,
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
        if (request()->ajax()) {
            $type = CreditType::find($id);

            return view('credit.edit')
                ->with(compact('type'));
        }
    }

    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $input = $request->only(['name', 'code']);
                $type = CreditType::findOrFail($id);
                $type->name = $input['name'];
                $type->code = $input['code'];
                $type->save();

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
