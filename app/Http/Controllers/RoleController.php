<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Store;
class RoleController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('role.view') && !auth()->user()->can('role.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $roles = Role::select(['name', 'id', 'is_default']);

            return DataTables::of($roles)
                ->addColumn('action', function ($row) {
                    return '<a href="' . action('RoleController@edit', [$row->id]) . '" class=""><i class="glyphicon glyphicon-edit" style="font-size:4rem;color:#a000ff;"></i></a>
                        &nbsp;
                        <a data-href="' . action('RoleController@destroy', [$row->id]) . '" class="delete_role_button"><i class="glyphicon glyphicon-trash" style="font-size:4rem;color:#ff0037;"></i> </a>';
                })
                ->editColumn('name', function ($row) {
                    $role_name = $row->name;
                    
                    return $role_name;
                })
                ->removeColumn('id')
                ->removeColumn('is_default')
                ->rawColumns([1])
                ->make(false);
        }
        return view('role.index');
    }

    public function create()
    {
        if (!auth()->user()->can('role.create')) {
            abort(403, 'Unauthorized action.');
        }
        $locations = Store::get();
        return view('role.create')
                ->with(compact('locations'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $role_name = $request->input('name');
            $permissions = $request->input('permissions');

            $count = Role::where('name', $role_name)
                        ->count();
            if ($count == 0) {
                $role = Role::create([
                            'name' => $role_name,
                        ]);

                //Include location permissions
                $location_permissions = $request->input('location_permissions');
                if (!in_array('access_all_locations', $permissions) &&
                    !empty($location_permissions)) {
                    foreach ($location_permissions as $location_permission) {
                        $permissions[] = $location_permission;
                    }
                }
                if (!empty($permissions)) {
                    $role->syncPermissions($permissions);
                }
                $output = ['success' => 1,
                            'msg' => __("Role Added")
                        ];
            } else {
                $output = ['success' => 0,
                            'msg' => __("Role already exit")
                        ];
            }
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' => __("Something Went Wrong")
                        ];
        }
        return redirect('roles')->with('status', $output);
    }

}
