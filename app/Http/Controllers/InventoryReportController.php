<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductStock;
use App\Models\Store;
use App\Models\Product;
use App\Models\Group;
use DB;
use Yajra\DataTables\Facades\DataTables;
class InventoryReportController extends Controller
{

    public function index(Request $request)
    {
       
        $query = ProductStock::join('products', 'products.id', '=', 'product_stocks.product_id')
        ->join('stores', 'stores.id', '=', 'product_stocks.store_id')
        ->join('units', 'units.id', '=', 'products.unit_id')
        ->join('groups', 'groups.id', '=', 'products.group_id');
         $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                $query->whereIn('product_stocks.store_id', $permitted_locations);
            }
        
            if (!empty($request->get('location'))) {
                $query->where('product_stocks.store_id', $request->input('location'));
            }
            
            $products = $query->select(

                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases 
                LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                WHERE purchases.main_status='received' AND purchases.status IN ('open_stock') AND purchases.is_direct = 0 AND TPL.store_id = product_stocks.store_id AND TPL.product_id = products.id
                ) as open_stock"),
                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases 
                    LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                    WHERE purchases.main_status='received' AND purchases.status IN ('docs') AND TPL.store_id = product_stocks.store_id AND TPL.product_id = products.id
                    ) as import_stock"),

                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases
                    LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                    WHERE purchases.main_status='received' AND purchases.status IN ('local')  AND TPL.store_id = product_stocks.store_id AND TPL.product_id = products.id) as total_purchase_stock"),
                 DB::raw("(SELECT SUM(TSL.quantity) FROM transactions
                    JOIN transaction_sell_lines AS TSL ON transactions.id=TSL.transaction_id
                    WHERE transactions.status='final' AND transactions.type='sell' AND transactions.is_direct_sale=0 AND TSL.store_id = product_stocks.store_id AND TSL.product_id = product_stocks.product_id) as issue_stock"),     

                DB::raw("(SELECT SUM(DL.issue_quantity) FROM transactions
                    LEFT JOIN delivery_note_lines AS DL ON transactions.id=DL.transaction_id
                    LEFT JOIN transaction_sell_lines AS TPL ON DL.id=TPL.id
                    WHERE transactions.status='final'  AND transactions.type='deliver_note' AND transactions.is_direct_sale=0 AND TPL.store_id = product_stocks.store_id AND TPL.product_id = product_stocks.product_id) as deliver_stock"),
                DB::raw("(SELECT SUM(DL.balance_quantity) FROM transactions
                    LEFT JOIN delivery_note_lines AS DL ON transactions.id=DL.transaction_id
                    LEFT JOIN transaction_sell_lines AS TPL ON DL.id=TPL.id
                    WHERE transactions.status='final' AND transactions.is_direct_sale=0 AND TPL.store_id = product_stocks.store_id AND DL.product_id = product_stocks.product_id) as pending_delivery_stock"),    

                DB::raw("(SELECT SUM(TPL.quantity) FROM purchases
                    LEFT JOIN purchase_lines AS TPL ON purchases.id=TPL.transaction_id
                    WHERE purchases.main_status='received' AND purchases.status IN ('local', 'docs', 'open_stock')  AND TPL.store_id = product_stocks.store_id AND TPL.product_id = product_stocks.product_id
                    ) as total_balance_stock"),
                     
                DB::raw("(SELECT SUM(TPL.quantity) FROM transactions
                    LEFT JOIN transaction_sell_lines AS TPL ON transactions.id=TPL.transaction_id
                    WHERE transactions.status='final'  AND transactions.type = 'sell_transfer' AND transactions.is_direct_sale=0 AND TPL.store_id = product_stocks.store_id AND TPL.product_id = product_stocks.product_id) as stock_out"),
                DB::raw("(SELECT SUM(TPL.quantity) FROM transactions
                    LEFT JOIN transfer_purchase_lines AS TPL ON transactions.id=TPL.transaction_id
                    WHERE transactions.status='received'  AND transactions.type = 'purchase_transfer' AND transactions.is_direct_sale=0 AND TPL.store_id = product_stocks.store_id AND TPL.product_id = product_stocks.product_id) as stock_in"),      
                'products.id as id',
                'products.code',
                'products.image',
                'products.name as product',
                'stores.name as store',
                'units.code as unit',
                'groups.description as group_name',
                DB::raw('SUM(product_stocks.qty_available) as qty_available'),
                'stores.name as store'
            )->groupBy('product_stocks.store_id','product_stocks.product_id')->get()->groupBy(['store', 'group_name']);
         

        // $business_locations = Store::forDropdown(false, true);
        return view('reports.inventory.movement_report', compact('products'));
    }

    public function filter()
    {
        return view('reports.inventory.filter');
    }

    public function printMovementReport(Request $request)
    {
        $output = ['is_enabled' => false,
                    'print_type' => 'browser',
                    'html_content' => null,
                    'printer_config' => [],
                    'data' => []
                ];
        $request->merge(['location' => $request->input('location')]);        
        $products = $this->index($request)->getData()['products'];
        $output['is_enabled'] = true;
        $layout = 'receipt';
        $output['html_content'] = view('reports.inventory.movement_report_print', compact('products'))->render();    
        return $output;
        
    }

    public function pricing(Request $request)
    {
        $group_id = $request->input('group');

        $query = Product::join('groups', 'products.group_id', '=', 'groups.id');

        if (!empty($group_id)) {
                $query->where('products.group_id', $group_id);
        }
       
        
        $pricing_details = $query->select(
            'products.name as product',
            'products.code as code',
            'products.retail_price',
           'products.wholesale_price',
           'products.purchase_rate',
           'products.min_rate',
           'groups.description as group_name'
        )->groupBy('products.id')->get();

        if (request()->ajax()) {
                return Datatables::of($pricing_details)
                ->addColumn(
                    'action', '<button type="button" 
                    class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-eye-slash" aria-hidden="true"></i></button> &nbsp;'
                )
                ->rawColumns(['action'])
                ->make(true);
            }

        $groups = Group::whereNull('parent_id')->get(['description', 'id']);
      

        return view('reports.inventory.pricing_details', compact('groups'));
    }
}
