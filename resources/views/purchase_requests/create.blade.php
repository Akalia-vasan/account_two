@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;">
    {!! Form::open(['url' => action('PurchaseRequestController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_purchase_form' , 'files' => true]) !!}
    <input type="hidden" name="main_status" id="purchase-status">
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-8">
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Ref No:</p>
                            <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="{{$ref_no ?? '' }}" style="height:40px;font-size:18px;" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Date:</p>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Staff :</p>
                            {!! Form::select('staff_id', $staffs, null, ['class' => 'form-control', 'placeholder' => 'Select Staff', 'id' => 'staff_id', 'style' => 'height:40px;font-size:18px;']); !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Store :</p>
                            {!! Form::select('store_id', $stores, null, ['class' => 'form-control', 'placeholder' => 'Select Store',  'id' => 'store_id', 'style' => 'height:40px;font-size:18px;']); !!}
                        </div>
                    </div>
                    
                    
                    <input type="hidden" id="vat_type_input" value="">
                    <div class="col-sm-8 col-sm-offset-2">
                        </br>
                        <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <i class="fa fa-search"></i>
                                    </span>
                                    {!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('Search Stock'), 'autofocus', 'style' => 'height:40px;font-size:18px;']); !!}
                                </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
                                <thead>
                                    <tr>
                                        <th>Des.</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th>Rate</th>
                                        <th>Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                {!! Form::hidden('exit_serial', null, ['id' => 'exit_serial']); !!}
                                {!! Form::hidden('exit_product_id', null, ['id' => 'exit_product_id']); !!}
                                </tbody>
                            </table>
                        </div>
                        <hr/>
                        <div class="pull-right col-md-5">
                            <table class="pull-right col-md-12">
                                <tr>
                                    <th class="col-md-7 text-right">@lang( 'Total' ):</th>
                                    <td class="col-md-5 text-left">
                                    <span id="total_subtotal" class="display_currency"></span>
                                        <!-- This is total before purchase tax-->
                                        <input type="hidden" id="st_before_tax_input" value=0  name="total_before_tax">
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('tax_id', __('Tax') . ':') !!}
                            <select name="tax_id" id="tax_id" class="form-control select2" placeholder="'Please Select'">
                                <option value="" data-tax_amount="0" data-tax_type="fixed" selected>@lang('none')</option>
                                @foreach($taxes as $tax)
                                    <option value="{{ $tax->id }}" data-tax_amount="{{ $tax->tax_amount }}">{{ $tax->name }}</option>
                                @endforeach
                            </select>
                            {!! Form::hidden('tax_amount', 0, ['id' => 'tax_amount']); !!}
                        </div>
                    </div>
                    <div class="col-md-12 col-md-offset-2">
                        <b>@lang( 'Order Tax' ):</b>(+) 
                        <span class="display_currency" id="tax_calculated_amount">0</span>
                    </div>
                    <div class="col-md-12 col-md-offset-2">
                        <div><b>@lang('Total Payable'): </b>
                            <input type="hidden" name="final_total" id="grand_total_hidden">
                            <span id="grand_total" class="display_currency" data-currency_symbol='true'>0</span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('details', __('Details') . ':') !!}
                            {!! Form::textarea('details', null, ['class' => 'form-control', 'placeholder' => __('Details'), 'rows' => 3, 'style' => 'height:100px;font-size:18px;']); !!}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <button type="button"  data-status="draft" class="btn btn-lg btn-primary pull-right" id="submit_purchase_form">CONFIRM</button>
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
<script src="{{asset('js/request.js')}}"></script>
    <script>
        
    </script>
@endsection
        
