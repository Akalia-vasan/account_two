<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
class ReportController extends Controller
{
    public function purchaseReport(Request $request)
    {
        $purchases = Purchase::orderBy('purchases.id', 'DESC')
        ->with(['lines_of_purchase','account', 'lines_of_purchase.product', 'lines_of_purchase.store'])
        ->get();

        return view('reports.transaction.purchase_report', compact('purchases'));
    }
}
