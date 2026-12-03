@extends('layouts.app')

@section('content')
<style>
.select2-results__option { 
  font-size: 20px;
}
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;font-size:2.75rem;">
    {!! Form::open(['url' => action('SellController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_sell_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-8">
                    <div class="col-md-3" style="display:none">
                        <div class="">
                            <p>Invoice No:</p>
                            <input type="text" class="form-control" id="invoice_no" name="invoice_no" required value="{{$invoice_no ?? ''}}" style="height:40px;font-size:18px">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Entry No:</p>
                            <input type="text" class="form-control" id="entry_no" name="entry_no" value="{{$entry_no ?? ''}}" style="height:40px;font-size:18px">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Date:</p>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}" style="height:40px;font-size:18px">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Man. Bill No:</p>
                            <input type="text" class="form-control" id="bill_no" name="bill_no" value="{{str_pad($entry_no, 5, 0, STR_PAD_LEFT)}}" required style="height:40px;font-size:18px">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Customer :</p>
                            <select class="form-control select2" name="account_id" id="account_id" required>
                                <option value=""  style="font-size:18px;">Select</option>
                                @foreach($ledgers as $ledger)
                                    <option value="{{$ledger->id}}" {{$ledger->id == 1 ? 'selected' : ''}}>{{$ledger->account_no}}- {{$ledger->account_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="clearfix"></div>
                    <input type="hidden" name="credit_type" value="N">
                    <!-- <div class="col-md-3">
                        <div class="">
                            <p>Tax Type :</p>
                            <select class="form-control" id="credit_type" name="credit_type" style='width:100%;height:40px;font-size:18px'>
                                <option value="V">VAT</option>
                                <option value="N">0% Vat</option>
                                <option value="L">Local</option>
                            </select>
                        </div>
                    </div> -->
                    <div class="col-md-3" style="display: none;">
                        <div class="">
                            <p>VAT Type :</p>
                            {!! Form::select('vat_type', ['E' => 'E', 'I' => 'I'], 'E', ['class' => 'form-control', 'style'=>'width:60%','placeholder' => 'Select Type' , 'required', 'id' => 'vat_account_type', 'style'=>'width:100%;height:40px;font-size:18px']); !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Rep Code:</p>
                            <select class="form-control" name="rep_id" id="rep_id" style='width:100%;height:40px;font-size:18px'>
                                <option value="">Select</option>
                                @foreach($reps as $rep)
                                <option value="{{$rep->id}}" {{$rep->id == 1 ? 'selected' : ''}}>{{ $rep->name .' - '. $rep->code}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>PO No:</p>
                            {!! Form::text('po_no', null,  ['class' => 'form-control', 'placeholder'=>'PO NO']); !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>AOD No:</p>
                            {!! Form::text('aod_no', null,  ['class' => 'form-control', 'placeholder'=>'AOD NO']); !!}
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-3">
                    <div class="">
                        <p>Deliver Date:</p>
                        <input type="date" class="form-control" id="delivery_date" name="delivery_date" required value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="">
                        <p>Place of Supply:</p>
                        {!! Form::select('deliver_store_id',$stores, 1,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'required',  'style'=>"height:40px;font-size:18px;"]); !!}
                    </div>
                </div>
               
                    <div class="col-md-2" style="float:right;margin-top:20px;">
                        <button type="button" class="btn btn-lg btn-primary pull-right" id="submit-sell">CONFIRM</button>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-sm-8 col-sm-offset-2" style="margin-top:20px;">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-search"></i>
                                </span>
                                {!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('Search Product'), 'autofocus', 'style'=>"height:40px;font-size:18px;"]); !!}
                            </div>
                        </div>
				    </div>
                    <input type="hidden" id="row_count" value="0">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-th-green text-center" id="pos_table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th>ST</th>
                                        <th>Rate</th>
                                        <th>Discount(%)</th>
                                        <th>Amount</th>
                                        <th><i class="fa fa-trash" aria-hidden="true"></i></th>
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
                                    <span id="price_total" class="display_currency price_total"></span>
                                        <!-- This is total before purchase tax-->
                                        {!! Form::hidden('final_total', 0 , ['id' => 'grand_total_hidden']); !!}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="col-md-12"><br>
                        <b>@lang( 'Sub Total' ):</b>(-) 
                        <span class="display_currency" id="tax_before_total">0</span>
                        <input type="hidden" name="tax_before_total" id="tax_before_total">
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-4" style="font-size:2.5rem;">
                        <div class="form-group">
                            {!! Form::label('discount_type', __('Dis. Type') . ':*' ) !!}
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-info"></i>
                                </span>
                                {!! Form::select('discount_type', ['fixed' => __('Fixed'), 'percentage' => __('Percentage')], 'percentage' , ['class' => 'form-control','placeholder' => __('messages.please_select'), 'required', 'data-default' => 'percentage']); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4"  style="font-size:2.5rem;">
                        <div class="form-group">
                            {!! Form::label('discount_amount', __('Amount') . ':*' ) !!}
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-info"></i>
                                </span>
                                {!! Form::text('discount_amount', 0, ['class' => 'form-control input_number', 'data-default' => 0]); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4"  style="font-size:2.5rem;">
                        <b>@lang( 'Discount' ):</b>(-) 
                        <span class="display_currency" id="total_discount">0</span>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-4" style="display:none;">
                        <div class="form-group">
                            {!! Form::label('tax_rate_id', __('Order Tax') . ':*' ) !!}
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-info"></i>
                                </span>
                                {!! Form::select('tax_rate_id', $taxes['tax_rates'], $tax->id ?? null, ['placeholder' => __('Please select'), 'class' => 'form-control', 'data-default'=> 0], $taxes['attributes']); !!}

                                <input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" 
                                value="0" data-default="0">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-md-offset-4">
                        <b>@lang( 'Order Tax' ):</b>(+) 
                        <span class="display_currency" id="order_tax">0</span>
                    </div>
                    <div class="col-md-8 col-md-offset-4">
                        <div><b id="text_total">@lang('Total Payable'): </b>
                            <input type="hidden" name="final_total" id="final_total_input">
                            <span id="total_payable" class="text_total">0</span>
                        </div>
                    </div>
                    <div id="payment_rows_div"   style="background:black;color:skyblue;"><!--box start-->
                        <div class="payment_row">
                            @foreach($payment_lines as $payment_line)

                            @include('sale.partial.payment_row_form',  ['removable' => !$loop->first, 'row_index' => $loop->index, 'payment_line' => $payment_line])
                            @endforeach
                            <input type="hidden" id="payment_row_index" value="{{count($payment_lines)}}">
                            <div class="row">
                                
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4" style="padding-right:10px;float: right;">
                            <button type="button" class="btn btn-primary" id="add-payment-row"  style="position: absolute; right: 10px;width:150px;">+ ADD MORE</button>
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
<script src="{{asset('js/pos.js')}}"></script>
    <script>
        $(document).ready(function () {
            $(document).on('change', 'select#account_type', function () {
                const url = "{{action('PurchaseController@getAccount')}}";
                $.ajax({
					method: "POST",
					url: url,
					data: {
                        'type':$(this).val()
                    },
					dataType: "html",
                    success: function (result) {
                        if (result) {
                            $('#account_id').html(result);
                        }
                    }
				});
            });
            $(document).on('change', 'select#account_id', function () {
                const url = "{{action('VatController@getType')}}";
                $.ajax({
					method: "POST",
					url: url,
					data: {
                        'account_id':$(this).find('option:selected').val()
                    },
                    success: function (result) {
                            console.log(result)
                            $('#credit_type').val(result).change();
                            $('#credit_type').trigger('change');
                            if(result == 'N')
                            {
                                $('b#text_total').hide();
                                $('span.text_total').hide();
                            }
                    }
				});
            });
            $(document).on('change', 'select#credit_type', function () {
                const url = "{{action('VatController@getTax')}}";
                $.ajax({
					method: "POST",
					url: url,
					data: {
                        'type':$(this).find('option:selected').val()
                    },
                    success: function (result) {
                        if(result)
                        {
                            $('select#tax_rate_id').val(result.id).change();
                            $('#tax_calculation_amount').val(result.tax_amount);
                        }
                        else
                        {
                            $('select#tax_rate_id').val('').change();
                            $('#tax_calculation_amount').val(0);
                        }
                        
                    }
				});
            })
        });
        $(document).on('click', 'button#modalClose', function () {
            console.log('close button clicked');
            $('.edit_product_weight_model').removeClass('in');
            // $('.edit_product_weight_model').modal('hide');
            $(".modal-backdrop").remove();
    $('body').removeClass('modal-open');
    $('body').css('padding-right', '');
    $(".edit_product_weight_model").hide();
        });
        $(document).on('change keyup input', '.checkbox, .roll_data_check', function () {
            var row = $(this).closest('tr');

            let total = 0;

           $('.checkbox:checked').each(function () {
                let takeInput = $(this)
            .closest('.form-group')
            .find('.roll_data_check');

                total += parseFloat(takeInput.val()) || 0;
            });

            row.find('#pos_quantity').val(total.toFixed(2)).triggerHandler('change');
            total_row(row);
        });
        function total_row(tr) {
            var unit_price = __read_number(tr.find('input.pos_unit_price'));
            var quantity = __read_number(tr.find('input.pos_quantity'));
            var total = unit_price * quantity;
            __write_number(tr.find('input.pos_line_total'), total);
            tr.find('span.pos_line_total_text').text(__currency_trans_from_en(total, true));
            pos_total_row();
        }
    </script>
@endsection