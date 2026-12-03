<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Size;
use DB;
use Yajra\DataTables\Facades\DataTables;
class SizeController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('size.view') && !auth()->user()->can('size.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $sizes = Size::select(['size', 'id']);

            return Datatables::of($sizes)
                ->addColumn(
                    'action',
                    '
                    @can("size.update")
                    <button data-href="{{action(\'SizeController@edit\', [$id])}}" class="btn-primary edit_size_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>
                    @endcan  
                   '
                )
                ->removeColumn('id')
                ->rawColumns([1])
                ->make(false);
        }
        return view('size.index');
    }

    public function create()
    {
        if (!auth()->user()->can('size.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('size.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('size.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $size =  new Size();
            $size->size = $request->size;
            $size->save();

            $output = ['success' => true,
                            'data' => $size,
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
        if (!auth()->user()->can('size.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $size = Size::find($id);

            return view('size.edit')
                ->with(compact('size'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('size.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $size = Size::findOrFail($id);
                $size->size = $request->size;
                $size->save();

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
