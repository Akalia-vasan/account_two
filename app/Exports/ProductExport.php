<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
class ProductExport implements  FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect(); // Returns all users
    }
    public function headings(): array
    {
        return ['Type(local/import)', 'group', 'sub_group', 'description', 'unit', 'retail_price', 'whole_price', 'purchase_rate', 'min_rate'];
    }
}
