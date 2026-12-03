<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tax;
use DB;
use Yajra\DataTables\Facades\DataTables;
class TaxController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('tax.view') && !auth()->user()->can('tax.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $taxes = Tax::select(['name', 'tax_amount', 'type', 'id']);

            return Datatables::of($taxes)
                ->addColumn(
                    'action',
                    '
                    @can("tax.update")
                    <button data-href="{{action(\'TaxController@edit\', [$id])}}" class="btn-primary edit_tax_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>
                    
                    @endcan
                   '
                )
                ->removeColumn('id')
                ->rawColumns([3])
                ->make(false);
        }
        return view('tax.index');
    }

    public function create()
    {
        if (!auth()->user()->can('tax.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('tax.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('tax.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $tax =  new Tax();
            $tax->name = $request->name;
            $tax->tax_amount = $request->tax_amount;
            $tax->type = $request->type;
            $tax->save();

            $output = ['success' => true,
                            'data' => $tax,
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
        if (!auth()->user()->can('tax.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $tax = Tax::find($id);
            return view('tax.edit')
                ->with(compact('tax'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('tax.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $tax = Tax::findOrFail($id);
                $tax->name = $request->name;
                $tax->tax_amount = $request->tax_amount;
                $tax->type = $request->type;
                $tax->save();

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