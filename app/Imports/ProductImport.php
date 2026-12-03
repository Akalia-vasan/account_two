<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\Group;
use App\Models\Product;
use App\Models\Unit;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
class ProductImport implements ToModel, WithHeadingRow
{
 
 /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $group = Group::where('code', $row['group'])->first();
        $sub_group = Group::where('code', $row['sub_group'])->first();
        $unit = Unit::where('code', $row['unit'])->first();
        $code = $this->getCode($row['group'], $row['sub_group']);

        $product = new Product();
        $product->type = $row['typelocalimport'];
        $product->name = $row['description'];
        $product->code = $code;
        // $product->size = $row[6];
        // $product->weight = $row[7];
        $product->retail_price = $row['retail_price'];
        $product->wholesale_price = $row['whole_price'];
        $product->purchase_rate = $row['purchase_rate'];
        $product->min_rate = $row['min_rate'];
        $product->group_id = $group ? $group->id : null;
        $product->sub_group_id = $sub_group ? $sub_group->id : null;
        $product->unit_id = $unit ? $unit->id : null;
        $product->save();


        return $product;
        
    }

    public function getCode($masterGroupCode, $subGroupCode)
    {
        $count = Product::orderBy('id')->count();
        $serial = sprintf('%04d', $count + 1);

        $code = $masterGroupCode . $subGroupCode . $serial;

        return $code;
    }
}
