<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

use App\Models\ContactLedger;
use App\Models\GeneralLegerType;

use Yajra\DataTables\Facades\DataTables;
class DebitorLedgerController extends Controller
{
    public function index()
    {

        if (!auth()->user()->can('contact-ledger.view') && !auth()->user()->can('contact-ledger.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $ledgers = ContactLedger::
            select(['account_no','ledger_type',  'account_name', 'address','contact','status',
                    'id'
                    ]);

            return Datatables::of($ledgers)
                ->addColumn(
                    'action',
                    '
                    @can("contact-ledger.update")
                    <a href="{{action(\'DebitorLedgerController@edit\', [$id])}}" class="edit_group_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;color:blue;"></i></a>
                    @endcan
                    @can("contact-ledger.delete")
                    <a href="{{action(\'DebitorLedgerController@destroy\', [$id])}}" class="delete-general-leger"><i class="fa fa-trash" style="font-size:4rem;color:red;"></i></a>
                    @endcan
                    '
                )
                ->editColumn('ledger_type', function($row){
                    if($row->ledger_type == 1)
                    {
                        $type = "Creditor";
                    }
                    if($row->ledger_type == 2)
                    {
                        $type = "Debitor";
                    }
                    if($row->ledger_type == 3)
                    {
                        $type = "Creditor/Debitor";
                    }
                    if($row->ledger_type == 4)
                    {
                        $type = "GL";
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
                ->rawColumns([6])
                ->make(false);
        }
        return view('ledger.debtor.index');
    }

    public function create()
    {
        if (!auth()->user()->can('contact-ledger.create')) {
            abort(403, 'Unauthorized action.');
        }
        $count =  ContactLedger::count() + 1;
        $id = str_replace("CO-", "", str_pad($count, 4, 0, STR_PAD_LEFT));;
        $types = GeneralLegerType::whereNotNull('parent_id')->get();
        return view('ledger.debtor.create', compact('id', 'types'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('contact-ledger.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $ledger =  new ContactLedger();
            $ledger->ledger_type = $request->ledger_type;
            $ledger->general_leger_type_id = $request->general_ledger_type_id;
            $ledger->account_no = $request->account_no;
            $ledger->account_name = $request->account_name;
            $ledger->address = $request->address;
            $ledger->contact = $request->contact;
            $ledger->phone = $request->phone;
            $ledger->message = $request->message;
            $ledger->vat_no = $request->vat_no;
            $ledger->svat_no = $request->svat_no;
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
        if (!auth()->user()->can('contact-ledger.update')) {
            abort(403, 'Unauthorized action.');
        }
        $contact =  ContactLedger::find($id);
        $types = GeneralLegerType::whereNotNull('parent_id')->get();
        return view('ledger.debtor.edit', compact('contact', 'types'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('contact-ledger.update')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $ledger =  ContactLedger::find($id);
            $ledger->ledger_type = $request->ledger_type;
            $ledger->general_leger_type_id = $request->general_ledger_type_id;
            $ledger->account_no = $request->account_no;
            $ledger->account_name = $request->account_name;
            $ledger->address = $request->address;
            $ledger->contact = $request->contact;
            $ledger->phone = $request->phone;
            $ledger->message = $request->message;
            $ledger->vat_no = $request->vat_no;
            $ledger->svat_no = $request->svat_no;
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

        return redirect()->back()->with("msg",$msg);
    }

    public function destroy(Request $request, $id)
    {
        if (!auth()->user()->can('contact-ledger.delete')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $stamp =  ContactLedger::where('id', $id)->delete();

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
