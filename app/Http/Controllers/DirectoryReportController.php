<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GeneralLedger;
use App\Models\ContactLedger;
use App\Models\Product;
use App\Models\Bank;
use App\Models\Branch;
use Yajra\DataTables\Facades\DataTables;
class DirectoryReportController extends Controller
{
    public function generalLedger(Request $request)
    {
        if (request()->ajax()) {
            $to = $request->to;
            $from = $request->from;
            $ledgers = GeneralLedger::orderBy('id', 'DESC')
            ->select([
                'account_no',
                'account_name',
                'account_type_id',
                'transaction_type',
                'id',
            ]);

            if(isset($from) && isset($to))
            {
                $ledgers->whereBetween('account_no', [(int)$from, (int)$to]);
            }
            
            $ledgers =  $ledgers->get();
            return Datatables::of($ledgers)
                ->removeColumn('id')
                ->rawColumns([4])
                ->make(false);
        }
        return view('reports.directory.general');
    }

    public function debetorLedger(Request $request)
    {
        if (request()->ajax()) {
            $to = $request->to;
            $from = $request->from;
            $ledgers = ContactLedger::orderBy('id', 'DESC')->where('ledger_type', 1)
            ->select([
                'account_no',
                'account_name',
                'contact',
                'phone',
                'id',
            ]);
            $ledgers =  $ledgers->get();
            return Datatables::of($ledgers)
                ->removeColumn('id')
                ->rawColumns([4])
                ->make(false);
        }
        return view('reports.directory.debetor');
    }

    public function creditorLedger(Request $request)
    {
        if (request()->ajax()) {
            $to = $request->to;
            $from = $request->from;
            $ledgers = ContactLedger::orderBy('id', 'DESC')->where('ledger_type', 2)
            ->select([
                'account_no',
                'account_name',
                'address',
                'phone',
                'message',
                'id',
            ]);
            $ledgers =  $ledgers->get();
            return Datatables::of($ledgers)
                ->removeColumn('id')
                ->rawColumns([5])
                ->make(false);
        }
        return view('reports.directory.creditor');
    }

    public function inventoryLedger(Request $request)
    {
        if (request()->ajax()) {
            $to = $request->to;
            $from = $request->from;
            $ledgers = Product::orderBy('products.id', 'DESC')
            ->leftjoin('units', 'products.unit_id', 'units.id')
            ->leftjoin('groups', 'products.group_id', 'groups.id')
            ->select([
                'products.code',
                'products.name',
                'units.code as unit',
                'groups.code as group',
                'products.id',
            ]);
            $ledgers =  $ledgers->get();
            return Datatables::of($ledgers)
                ->removeColumn('id')
                ->rawColumns([4])
                ->make(false);
        }
        return view('reports.directory.inventory');
    }

    public function bankLedger(Request $request)
    {
        if (request()->ajax()) {
            $to = $request->to;
            $from = $request->from;
            $banks = Bank::orderBy('id', 'DESC')
            ->select([
                'code',
                'name',
                'id',
            ]);
            $banks =  $banks->get();
            return Datatables::of($banks)
                ->removeColumn('id')
                ->rawColumns([2])
                ->make(false);
        }
        return view('reports.directory.bank');
    }

    public function branchLedger(Request $request)
    {
        if (request()->ajax()) {
            $to = $request->to;
            $from = $request->from;
            $banks = Branch::orderBy('id', 'DESC')
            ->join('banks', 'branches.bank_id', 'banks.id')
            ->select([
                'banks.code as bank_code',
                'branches.code as branch_code',
                'branches.name as branch_name',
                'branches.abbre',
                'branches.id',
            ]);
            $banks =  $banks->get();
            return Datatables::of($banks)
                ->removeColumn('id')
                ->rawColumns([4])
                ->make(false);
        }
        return view('reports.directory.branch');
    }
}
