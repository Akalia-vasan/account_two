<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

use App\Models\ContactLedger;
class CreditLedgerController extends Controller
{
    public function index()
    {
        return view('ledger.credit.index');
    }

    public function create()
    {
        return view('ledger.credit.create');
    }

    public function store(Request $request)
    {
        $msg = 'Created';
        try {
            $ledger =  new ContactLedger();
            $ledger->ledger_type = 1;
            $ledger->account_no = $request->account_no;
            $ledger->account_name = $request->account_name;
            $ledger->address = $request->address;
            $ledger->contact = $request->contact;
            $ledger->phone = $request->phone;
            $ledger->message = $request->message;
            $ledger->customer_type = $request->customer_type;
            $ledger->vat_no = $request->vat_no;
            $ledger->credit_limit = $request->credit_limit ? $request->credit_limit : 0;
            $ledger->save();
            $output = ['success' => 1,
                'msg' =>  'Added Success'
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return redirect()->back()->with("status", $output);
    }
}
