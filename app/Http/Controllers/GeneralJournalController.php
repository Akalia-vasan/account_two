<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GeneralJournal;
use App\Models\GeneralJournalLine;
use App\Models\ContactLedger;
use Yajra\DataTables\Facades\DataTables;
use DB;
use App\Models\User;
use App\Models\Currency;
class GeneralJournalController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('general-journal.view') && !auth()->user()->can('general-journal.create')) {
            abort(403, 'Unauthorized action.');
        }
        $ledgers = GeneralJournal::all();
        

        if (request()->ajax()) {
            return Datatables::of($ledgers)
            ->addColumn(
                'action',
                '@can("general-journal.update")
                <a class="edit-btn" href="{{route(\'general-journal.edit\', [$id])}}" ><i class="fa fa-edit"  style="color:blue;font-size:4rem;"></i></a>
                    &nbsp;
                @endcan
                @can("general-journal.delete")
                    <a data-href="{{action(\'GeneralJournalController@destroy\')}}" data-id="{{$id}}" class="delete_button"><i class="fa fa-trash" style="color:red;font-size:4rem;"></i></a>
                @endcan'
            )
            ->rawColumns(['action'])
            ->make(true);
        }
        return view('general-journal.index');
    }

    public function create()
    {
        if (!auth()->user()->can('general-journal.create')) {
            abort(403, 'Unauthorized action.');
        }
        $users = User::all();
        return view('general-journal.create', compact('users'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('general-journal.create')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $input_data = $request->only([ 'ref_no', 'date', 'location_id', 'authorized_by', 
            'debit_total', 'credit_total']);

            $exchange_rate = 1;

            $request->validate([
                'debit_total' => 'required',
                'credit_total' => 'required'
            ]);
            $currency_details = $this->currencyDetails();

            //unformat input values
            $input_data['debit_total'] = $this->num_uf($input_data['debit_total'], $currency_details)*$exchange_rate;
            $input_data['credit_total'] = $this->num_uf($input_data['credit_total'], $currency_details)*$exchange_rate;
            DB::beginTransaction();
            $journal = GeneralJournal::create($input_data);
            $ref_no = $input_data['ref_no'];
            if (empty($input_data['ref_no'])) {
                $ref_no = $this->generateRefNo($journal->id);
            }
            $journal->ref_no = $ref_no;
            $journal->save();

            $ledger_lines = [];
            $ledgers = $request->input('data');
            foreach ($ledgers as $ledger) {
                $new_ledger_line = [
                'general_ledger_id' => $ledger['ledger_id'],
                'narration'=> $ledger['narration'],
                'credit' => $this->num_uf($ledger['credit'], $currency_details)*$exchange_rate,
                'debit' => $this->num_uf($ledger['debit'], $currency_details),
                
                
                ];
                $ledger_lines[] = $new_ledger_line;

            }
         
            
            if (!empty($ledger_lines)) {
                $journal->lines_of_ledger()->createMany($ledger_lines);
            }
            DB::commit();
            $output = ['success' => 1,
                            'msg' => __('Added Successfully')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }
        return redirect('/general-journals');
    }

    public function generateRefNo($ref_count)
    {
        $prefix = 'GJ';

        $ref_digits =  str_pad($ref_count, 6, 0, STR_PAD_LEFT);

        $ref_number = $prefix . $ref_digits;

        return $ref_number;
    }

    private function num_uf($input_number, $currency_details = [])
    {
        $thousand_separator  = '';
        $decimal_separator  = '';

        if (!empty($currency_details)) {
            $thousand_separator = $currency_details->thousand_separator;
            $decimal_separator = $currency_details->decimal_separator;
        } else {
            $thousand_separator = ',';
            $decimal_separator = '.';
        }

        $num = str_replace($thousand_separator, '', $input_number);
        $num = str_replace($decimal_separator, '.', $num);

        return (float)$num;
    }


    public function getLedgers()
    {
        if (request()->ajax()) {
            $term = request()->term;

        
            if (empty($term)) {
                return json_encode([]);
            }
            $q = ContactLedger::
            where(function ($query) use ($term) {
                    $query->where('account_name', 'like', '%' . $term .'%');
                    $query->orWhere('account_no', 'like', '%' . $term .'%');
                })
                
                ->select(
                    'id',
                    'account_name',
                    'account_no',
                );

          
            $ledgers = $q->get();
            $ledger_array = [];
            foreach ($ledgers as $ledger) {
                $ledger_array[$ledger->id]['name'] = $ledger->account_name;
                $ledger_array[$ledger->id]['code'] = $ledger->account_no;
            }

            $result = [];
            $i = 1;
            $no_of_records = $ledgers->count();
            if (!empty($ledger_array)) {
                foreach ($ledger_array as $key => $value) {
                    $result[] = [ 'id' => $i,
                                    'text' => $value['name'] . ' - ' . $value['code'],
                                    'id' => $key
                                ];
                    $name = $value['name'];
                    $i++;
                }
            }
            return json_encode($result);
        }
    }

    public function getJournalEntryRow(Request $request)
    {
        if (request()->ajax()) {
            $ledger_id = $request->input('ledger_id');

            
            if (!empty($ledger_id)) {
                $row_count = $request->input('row_count');
                $ledger = ContactLedger::where('id', $ledger_id)
                                    ->first();
                $currency_details = $this->currencyDetails();
                
               
                return view('general-journal.partial.row_data')
                    ->with(compact(
                        'ledger','row_count',
                        'currency_details'
                    ));
                
            }
        }
    }

    public function currencyDetails()
    {
        $output = [
            'purchase_in_diff_currency' => false,
            'p_exchange_rate' => 1,
        ];

        
        $currency = Currency::find(111);
        $output['thousand_separator'] = $currency->thousand_separator;
        $output['decimal_separator'] = $currency->decimal_separator;
        $output['symbol'] = $currency->symbol;
        $output['code'] = $currency->code;
        $output['name'] = $currency->currency;

        return (object)$output;
    }

    public function edit($id)
    {
        if (!auth()->user()->can('general-journal.update')) {
            abort(403, 'Unauthorized action.');
        }
        $users = User::all();
        $journal = GeneralJournal::where('id', $id)->with('lines_of_ledger')->first();
        $currency_details = $this->currencyDetails();
        return view('general-journal.edit', compact('users', 'journal','currency_details'));
    }

    public function update(Request $request, $id)
    {
        
        if (!auth()->user()->can('general-journal.update')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $journal = GeneralJournal::findOrFail($id);
            $input_data = $request->only([ 'ref_no', 'date', 'location_id', 'authorized_by', 
            'debit_total', 'credit_total']);
            $exchange_rate = 1;

            $request->validate([
                'debit_total' => 'required',
                'credit_total' => 'required'
            ]);
            $currency_details = $this->currencyDetails();

            //unformat input values
            $input_data['debit_total'] = $this->num_uf($input_data['debit_total'], $currency_details)*$exchange_rate;
            $input_data['credit_total'] = $this->num_uf($input_data['credit_total'], $currency_details)*$exchange_rate;
            DB::beginTransaction();
            $journal->update($input_data);
            

            $updated_ledger_lines = [];
            
            $updated_ledger_line_ids = [0];
           
            $ledgers = $request->input('data');
            foreach ($ledgers as $ledger) {
                
                
                if (isset($ledger['line_id'])) {
                    $ledger_line = GeneralJournalLine::findOrFail($ledger['line_id']);
                    $updated_ledger_line_ids[] = $ledger_line->id;
                    
                    
                } else {
                    $ledger_line = new GeneralJournalLine();
                    $ledger_line->general_ledger_id = $ledger['ledger_id'];
                }

                $ledger_line->narration = $ledger['narration'];
                $ledger_line->credit = $this->num_uf($ledger['credit'], $currency_details)*$exchange_rate;
                $ledger_line->debit = $this->num_uf($ledger['debit'], $currency_details);
                
                $updated_ledger_lines[] = $ledger_line;
                
            }
            //unset deleted purchase lines
            $delete_ledger_line_ids = [];
            if (!empty($updated_ledger_line_ids)) {
                $delete_ledger_lines = GeneralJournalLine::where('general_journal_id', $journal->id)
                            ->whereNotIn('id', $updated_ledger_line_ids)
                            ->get();

                if ($delete_ledger_lines->count()) {
                    //Delete deleted purchase lines
                    GeneralJournalLine::where('general_journal_id', $journal->id)
                                ->whereIn('id', $delete_ledger_line_ids)
                                ->delete();
                }
            }
           
            //update purchase lines
            if (!empty($updated_ledger_lines)) {
                 $journal->lines_of_ledger()->saveMany($updated_ledger_lines);
            }
            
            DB::commit();
            $output = ['success' => 1,
                            'msg' => __('Updated Success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' =>  $e->getMessage()
                        ];
        }

        return redirect('/general-journals')->with('status', $output);
    }

    public function destroy(Request $request)
    {
        if (!auth()->user()->can('general-journal.delete')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            if (request()->ajax()) {
                $id = $request->id;
                $journal = GeneralJournal::where('id', $id)
                                            ->with(['lines_of_ledger'])
                                            ->first();
                DB::beginTransaction();

                
                GeneralJournalLine::where('general_journal_id', $journal->id)
                            ->delete();

                
                $journal->delete();

                DB::commit();

                $output = ['success' => true,
                            'msg' => __('Delete Success')
                        ];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => $e->getMessage()
                        ];
        }

        return $output;
    }
}
