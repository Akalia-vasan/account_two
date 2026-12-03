@extends('layouts.app')

@section('content')
<style>
    table tbody tr td,
    table tfoot tr th,
    table thead tr th {
        padding: .75rem 1rem;
        padding-inline: 2px;
    }
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        {!! Form::open(['url' => action('GeneralJournalController@update', $journal->id), 'method' => 'put', 'id' => 'add_journal_form', 'files' => true ]) !!}
           <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                <table>
                    <tbody>
                        <tr>
                            <td colspan="4">GENERAL JOURNAL ENTRY</td>
                        </tr>
                    </tbody>
                </table>
                <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                    <div class="col-md-4">
                        <div class="">
                            <label for="gridCity">Refference No</label>
                            <input class="form-control" type="text" id="referenceNo" name="ref_no"  value="{{$journal->ref_no ?? ''}}"   style="height:50px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="">
                            <label for="gridCity">Date</label>
                            <input id="date" type="date" name="date"  class="form-control" value="{{$journal->date ?? date('Y-m-d')}}"   style="height:50px;font-size:18px;">
                        </div>   
                    </div>
                    <div class="col-md-4">
                        <div class="">
                            <label for="gridCity">Authorize By</label>
                            <select class="form-control" name="authorized_by" id="authorized_by"   style="height:50px;font-size:18px;">
                                <option selected value="All">Select</option>
                                @foreach($users as $user)
                                    <option value="{{$user->id}}" {{$user->id == $journal->authorized_by ? 'selected' : ''}}>{{$user->first_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                       <br>   <br>
                    <div class="col-md-6">
                    </div>
                    <div class="col-md-6">  
                        <div style="margin-left: 80%;margin-top:20px;">
                        <button  type="SUBMIT" class="btn btn-info btn-lg btn-flat  gap-2">UPDATE</button>
                        </div>
                    </div>
                </div>
                <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                <br>
                    <div class="col-sm-8 col-sm-offset-2">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-search"></i>
                                </span>
                                {!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('GENERAL LEDGER / NAME / CODE'), 'autofocus',   'style'=>"height:50px;font-size:18px;"]); !!}
                            </div>
                        </div>
                    </div>
                </div>
                <br>
    
                <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-th-green text-center table-striped" id="journal_entry_table">
                                <thead>
                                    <tr>
                                        <th width="8%">Code</th>
                                        <th width="20%">Name</th>
                                        <th width="20%">Narration</th>
                                        <!-- <th width="10%">Dis</th> -->
                                        <th width="10%">Debit</th>
                                        <th  width="5%">Credit</th>
                                        <th width="2%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @include('general-journal.partial.edit_row_data')
                                </tbody>
                                <tfoot>
                                    <tr style="line-height:2">
                                        <td colspan="3"></td>
                                        <td>
                                            <span class="debit_total_text  display_currency" data-currency_symbol="true">Rs.{{$journal->debit_total}}</span>
                                            <input type="hidden" id="debit_total_input" value="{{$journal->debit_total}}"  name="debit_total">
                                        </td>
                                        <td>
                                            <span class="credit_total_text display_currency" data-currency_symbol="true">Rs.{{$journal->credit_total}}</span>
                                            <input type="hidden" id="credit_total_input" value="{{$journal->credit_total}}"  name="credit_total">
                                        </td>
                                        <td></td>
                                    </tr>
                                <tfoot>
                            </table>
                        </div>
                    </div>
                    
                </div>
            </div>
        {!! Form::close() !!}
        <input type="hidden" id="row_count" value="0"> 
    </div>
</section>        

                       
@endsection
@section('javascript')


<script src="{{ asset('AdminLTE/plugins/jQuery/jquery-2.2.3.min.js') }}"></script>
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script src="{{ asset('js/jquery-validation-1.16.0/dist/jquery.validate.min.js') }}"></script>
<script src="{{ asset('js/jquery-validation-1.16.0/dist/additional-methods.min.js') }}"></script>
<script src="{{ asset('plugins/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/DataTables/datatables.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/daterangepicker/daterangepicker.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script src="{{asset('js/journal.js')}}"></script>

@endsection
