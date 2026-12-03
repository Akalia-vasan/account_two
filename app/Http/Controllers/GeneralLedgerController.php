<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GeneralLedger;
use DB;
use Yajra\DataTables\Facades\DataTables;
class GeneralLedgerController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('general-ledger.view') && !auth()->user()->can('general-ledger.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $ledgers = GeneralLedger::
            select(['account_no', 'account_name', 'account_type_id','transaction_type','status',
                    'id'
                    ]);

            return Datatables::of($ledgers)
                ->addColumn(
                    'action',
                    '
                    @can("general-ledger.update")
                    <a href="{{action(\'GeneralLedgerController@edit\', [$id])}}" class="edit_group_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;color:blue;"></i></a>
                    @endcan
                    @can("general-ledger.delete")
                    <a href="{{action(\'GeneralLedgerController@destroy\', [$id])}}" class="delete-general-leger"><i class="fa fa-trash" style="font-size:4rem;color:red;"></i></a>
                    @endcan
                    '
                )
                ->editColumn('account_type_id', function($row){
                    $type = "Main";
                    if($row->account_type_id == 'M')
                    {
                        $type = "Main";
                    }
                    if($row->account_type_id == 'G')
                    {
                        $type = "General";
                    }
                    if($row->account_type_id == 'D')
                    {
                        $type = "Detail";
                    }

                    return $type;
              
                })
                ->editColumn('status', function($row){
                    $type = 'Active';
                    if($row->status == 1)
                    {
                        $type = 'Active';
                    }
                    if($row->status == 0)
                    {
                        $type = 'Inactive';
                    }

                    return $type;
              
                })
                ->removeColumn('id')
                ->rawColumns([5])
                ->make(false);
        }
        return view('ledger.general.index');
    }

    public function create()
    {
        if (!auth()->user()->can('general-ledger.create')) {
            abort(403, 'Unauthorized action.');
        }
        $count =  GeneralLedger::count() + 1;
        $id = str_replace("GL-", "", str_pad($count, 4, 0, STR_PAD_LEFT));;
        return view('ledger.general.create', compact('id'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('general-ledger.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $ledger =  new GeneralLedger();
            $ledger->account_no = $request->account_no;
            $ledger->account_name = $request->account_name;
            $ledger->account_type_id = $request->account_type_id;
            $ledger->post_account_no = $request->post_account_no;
            $ledger->transaction_type = $request->transaction_type;
            $ledger->opening_balance = $request->opening_balance ? $request->opening_balance : 0;
            $ledger->closing_balance = $request->closing_balance ? $request->closing_balance : 0;
            $ledger->posting_date = $request->posting_date;
            $ledger->save();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return redirect()->back()->with("msg",$msg);
    }

    public function edit($id)
    {
        if (!auth()->user()->can('general-ledger.update')) {
            abort(403, 'Unauthorized action.');
        }
        $ledger =  GeneralLedger::find($id);
        return view('ledger.general.edit', compact('ledger'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('general-ledger.update')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Updated';
        try {
            $ledger =  GeneralLedger::find($id);
            $ledger->account_no = $request->account_no;
            $ledger->account_name = $request->account_name;
            $ledger->account_type_id = $request->account_type_id;
            $ledger->post_account_no = $request->post_account_no;
            $ledger->transaction_type = $request->transaction_type;
            $ledger->opening_balance = $request->opening_balance ? $request->opening_balance : 0;
            $ledger->closing_balance = $request->closing_balance ? $request->closing_balance : 0;
            $ledger->posting_date = $request->posting_date;
            $ledger->status = $request->status;
            $ledger->remark = $request->remark;
            $ledger->save();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return redirect('/general-ledger')->with("msg",$msg);
    }

    public function destroy(Request $request, $id)
    {
        if (!auth()->user()->can('general-ledger.delete')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $stamp =  GeneralLedger::where('id', $id)->delete();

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
