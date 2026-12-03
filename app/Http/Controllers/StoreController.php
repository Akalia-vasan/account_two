<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use DB;
use Yajra\DataTables\Facades\DataTables;
class StoreController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('store.view') && !auth()->user()->can('store.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $stores = Store::select(['store_no', 'name', 'address','contact_person', 'department', 'id']);

            return Datatables::of($stores)
                ->addColumn(
                    'action',
                    '
                    @can("store.update")
                    <button data-href="{{action(\'StoreController@edit\', [$id])}}" class="btn-primary edit_store_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>
                    @endcan   
                   '
                )
                ->removeColumn('id')
                ->rawColumns([5])
                ->make(false);
        }
        return view('store.index');
    }

    public function create()
    {
        if (!auth()->user()->can('store.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('store.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('store.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $store =  new Store();
            $store->store_no = $request->store_no;
            $store->name = $request->name;
            $store->address = $request->address;
            $store->contact_person = $request->contact_person;
            $store->phone = $request->phone;
            $store->department = $request->department;
            $store->save();

            $output = ['success' => true,
                            'data' => $store,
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
        if (!auth()->user()->can('store.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $store = Store::find($id);

            return view('store.edit')
                ->with(compact('store'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('store.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $store = Store::find($id);
                $store->store_no = $request->store_no;
                $store->name = $request->name;
                $store->address = $request->address;
                $store->contact_person = $request->contact_person;
                $store->phone = $request->phone;
                $store->department = $request->department;
                $store->save();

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
