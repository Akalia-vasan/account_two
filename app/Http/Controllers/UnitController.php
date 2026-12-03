<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use DB;
use Yajra\DataTables\Facades\DataTables;
class UnitController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('unit.view') && !auth()->user()->can('unit.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $units = Unit::select(['code', 'description', 'parent_id', 'id']);

            return Datatables::of($units)
                ->addColumn(
                    'action',
                    '
                    @can("unit.update")
                    <button data-href="{{action(\'UnitController@edit\', [$id])}}" class="btn-primary edit_unit_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>
                    
                    @endcan
                   '
                )
                ->editColumn(
                    'parent_id', function($row){
                        return $row->parent ? $row->parent->description : '';
                    })
                ->removeColumn('id')
                ->rawColumns([3])
                ->make(false);
        }
        return view('unit.index');
    }

    public function create()
    {
        if (!auth()->user()->can('unit.create')) {
            abort(403, 'Unauthorized action.');
        }
        $units = Unit::pluck('description', 'id')->toArray();
        return view('unit.create', compact('units'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('unit.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $unit =  new Unit();
            $unit->code = $request->code;
            $unit->description = $request->name;
            $unit->parent_id = $request->parent_id;
            $unit->save();

            $output = ['success' => true,
                            'data' => $unit,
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
        if (!auth()->user()->can('unit.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $unit = Unit::find($id);
            $units = Unit::pluck('description', 'id')->toArray();
            return view('unit.edit')
                ->with(compact('unit', 'units'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('unit.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $input = $request->only(['code', 'description', 'parent_id']);
                $unit = Unit::findOrFail($id);
                $unit->description = $input['description'];
                $unit->code = $input['code'];
                $unit->parent_id = $input['parent_id'];
                $unit->save();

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
