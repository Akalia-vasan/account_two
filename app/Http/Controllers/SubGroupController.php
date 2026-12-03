<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use DB;
use Yajra\DataTables\Facades\DataTables;
class SubGroupController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('sub-group.view') && !auth()->user()->can('sub-group.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $groups = Group::
            whereNotNull('parent_id')->select(['code', 'description','parent_id','id'])->get();
            return Datatables::of($groups)
            ->addColumn(
                    'parent', function($row){
                        $parent = isset($row->parent) ? $row->parent->description : '';
                        return $parent;
                    }
                )
                ->addColumn(
                    'action',
                    '
                    @can("sub-group.update")
                    <button data-href="{{action(\'SubGroupController@edit\', [$id])}}" class="btn-primary edit_group_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>   
                    @endcan
                    '
                )
                ->removeColumn('parent_id')
                ->removeColumn('id')
                ->rawColumns([3])
                ->make(false);
        }
        return view('sub-group.index');
    }

    public function create()
    {
        if (!auth()->user()->can('sub-group.create')) {
            abort(403, 'Unauthorized action.');
        }
        $groups = Group::whereNull('parent_id')->pluck('description', 'id');
        return view('sub-group.create', compact('groups'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('sub-group.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $group =  new Group();
            $group->code = $request->code;
            $group->description = $request->description;
            $group->parent_id = $request->parent_id;
            $group->save();

            $output = ['success' => true,
                            'data' => $group,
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
        if (!auth()->user()->can('sub-group.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $group = Group::find($id);
            $groups = Group::whereNull('parent_id')->get(); 
            return view('sub-group.edit')
                ->with(compact('group', 'groups'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('sub-group.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $input = $request->only(['description', 'code', 'parent_id']);
                $group = Group::findOrFail($id);
                $group->description = $input['description'];
                $group->code = $input['code'];
                $group->parent_id = !empty($input['parent_id']) ? $input['parent_id'] : null;
                $group->save();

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
