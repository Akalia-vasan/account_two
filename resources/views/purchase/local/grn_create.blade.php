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
    {!! Form::open(['url' => action('PurchaseController@store'), 'class' => '', 'method' => 'put', 'id' => 'add_purchase_form' , 'files' => true]) !!}
    <input type="hidden" name="main_status" value="received">
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table>
                <tbody>
                    <tr>
                        <td colspan="4">GRN</td>
                    </tr>
                </tbody>
            </table>
            <br>
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Deliver Date:</p>
                        <input type="date" class="form-control" id="delivery_date" name="delivery_date" required value="{{date('Y-m-d')}}" autofocus>
                    </div>
                </div>
                <div class="col-md-4">
                </div>   
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Invoice No:</p>
                        <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="{{$ref_no ?? ''}}" required>
                    </div>
                </div>
                <!-- <div class="col-md-4">
                    <div class="form-group">
                        <p>Debit Type :</p>
                        <select class="form-control vat-type-dd" id="debit_type" name="debit_type" style='width:100%;'>
                            <option value="V" selected>VAT</option>
                            <option value="N">NON VAT</option>
                            <option value="L">LOCAL</option>
                        </select>
                    </div>
                </div> -->
                <!-- <div class="col-md-4">
                </div> -->
                <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;border-top: 1px solid black !important;">
                    <div class="col-sm-8 col-sm-offset-2">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-search"></i>
                                </span>
                                {!! Form::text('search_po', null, ['class' => 'form-control mousetrap', 'id' => 'search_po', 'placeholder' => __('SEARCH PUCHASE ORDER'), 'autofocus', 'style'=>'height:50px;']); !!}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-3 s-vat-type" style="display:none">
                    <div class="form-group">
                        <p>SVAT Type :</p>
                        <select class="form-control" name="type" style='width:100%;' id="type-dd">
                            <option value="1">Ruppe</option>
                            <option value="2">Import</option>
                        </select>
                    </div>
                </div> -->
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Supplier Code:</p>
                        <span id="account_code"></span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <p>Supplier:</p>
                        <span id="account_name"></span>
                    </div>
                </div>
                <div class="col-md-4">
                <!-- <button type="button"  data-status="draft" class="btn btn-lg btn-primary pull-right" id="submit_purchase_form">PURCHASE ORDER</button>
                &nbsp;
                            &nbsp; -->
                <button type="button" data-status="received" class="btn btn-lg btn-warning pull-right" style="margin:0 16px;" id="submit_purchase_form">GRN</button>
                </div>
                <input type="hidden" id="vat_type_input" value="">
                <!--  -->
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;border-top: 1px solid black !important;">
            <br><br>
                <!-- <div class="col-sm-8 col-sm-offset-2">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-search"></i>
							</span>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('Search Stock'), 'autofocus']); !!}
						</div>
					</div>
				</div> -->
                <div class="col-sm-12">
					<div class="table-responsive">
						<table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
							<thead>
								<tr>
									<th>Des.</th>
									<th>Qty</th>
                                    <th>Unit</th>
                                    <th>Addi</th>
									<th>STR</th>
									<th>Rate</th>
                                    <th>Tax</th>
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
            <div class="box box-solid"  style="background:black;color:skyblue;">
                <div class="box-body">
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('discount_type', __('Discount Type') . ':*' ) !!}
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-info"></i>
                                </span>
                                {!! Form::select('discount_type', ['fixed' => __('Fixed'), 'percentage' => __('Percentage')], 'percentage' , ['class' => 'form-control','placeholder' => __('messages.please_select'), 'required', 'data-default' => 'percentage']); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('discount_amount', __('Discount Amount') . ':*' ) !!}
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-info"></i>
                                </span>
                                {!! Form::text('discount_amount', 0, ['class' => 'form-control input_number', 'data-default' => 0]); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4"><br>
                        <b>@lang( 'Discount Amount' ):</b>(-) 
                        <span class="display_currency" id="discount_calculated_amount">0</span>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-4">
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
                    <div class="col-md-4 col-md-offset-4">
                        <b>@lang( 'Order Tax' ):</b>(+) 
                        <span class="display_currency" id="tax_calculated_amount">0</span>
                    </div>
                    <div class="col-md-4 col-md-offset-8">
                        <div><b>@lang('Total Payable'): </b>
                            <input type="hidden" name="final_total" id="grand_total_hidden">
                            <span id="grand_total" class="display_currency" data-currency_symbol='true'>0</span>
                        </div>
                    </div>
                </div>
            </div><!-- /.box -->
            <div class="box box-solid" id="payment_rows_div"  style="background:black;color:skyblue;"><!--box start-->
                <div class="box-header">
                    <h3 class="box-title">
                        Add Payment
                    </h3>
                </div>
                <div class="box-body payment_row">
                    @include('sale.partial.payment_row_form', ['row_index' => 0])
                    <hr>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="pull-right"><strong>Balance:</strong> <span class="balance_due">0.00</span></div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12" style="float:right">
                            
                            &nbsp;
                            &nbsp;
                            <!-- <button type="button" data-status="received" class="btn btn-lg btn-warning pull-right" style="margin:0 16px;" id="submit_purchase_form">GRN</button> -->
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
            var transaction_date = document.getElementById("delivery_date");
            transaction_date.addEventListener("keypress", function(event) {
                if (event.key === "Enter") {
                    event.preventDefault();
                    document.getElementById("invoice_no").focus();
                }
            });



            if ($("#search_po").length > 0) {
                $( "#search_po" ).autocomplete({
                    source: function(request, response) {
                        $.getJSON("/purchases/po/list", { term: request.term }, response);
                        },
                    minLength: 2,
                    response: function(event,ui) {
                        if (ui.content.length == 1)
                        {
                            ui.item = ui.content[0];
                        } else if (ui.content.length == 0) {
                            swal('No Purchase Order Found')
                            .then((value) => {
                                $('input#search_po').select();
                            });
                        }
                    },
                    select: function( event, ui ) {
                        $(this).val(null);
                        fill_po_details(ui.item.transaction_id);
                    }
                })
                .autocomplete( "instance" )._renderItem = function( ul, item ) {
                    var string =  "<div>" + item.purchase_no;
                    string += ' (' + item.payment_status + ')' + "<br> Total: " + item.total + "</div>";
                    return $( "<li>" )
                        .append(string)
                        .appendTo( ul );
                };
            }

            function fill_po_details(transaction_id)
            {
                $.ajax({
                    method: "GET",
                    url: "/get-po-row-data/" + transaction_id,
                    dataType: "json",
                    success: function(result){
                        if(result.success){
                            var url = "{{action('PurchaseController@update', 'ID')}}".replace('ID', result.purchase.id)
                            $('table#purchase_entry_table tbody').empty().append(result.html_content);
                            $('span#account_code').text(result.account.account_no);
                            $('span#account_name').text(result.account.account_name);
                            $('span#total_subtotal').text(result.sub_total);
                            $('input#st_before_tax_input').val(result.sub_total);
                            $('input#st_before_tax_input').trigger('change');
                            $('select#discount_type').val(result.purchase.discount_type);
                            $('select#discount_type').trigger('change');
                            $('input#discount_amount').val(result.purchase.discount_amount);
                            $('input#discount_amount').trigger('change');
                            $('select#tax_id').val(result.purchase.tax_id);
                            $('select#tax_id').trigger('change');
                            $('input#tax_amount').val(result.purchase.tax_amount);
                            $('form#add_purchase_form').attr('action', url);
                           
                        } else {
                            swal(result.msg).then((value) => {
                                $('input#search_po').focus().select();
                            });
                        }
                    }
                });
            }
        });
    </script>
@endsection
        
