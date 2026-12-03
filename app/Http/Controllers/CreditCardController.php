<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditCard;
use DB;
use Yajra\DataTables\Facades\DataTables;
class CreditCardController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('card.view') && !auth()->user()->can('card.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $cards = CreditCard::select(['code', 'name', 'commission','account', 'rec', 'id']);

            return Datatables::of($cards)
                ->addColumn(
                    'action',
                    '
                    <button data-href="{{action(\'CreditCardController@edit\', [$id])}}" class="btn-primary edit_card_button"><i class="glyphicon glyphicon-edit" style="font-size:4rem;"></i></button>   
                   '
                )
                ->removeColumn('id')
                ->rawColumns([5])
                ->make(false);
        }
        return view('card.index');
    }

    public function create()
    {
        if (!auth()->user()->can('card.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('card.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('card.create')) {
            abort(403, 'Unauthorized action.');
        }
        $msg = 'Created';
        try {
            $card =  new CreditCard();
            $card->code = $request->code;
            $card->name = $request->name;
            $card->commission = $request->commission;
            $card->account = $request->account;
            $card->rec = $request->rec;
            $card->save();

            $output = ['success' => true,
                            'data' => $card,
                            'msg' => __("Added Success")];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return $output;
    }

    public function edit($id)
    {
        if (!auth()->user()->can('card.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $card = CreditCard::find($id);

            return view('card.edit')
                ->with(compact('card'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('card.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $card = CreditCard::find($id);
                $card->code = $request->code;
                $card->name = $request->name;
                $card->commission = $request->commission;
                $card->account = $request->account;
                $card->rec = $request->rec;
                $card->save();

                $output = ['success' => true,
                            'msg' => __("Updated Success")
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
}
