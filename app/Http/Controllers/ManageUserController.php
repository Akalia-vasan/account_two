<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;
use DB;
class ManageUserController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('user.view') && !auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {

            $users = User::select(['id', 'first_name', 'last_name', 'mobile', 'email'])->get();

            return Datatables::of($users)
                ->addColumn(
                    'role',
                    '{{explode("#", App\Models\User::find($id)->getRoleNames()[0], 2)[0]}}'
                )
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <a data-href="{{route(\'user.edit\', [$id])}}" class="edit_user_button"><i class="fa fa-edit"  style="color:blue;font-size:3rem;"></i></a>
                        &nbsp;
                    @endcan
                    @can("user.delete")
                        <a data-href="{{route(\'user.destroy\', [$id])}}" class="delete_user_button"><i class="fa fa-trash" style="color:red;font-size:3rem;"></i></a>
                    @endcan'
                )
                ->removeColumn('id')
                ->rawColumns(['action', 'role'])
                ->make(true);
        }

        return view('manage_user.index');
    }

    public function create()
    {
        if (!auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }
        $roles = Role::where('guard_name', 'web')->get()->pluck('name', 'id');

        return view('manage_user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $check = User::where('email', $request->email)->first();
            if(isset($check))
            {
                $output = ['success' => false,
                            'msg' => 'The Email already exsit'
                        ];
                return $output;
            }
            if(!empty($request->mobile) && preg_match('/^[0-9]+$/', str_replace('-', '', $request->mobile)) == 0)
            {
                $output = ['success' => false,
                            'msg' => 'The mobile no only allow numeric values'
                        ];
                return $output;
            }
            if((!empty($request->mobile) && strlen(str_replace('-', '', $request->mobile)) < 10) || (!empty($request->mobile) && strlen(str_replace('-', '', $request->mobile)) > 10))
            {
                $output = ['success' => false,
                            'msg' => 'The mobile no not match correct format'
                        ];
                return $output;
            }
            $user_details = $request->only(['first_name', 'username', 'email', 'password', 'mobile']);
            
            $user_details['password'] = bcrypt($user_details['password']);


            //Create the user
            $user = User::create($user_details);

            $role_id = $request->input('role');
            $role = Role::findOrFail($role_id);
            $user->assignRole($role->name);
            $output = ['success' => true,
                            'data' => $user,
                            'msg' => __("Added Success")
                        ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("Something Went Wrong")
                        ];
        }

        return $output;
    }

    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $user = User::findOrFail($id);;
            $roles = Role::where('guard_name', 'web')->get()->pluck('name', 'id');

        
            return view('manage_user.edit')
                    ->with(compact('roles', 'user'));
        }
    }


    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                
                $user_data = $request->only(['first_name', 'email', 'mobile']);

                if (!empty($request->input('password'))) {
                    $user_data['password'] = bcrypt($request->input('password'));
                }
                $user = User::findOrFail($id);
                $user->update($user_data);

                $role_id = $request->input('role');
                $user_role = $user->roles->first();

                if ($user_role->id != $role_id) {
                    $user->removeRole($user_role->name);

                    $role = Role::findOrFail($role_id);
                    $user->assignRole($role->name);
                }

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

    public function destroy($id)
    {
        if (!auth()->user()->can('user.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $user = User::find($id);
                $user->delete();

                $output = ['success' => true,
                            'msg' => __("Deleted Success")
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
