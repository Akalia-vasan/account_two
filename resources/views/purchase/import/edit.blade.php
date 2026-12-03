@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        {!! Form::open(['url' => action('ImportPurchaseController@update', $import->id), 'class' => '', 'method' => 'put', 'id' => 'product_add_form' , 'files' => true]) !!}
            <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                <table>
                    <tbody>
                        <tr>
                            <td colspan="4">Import L/C</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                    
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Doc Number:</p>
                            <input type="text" class="form-control" id="doc_no" name="doc_no" required value="{{$import->doc_no}}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <p>L/C Number:</p>

                            <div class="col-md-4" style="padding:0">
                                {!! Form::select('lc_no_type', ['L/C' => 'L/C', 'D/A' => 'D/A','D/P' => 'D/P','T/T' => 'T/T'], $import->lc_no_type, ['class' => 'form-control', 'placeholder' => __( 'Currency' ) ]); !!}
        
                            </div>
                            <div class="col-md-8"  style="padding:0">
                            <input type="text" class="form-control" id="lc_no" name="lc_no" required value="{{$import->lc_no}}">
                            
                            </div>
                            
                        </div>
                    </div>
                    <!-- <div class="col-md-3">
                        <div class="form-group">
                            <p>L/C Number:</p>
                            <input type="text" class="form-control" id="lc_no" name="lc_no" required value="{{$import->lc_no}}">
                        </div>
                    </div> -->
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>L/C Date:</p>
                            <input type="date" class="form-control" id="lc_date" name="lc_date" required value="{{date('Y-m-d', strtotime($import->lc_date))}}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Exp Date:</p>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date" required value="{{date('Y-m-d', strtotime($import->expiry_date))}}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Supplier:</p>
                            <input type="text" class="form-control" id="supplier" name="supplier" value="{{$import->supplier}}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Country:</p>
                            <input type="text" class="form-control" id="country" name="country" value="{{$import->country}}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>L/C Value:</p>
                            <input type="number" class="form-control" id="lc_value" name="lc_value"  required  value="{{$import->lc_value}}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <p>Currency:</p>
                            <select class="form-control" name="currency_id"  required>
                            <option value="">Select</option>
                                @foreach($currencies as $currency)
                                <option value="{{$currency->id}}" {{$currency->id == $import->currency_id ? 'selected' : ''}}>{{$currency->country .'-'. $currency->code}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;border-top: 1px solid black !important;">
                    <br><br>
                    <div class="col-sm-8 col-sm-offset-2">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-search"></i>
                                </span>
                                {!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('Search Stock'), 'autofocus']); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
                                <thead>
                                    <tr>
                                        <th>Des.</th>
                                        <!-- <th>UOM</th>
                                        <th>Width</th> -->
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th>STR</th>
                                        <!-- <th>Rate</th>
                                        <th>Ex. Rate</th> -->
                                        <!-- <th>Size/Gage</th>
                                        <th>Tax</th> -->
                                        <!-- <th>Amount</th> -->
                                        <th><i class="fa fa-trash" aria-hidden="true"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                {!! Form::hidden('exit_serial', null, ['id' => 'exit_serial']); !!}
                                {!! Form::hidden('exit_product_id', null, ['id' => 'exit_product_id']); !!}
                                @include('purchase.import.partial.edit_purchase_entry_row')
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
                <br>
                <div class="row">
                    <div class="col-md-12" style="float:right">
                        <button type="submit" class="btn btn-lg btn-primary pull-right">UPDATE</button>
                    </div>
                </div>
            </div>
        {!! Form::close() !!}  
    </div>
</section>
@endsection
@section('javascript')
<script src="{{asset('js/import.js')}}"></script>
@endsection