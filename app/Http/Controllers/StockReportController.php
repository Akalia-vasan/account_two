<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ProductStock;
use DB;
use Yajra\DataTables\Facades\DataTables;
class StockReportController extends Controller
{
    public function report(Request $request)
    {
        if (!auth()->user()->can('stock-report.view')) {
            abort(403, 'Unauthorized action.');
        }
        $query = ProductStock::join('products', 'products.id', '=', 'product_stocks.product_id')
        ->join('stores', 'stores.id', '=', 'product_stocks.store_id');
            
            $products = $query->select(

                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases 
                LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                WHERE purchases.main_status='received' AND purchases.status IN ('open_stock') AND purchases.is_direct = 0 AND TPL.product_id = products.id
                ) as open_stock"),
                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases 
                    LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                    WHERE purchases.main_status='received' AND purchases.status IN ('docs') AND TPL.product_id = products.id
                    ) as import_stock"),

                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases
                    LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                    WHERE purchases.main_status='received' AND purchases.status IN ('local')  AND TPL.product_id = products.id) as total_purchase_stock"),
                DB::raw("(SELECT SUM(DL.issue_quantity) FROM transactions
                    LEFT JOIN transaction_sell_lines AS TPL ON transactions.id=TPL.transaction_id
                    JOIN delivery_note_lines AS DL ON DL.sale_line=TPL.id 
                    WHERE transactions.status='final' AND transactions.is_direct_sale=0 AND TPL.product_id = products.id) as sold_stock"),    

                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases
                    LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                    WHERE purchases.main_status='received' AND purchases.status IN ('local', 'docs')  AND TPL.product_id = products.id
                    ) as total_balance_stock"),                                
                'products.id as id',
                'code',
                'products.name as product',
                DB::raw('SUM(product_stocks.qty_available) as qty_available'),
                'stores.name as store'
            )->groupBy('product_stocks.product_id')->get();
            $products = $products->transform(function($item) {
                return [
                    'sku' => $item->code,
                    'name' => $item->product,
                    'store' => $item->store,
                    'open_stock' => $item->open_stock ?? 0,
                    'import_stock' => $item->import_stock ?? 0,
                    'purchase_stock' => $item->total_purchase_stock ?? 0,
                    'balance_stock' => $item->total_balance_stock ?? 0,
                    'total_sold' => $item->sold_stock ?? 0,
                    'grant_total' => $item->qty_available ?? 0,
                ];
            });
            if (request()->ajax()) {
                return Datatables::of($products)
                ->addColumn(
                    'action', '<button type="button" 
                    class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-eye-slash" aria-hidden="true"></i></button> &nbsp;'
                )
                ->rawColumns(['action'])
                ->make(true);
            }
            return view('reports.stock_report');
    }
}
