<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Store extends Model
{
    use HasFactory;
    use SoftDeletes;

    public static function forToDropdown($show_all = false, $receipt_printer_type_attribute = false)
    {
        $query = Store::orderBy('id');

        

        $locations = $query->pluck('name', 'id');

        if ($show_all) {
            $locations->prepend(__('All Locations'), '');
        }

        return $locations;
    }

    public static function forDropdown($show_all = false, $receipt_printer_type_attribute = false)
    {
        $query = Store::orderBy('id');

        $permitted_locations = auth()->user()->permitted_locations();
        if ($permitted_locations != 'all') {
            $query->whereIn('id', $permitted_locations);
        }

        $locations = $query->pluck('name', 'id');

        if ($show_all) {
            $locations->prepend(__('All Locations'), '');
        }

        if ($receipt_printer_type_attribute) {
            $attributes = collect($query->get())->mapWithKeys(function ($item) {
                    return [$item->id => ['data-receipt_printer_type' => $item->receipt_printer_type]];
            })->all();

            return ['locations' => $locations, 'attributes' => $attributes];
        } else {
            return $locations;
        }
    }
}
