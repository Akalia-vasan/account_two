<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Tax extends Model
{
    use HasFactory;
    use SoftDeletes;
    public static function forBusinessDropdown(
        $prepend_none = true,
        $include_attributes = false
    ) {
    
        $all_taxes = Tax::orderBy('id');
        $tax_rates = $all_taxes->pluck('name', 'id');

        
        //Add tax attributes
        $tax_attributes = null;
        if ($include_attributes) {
            $tax_attributes = collect($all_taxes->get())->mapWithKeys(function ($item) {
                                    return [$item->id => ['data-rate' => $item->tax_amount]];
            })->all();
        }

        $output = ['tax_rates' => $tax_rates, 'attributes' => $tax_attributes];
        return $output;
    }

}
