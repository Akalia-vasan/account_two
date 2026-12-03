<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;
class ProductController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('product.view') && !auth()->user()->can('product.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $products = Product::leftjoin('groups', 'products.group_id','=', 'groups.id')
            ->leftjoin('groups as sub_groups', 'products.sub_group_id','=', 'sub_groups.id')
            ->select(['groups.description as group_description', 'sub_groups.description as sub_group_description','products.code', 'products.name', 
                    'products.retail_price', 'products.wholesale_price', 'products.purchase_rate', 'products.min_rate',
                    'products.id'
        
                    ]);

            return Datatables::of($products)
                ->addColumn(
                    'action',
                    '@can("product.update")
                    <a href="{{action(\'ProductController@edit\', [$id])}}" class="edit_group_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;color:blue;"></i></a>
                    @endcan
                    @can("product.delete")
                    <a href="{{action(\'ProductController@destroy\', [$id])}}" class="delete-product"><i class="fa fa-trash" style="font-size:4rem;color:red;"></i></a>
                    @endcan
                   '
                )
                ->removeColumn('id')
                ->rawColumns([8])
                ->make(false);
        }
        return view('product.index');
    }

    public function create()
    {
        if (!auth()->user()->can('product.create')) {
            abort(403, 'Unauthorized action.');
        }
        $groups = Group::whereNull('parent_id')->get();
        $units = Unit::all();
        $count = Product::orderBy('id')->count();
        $serial = sprintf('%04d', $count + 1);
        return view('product.create', compact('groups', 'units', 'serial'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('product.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $product =  new Product();
            $product->code = $request->code;
            $product->type = $request->type;
            $product->group_id = $request->group_id;
            $product->sub_group_id = $request->sub_group_id;
            $product->nested_group_id = $request->nested_group_id;
            $product->is_variant = $request->is_variant ?? 0;
            $product->name = $request->name;
            $product->unit_id = $request->unit_id;
            $product->is_pack = $request->is_pack;
            $product->fraction = $request->fraction;
            $product->is_weight = $request->is_weight;
            $product->retail_price = $request->retail_price;
            $product->min_rate = $request->min_rate;
            $product->wholesale_price = $request->wholesale_price;
            $product->reorder_level = $request->reorder_level;
            $product->reorder_quantity = $request->reorder_quantity;
            $product->purchase_rate = $request->purchase_rate;
            $product->avr_cost = $request->avr_cost;
            $product->is_vat = $request->is_vat ?? 'N';
            $product->vat_percentage = $request->vat_percentage;
            $product->is_nbt = $request->is_nbt;
            $product->is_size = $request->is_size;
            $product->per_quantity_value = $request->per_quantity_value;
            $product->quantity_unit_id = $request->quantity_unit_id;
            $product->save();

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                // if ($request->image->getSize() <= config('constants.image_size_limit')) {
                    if($product->image != null) {
                        Storage::delete('public/product_img/' . $product->image);
                    }
                    $new_file_name = time() . '_' . $request->image->getClientOriginalName();
                    $image_path = '/public/product_img';
                    $path = $request->image->storeAs($image_path, $new_file_name);
                    if ($path) {
                        $product->image = $new_file_name;
                        $product->save();
                    }
                // }
            }

            $output = ['success' => true,
                            'data' => $product,
                            'msg' => __("Added Success")];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return redirect('/products')->with('status', $output);
    }

    public function edit($id)
    {
        if (!auth()->user()->can('product.update')) {
            abort(403, 'Unauthorized action.');
        }
        $product = Product::find($id);
        $groups = Group::whereNull('parent_id')->get();
        $sub_groups = Group::where('parent_id', $product->group_id)->get();
        $net_groups = Group::where('parent_id', $product->sub_group_id)->get();
        $units = Unit::all();

        $serial = sprintf('%04d', $product->id);
        $group = Group::find($product->group_id);
        $sub_group = Group::find($product->sub_group_id);
        $net_group = Group::find($product->nested_group_id);

        $group_code = isset($group) ? $group->code : null;
        $sub_code = isset($sub_group) ? $sub_group->code : null;
        $net_code = isset($net_group) ? $net_group->code : null;
        
        $image_url = isset($product->image) ? asset('storage/product_img/'.$product->image) : asset('img/default.png');
        return view('product.edit', compact('groups', 'units', 'product', 'image_url', 'sub_groups', 'net_groups', 'serial',
        'group_code', 'sub_code', 'net_code'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('product.update')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'updated';
        try {
            $product = Product::find($id);
            $product->code = $request->code;
            $product->type = $request->type;
            $product->group_id = $request->group_id;
            $product->sub_group_id = $request->sub_group_id;
            $product->nested_group_id = $request->nested_group_id;
            $product->is_variant = $request->is_variant ?? 0;
            $product->name = $request->name;
            $product->unit_id = $request->unit_id;
            $product->is_pack = $request->is_pack ?? null;
            $product->fraction = $request->fraction;
            $product->is_weight = $request->is_weight;
            $product->retail_price = $request->retail_price;
            $product->min_rate = $request->min_rate;
            $product->wholesale_price = $request->wholesale_price;
            $product->reorder_level = $request->reorder_level;
            $product->reorder_quantity = $request->reorder_quantity;
            $product->purchase_rate = $request->purchase_rate;
            $product->avr_cost = $request->avr_cost;
            $product->is_vat = $request->is_vat ?? 'N';
            $product->vat_percentage = $request->vat_percentage;
            $product->is_nbt = $request->is_nbt;
            $product->is_size = $request->is_size;
            $product->per_quantity_value = $request->per_quantity_value;
            $product->quantity_unit_id = $request->quantity_unit_id;
            $product->save();

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                // if ($request->image->getSize() <= config('constants.image_size_limit')) {
                    if($product->image != null) {
                        Storage::delete('public/product_img/' . $product->image);
                    }
                    $new_file_name = time() . '_' . $request->image->getClientOriginalName();
                    $image_path = '/public/product_img';
                    $path = $request->image->storeAs($image_path, $new_file_name);
                    if ($path) {
                        $product->image = $new_file_name;
                        $product->save();
                    }
                // }
            }


            $output = ['success' => true,
                            'data' => $product,
                            'msg' => __("Added Success")];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return redirect('/products')->with('status', $output);
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('product.delete')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {

                $product = Product::findOrFail($id);
                $product->delete();
                $output = ['success' => true,
                        'msg' => 'Deleted successfully'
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

    public function show($id)
    {
    }

    public function delete($id)
    {
        if (!auth()->user()->can('product-image.delete')) {
            abort(403, 'Unauthorized action.');
        }
        $product = Product::find($id);
        if($product->image != null) {
            Storage::delete('public/product_img/' . $product->image);
        }

        $product->image = null;
        $product->save();
        $output = ['success' => true,
                            'data' => $product,
                            'msg' => __("Added Success")
                        ];
        return $output;
    }


}
