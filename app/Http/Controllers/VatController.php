<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactLedger;
use App\Models\Tax;
class VatController extends Controller
{
    public function getType(Request $request)
    {
        $account_id = $request->account_id;

        if(isset($account_id))
        {
            $ledger =  ContactLedger::find($account_id);

            $type = 'N';
            if(isset($ledger) && isset($ledger->vat_no) && !isset($ledger->svat_no))
            {
                $type = 'V';
            }
            // if(isset($ledger) && isset($ledger->vat_no) && isset($ledger->svat_no))
            // {
            //     $type = 'S';
            // }
            return $type;
        }
        return false;
    }

    public function getTax(Request $request)
    {
        $type = $request->type;
        
        if($type == 'V')
        {
            $tax = Tax::where('name', 'Vat')->first();
        }
        if($type == 'N')
        {
            $tax = Tax::where('name', 'Vat')->first();
        }
        // if($type == 'S')
        // {
        //     $tax = Tax::where('name', 'SVat')->first();
        // }

        return isset($tax) ? $tax : null;
    }
}
