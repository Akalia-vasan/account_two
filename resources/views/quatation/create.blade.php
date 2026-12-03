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
    <div class="box box-solid"   style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('QuatationController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_purchase_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-8">
                    <div class="col-md-3">
                        <div class="">
                            <p>Currency:</p>
                            <select id="currency" class="form-control" name="currency" style="height:40px;font-size:18px;font-size:18px;">
                                    <option value="₨"  data-code="LKR">Rs</option>
                                    <option value="$" data-code="USD">$</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Qut. No:</p>
                            <input type="text" class="form-control" id="invoice_no" name="invoice_no" required value="{{$invoice_no ?? ''}}" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Date:</p>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                    
                    <div class="col-md-4" style="display:none;">
                        <div class="">
                            <p>Type :</p>
                            {!! Form::select('account_type', ['CR' => 'CREDITORS', 'DR' => 'DEBTORS'], null, ['class' => 'form-control', 'style'=>'width:60%','placeholder' => 'Select Type' , 'required', 'id' => 'account_type', 'style'=>'width:100%;height:40px;font-size:18px;']); !!}
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="">
                            <p>Customer:</p>
                            <select class="form-control select2" name="account_id" id="account_id" style="width:100%;height:40px !important;" required>
                                <option value="">Select</option>
                                @foreach($ledgers as $ledger)
                                    <option value="{{$ledger->id}}">{{$ledger->account_no}}- {{$ledger->account_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Tax Type :</p>
                            <select class="form-control" id="credit_type" name="credit_type" style='width:100%;height:40px;font-size:18px;'>
                                <option value="V">VAT</option>
                                <option value="N">0% Vat</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" style="display:none">
                        <div class="">
                            <p>VAT Type :</p>
                            {!! Form::select('vat_type', ['E' => 'E', 'I' => 'I'], 'E', ['class' => 'form-control', 'style'=>'width:60%','placeholder' => 'Select Type' , 'required', 'id' => 'vat_account_type', 'style'=>'width:100%;height:40px;font-size:18px;']); !!}
                        </div>
                    </div>
                    <div class="col-md-12" style="float:right;margin-top:20px;">
                        <button type="button" class="btn btn-lg btn-primary pull-right" id="submit_purchase_form">CONFIRM</button>
                    </div>
                    &nbsp;&nbsp;
                    <div class="col-sm-8 col-sm-offset-2">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <!-- <i class="fa fa-search"></i> -->
                                </span>
                                {!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('Search Product'), 'autofocus', 'style' => 'height: 40px;font-size:20px;']); !!}
                            </div>
                        </div>
				    </div>
                    <input type="hidden" id="row_count" value="0">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <!-- <th>ST</th> -->
                                        <th>Rate</th>
                                        <th>Discount(%)</th>
                                        <th>Amount</th>
                                        <th><i class="fa fa-trash" aria-hidden="true"></i></th>
                                    </tr>
                                </thead>
                                <tbody style="font-size:20px">
                                {!! Form::hidden('exit_serial', null, ['id' => 'exit_serial']); !!}
                                {!! Form::hidden('exit_product_id', null, ['id' => 'exit_product_id']); !!}
                                </tbody>
                            </table>
                        </div>
                    </div>
				</div>
                <div class="col-md-4">
                     <input type="hidden" id="st_before_tax_input" value=0  name="total_before_tax">
                    <div class="col-md-12">
						<table class="">
							<tr>
								<td class="col-md-5 text-left">
                                <p>Notes</p>
                                <textarea class="form-control" name="details"  rows="10" cols="40"></textarea>
								</td>
							</tr>
						</table>
                        <input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" 
                                value="18" >
					</div>
                    
                        <div class="col-md-12">
                            <b>@lang( 'Sub Total' ):</b>(+) 
                            <span id="total_subtotal" class="display_currency"></span>
                                        <!-- This is total before purchase tax-->
                            {!! Form::hidden('final_total', 0 , ['id' => 'grand_total_hidden']); !!}
                            
                        </div>
                        <div class="col-md-12">
                            <b>@lang( 'Order Tax' ):</b>(+) 
                            <span class="display_currency" id="tax_calculated_amount">0</span>
                        </div>
                        <div class="col-md-12">
                            <div><b id="text_total">@lang('Total Payable'): </b>
                                <span id="grand_total" class="display_currency" data-currency_symbol='true'>0</span>
                            </div>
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
<script src="{{asset('js/quotation.js')}}"></script>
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
                if($(this).val() == 'V')
                {
                    $('#tax_calculation_amount').val(18);
                }
                else
                {
                    $('#tax_calculation_amount').val(0);
                }
            });
             $(document).on('change', 'select#currency', function () {
                var sympole = $(this).val();
                var code = $(this).find('option:selected').data('code');
                console.log(code)
                $('#p_symbol').val(sympole);
                $('#p_code').val(code);
                $('#__symbol').val(sympole);
                $('#__code').val(code);
});
        });
    </script>
@endsection
        
