<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use DB;
use Yajra\DataTables\Facades\DataTables;
class GroupController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('group.view') && !auth()->user()->can('group.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $groups = Group::whereNull('parent_id')->select(['code', 'description','id'])->get();
            return Datatables::of($groups)
                ->addColumn(
                    'action',
                    '
                    @can("group.update")
                    <button data-href="{{action(\'GroupController@edit\', [$id])}}" class="btn-primary edit_group_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>   
                   @endcan
                    '
                )
                ->removeColumn('id')
                ->rawColumns([2])
                ->make(false);
        }
        return view('group.index');
    }

    public function create()
    {
        if (!auth()->user()->can('group.create')) {
            abort(403, 'Unauthorized action.');
        }
        $groups = Group::pluck('description', 'id');
        return view('group.create', compact('groups'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('group.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $group =  new Group();
            $group->code = $request->code;
            $group->description = $request->description;
            // $group->parent_id = $request->parent_id;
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
        if (!auth()->user()->can('group.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $group = Group::find($id);
            $groups = Group::get(); 
            return view('group.edit')
                ->with(compact('group', 'groups'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('group.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $input = $request->only(['description', 'code', 'parent_id']);
                $group = Group::findOrFail($id);
                $group->description = $input['description'];
                $group->code = $input['code'];
                // $group->parent_id = !empty($input['parent_id']) ? $input['parent_id'] : null;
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

    public function getSubGroup(Request $request)
    {
        if (!empty($request->get('group_id'))) {
            $group_id = $request->get('group_id');
            
            $groups = Group::where('parent_id', $group_id)
                        ->select(['description', 'code', 'id'])
                        ->get();
            $html = '<option value="">None</option>';
            if (!empty($groups)) {
                foreach ($groups as $group) {
                    $html .= '<option value="' . $group->id .'" data-code="' .$group->code. '">' .$group->description . '</option>';
                }
            }
            echo $html;
            exit;
        }
    }
}
