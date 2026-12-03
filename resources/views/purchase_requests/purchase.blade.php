@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('PurchaseRequestController@storePurchase'), 'class' => '', 'method' => 'post', 'id' => 'add_purchase_form' , 'files' => true]) !!}
    <input type="hidden" name="main_status" id="purchase-status">
    <input type="hidden" name="request_id" value="{{$purchase->id}}">
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-8">
                    <div class="col-md-4">
                        <div class="form-group">
                            <p>Date:</p>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d', strtotime($purchase->transaction_date))}}" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <p>Invoice No:</p>
                            <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <p>PO No:</p>
                            <input type="text" class="form-control" id="purchase_no" name="purchase_no" value="{{$purchase->invoice_no}}" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <p>Supplier:</p>
                            <select class="form-control select2" name="account_id" id="account_id" required style="height:40px;font-size:18px;">
                                <option value="">Select</option>
                                @foreach($accounts as $acc)

                                <option value="{{$acc->id}}" {{$purchase->account_id == $acc->id ? 'selected' : ''}}>{{$acc->account_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                
                    <input type="hidden" id="vat_type_input" value="">
                    <div class="col-md-6" style="float:right">
                        <button type="button" data-status="draft" class="btn btn-lg btn-warning pull-right" style="margin:0 16px;" id="submit_purchase_form">Confirm</button>
                         
                    </div>
                    
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            @include('purchase_requests.edit_purchase_entry_row')
                        </div>
                        <hr/>
                        <div class="pull-right col-md-5">
                            <table class="pull-right col-md-12">
                                <tr>
                                    <th class="col-md-7 text-right">@lang( 'Total' ):</th>
                                    <td class="col-md-5 text-left">
                                    <span id="total_st_before_tax" class="display_currency"></span>
                                        <!-- This is total before purchase tax-->
                                        <input type="hidden" id="st_before_tax_input" value=0  name="total_before_tax">
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('discount_type', __('Dis. Type') . ':*' ) !!}
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-info"></i>
                                </span>
                                {!! Form::select('discount_type', ['fixed' => __('Fixed'), 'percentage' => __('Percentage')], $purchase->discount_type , ['class' => 'form-control','placeholder' => __('messages.please_select'), 'required', 'data-default' => 'percentage']); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('discount_amount', __('Dis. Amount') . ':*' ) !!}
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-info"></i>
                                </span>
                                {!! Form::text('discount_amount', ($purchase->discount_type == 'fixed' ? 
                                    number_format($purchase->discount_amount/$purchase->exchange_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)
                                :
                                    number_format($purchase->discount_amount, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)
                                ), ['class' => 'form-control input_number', 'data-default' => 0]); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4"><br>
                        <b>@lang( 'Dis.' ):</b>(-) 
                        <span class="display_currency" id="discount_calculated_amount">0</span>
                    </div>
                    
                    <div class="clearfix"></div>
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('tax_id', __('Tax') . ':') !!}
                            <select name="tax_id" id="tax_id" class="form-control select2" placeholder="'Please Select'">
                                <option value="" data-tax_amount="0" data-tax_type="fixed" selected>@lang('none')</option>
                                @foreach($taxes as $tax)
                                    <option value="{{ $tax->id }}" {{$purchase->tax_id == $tax->id ? 'selected' : ''}} data-tax_amount="{{ $tax->tax_amount }}">{{ $tax->name }}</option>
                                @endforeach
                            </select>
                            {!! Form::hidden('tax_amount', number_format($purchase->tax_amount, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['id' => 'tax_amount']); !!}
                        </div>
                    </div>
                    <div class="col-md-12 col-md-offset-4">
                        <b>@lang( 'Tax' ):</b>(+) 
                        <span class="display_currency" id="tax_calculated_amount">{{number_format($purchase->tax_amount, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
                    </div>
                    <div class="col-md-12 col-md-offset-4">
                        <div><b>@lang('Payable'): </b>
                            <input type="hidden" name="final_total" id="grand_total_hidden"value="{{$purchase->final_total}}">
                            <span id="grand_total" class="display_currency">{{$purchase->final_total}}</span>
                        </div>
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
<script src="{{asset('js/purchase.js')}}"></script>
    <script>
        $(document).ready(function () {
            $(document).on('keyup', '.purchase_quantity', function() {
        var min  = $(this).attr("min");
        var max  = $(this).attr("max");
        var value  = $(this).val();
        var tr = $(this).parents('tr');
        var id = $(this).parents('tr').data('id');
        if(parseInt(value) < parseInt(min) || isNaN(parseInt(value))) 
        {
            tr.find('.error_1').show();
            tr.find('.error_2').hide();
            tr.find('#check-box').attr('checked', false);
            tr.find('#check-box').attr('disabled', true);
        }
    
        else if(parseInt(value) > parseInt(max)) 
        {
            tr.find('.error_1').hide();
            tr.find('.error_2').show();
            tr.find('#check-box').attr('checked', false);
            tr.find('#check-box').attr('disabled', true);
        }

        else if(parseInt(value) <= parseInt(max) && parseInt(value) >= parseInt(min)) 
        {
            tr.find('.error_1').hide();
            tr.find('.error_2').hide();
            // tr.find('#check-box').attr('disabled', false);
        }
    });
            $(document).on('change', 'select.vat-type-dd', function () {
                if($(this).val() == 'SV')
                {
                    $('.s-vat-type').show();  
                }
                else
                {
                    $('.s-vat-type').hide();  
                }
            });

            $(document).on('change', 'select#account_type', function () {
                var val = $(this).val();
                $('input#vat_type_input').val(val);
            });

            $(document).on('change', 'select#type-dd', function () {
                if($(this).val() == '1')
                {
                    $('.purchase_exchange_rate').val('');
                    $('.purchase_exchange_rate').val(1);
                    $('.purchase_exchange_rate').trigger('change');
                    $('.purchase_exchange_rate').attr('disabled', true); 
                }

                if($(this).val() == '2')
                {
                    $('.purchase_exchange_rate').prop( "disabled", false );  
                }
            });

            $(document).on('change', 'select#vat_type', function () {

                const url = "{{action('PurchaseController@getVat')}}";
                $.ajax({
					method: "POST",
					url: url,
					data: {
                        'type':$(this).val()
                    },
					dataType: "html",
                    success: function (result) {
                        if (result) {
                            $('#tax_id').html(result);
                        }
                    }
				});
            });

        });
    </script>
@endsection
        
