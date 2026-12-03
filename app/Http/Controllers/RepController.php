<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Representative;
use DB;
use Yajra\DataTables\Facades\DataTables;
class RepController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('rep.view') && !auth()->user()->can('rep.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $reps = Representative::select(['code', 'name', 'id']);

            return Datatables::of($reps)
                ->addColumn(
                    'action',
                    '
                    <button data-href="{{action(\'RepController@edit\', [$id])}}" class="btn-primary edit_rep_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>   
                   '
                )
                ->removeColumn('id')
                ->rawColumns([2])
                ->make(false);
        }
        return view('rep.index');
    }

    public function create()
    {
        if (!auth()->user()->can('rep.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('rep.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('rep.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $rep =  new Representative();
            $rep->code = $request->code;
            $rep->name = $request->name;
            $rep->save();

            $output = ['success' => true,
                            'data' => $rep,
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
        if (!auth()->user()->can('rep.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $rep = Representative::find($id);

            return view('rep.edit')
                ->with(compact('rep'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('rep.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $input = $request->only(['name', 'code']);
                $rep = Representative::findOrFail($id);
                $rep->name = $input['name'];
                $rep->code = $input['code'];
                $rep->save();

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
