<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gage;
use DB;
use Yajra\DataTables\Facades\DataTables;
class GageController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {

            $gages = Gage::select(['gage', 'id']);

            return Datatables::of($gages)
                ->addColumn(
                    'action',
                    '
                    <button data-href="{{action(\'GageController@edit\', [$id])}}" class="btn-primary edit_gage_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>   
                   '
                )
                ->removeColumn('id')
                ->rawColumns([1])
                ->make(false);
        }
        return view('gage.index');
    }

    public function create()
    {
        return view('gage.create');
    }

    public function store(Request $request)
    {
        $msg = 'Created';
        try {
            $gage =  new Gage();
            $gage->gage = $request->gage;
            $gage->save();

            $output = ['success' => true,
                            'data' => $gage,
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
            $gage = Gage::find($id);

            return view('gage.edit')
                ->with(compact('gage'));
        }
    }

    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $gage = Gage::findOrFail($id);
                $gage->gage = $request->gage;
                $gage->save();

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
