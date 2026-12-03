@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        {!! Form::open(['url' => action('RetailController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_sell_form' , 'files' => true]) !!}
        
                <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                                <div class="col-md-4"  style="display:none">
                                    <div class="">
                                        <p>Inc. No:</p>
                                        <input type="text" class="form-control" id="invoice_no" name="invoice_no" required value="{{$invoice_no ?? ''}}" style="height:50px;font-size:18px">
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
                                        <p>Man  Bill No:</p>
                                        <input type="text" class="form-control" id="bill_no" name="bill_no" required style="height:40px;font-size:18px" value="{{$billNo ?? ''}}">
                                    </div>
                                </div>
                                
                                <div class="col-md-4"  style="display:none">
                                    <div class="">
                                        <p>Customer:</p>
                                        <select class="form-control select2" name="account_id" id="account_id" style="width:100%;height:40px !important;font-size:18px" required>
                                            <option value="">Select</option>
                                            @foreach($ledgers as $ledger)
                                                <option value="{{$ledger->id}}" {{$ledger->id == 1 ? 'selected' : ''}}>{{$ledger->account_no}}- {{$ledger->account_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="">
                                        <p>Mobil No:</p>
                                        <input type="text" class="form-control" id="customer_no" name="customer_no" value="--" required style="height:40px;font-size:18px">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="">
                                        <p>Sale Person:</p>
                                        <select class="form-control" name="rep_id" id="rep_id" style='width:100%;height:40px;font-size:18px'>
                                            <option value="">Select</option>
                                            @foreach($reps as $rep)
                                            <option value="{{$rep->id}}">{{ $rep->name .' - '. $rep->code}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4" style="display:none">
                                    <div class="">
                                        <p>Store:</p>
                                        <select class="form-control" name="store_id" id="store_id" style='width:100%;height:50px;font-size:18px'>
                                            <option value="">Select</option>
                                            @foreach($stores as $store)
                                            <option value="{{$store->id}}" {{$store->id == 1 ? 'selected' : ''}}>{{ $store->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 pull-right" style="float:right;margin-top:20px;">
                                    <button type="button" class="btn btn-lg btn-primary pull-right" id="submit-sell">CONFIRM</button>
                                </div>
                            </div>
                            <br>
                            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                                <div class="col-sm-8 col-sm-offset-2">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-search"></i>
                                            </span>
                                            {!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('Search Product'), 'autofocus', 'style'=>"height:40px;font-size:18px"]); !!}
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="row_count" value="0">
                                <div class="col-sm-12">
                                    <div class="table-responsive">
                                        <table class="table table-condensed table-bordered table-th-green" id="pos_table">
                                            <thead>
                                                <tr style="font-size:20px">
                                                    <th>Item</th>
                                                    <th>Qty</th>
                                                    <th>Unit</th>
                                                    <th>Rate</th>
                                                    <th width="10%">Stock</th>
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
                                        <table class="pull-right col-md-12" style="font-size:18px;">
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
                                    <br>
                                    <div class="pull-right col-md-5">
                                        <div class="col-sm-12"  style="font-size:18px;">
                                            <div class="pull-right"><strong>Balance:</strong> <span class="balance_due">0.00</span></div>
                                            <input type="hidden" name="balance_amount" id="balance_amount" class="form-control input_number">
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-md-5" style="font-size:20px;">
                            <div class="col-md-12"><br>
                                <b>@lang( 'Sub Total' ):</b>(-) 
                                <span class="display_currency" id="tax_before_total">0</span>
                                <input type="hidden" name="tax_before_total" id="tax_before_total">
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('discount_type', __('Dis. Type') . ':*' ) !!}
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            <i class="fa fa-info"></i>
                                        </span>
                                        {!! Form::select('discount_type', ['fixed' => __('Fixed'), 'percentage' => __('Percentage')], 'fixed' , ['class' => 'form-control','placeholder' => __('messages.please_select'), 'required', 'data-default' => 'percentage',  'style'=>"height:40px;font-size:18px"]); !!}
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
                                        {!! Form::text('discount_amount', 0, ['class' => 'form-control input_number', 'data-default' => 0,  'style'=>"height:40px;font-size:18px"]); !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4"><br>
                                <b>@lang( 'Dis. Amount' ):</b>(-) 
                                <span class="display_currency" id="total_discount">0</span>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('tax_rate_id', __('Order Tax') . ':*' ) !!}
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            <i class="fa fa-info"></i>
                                        </span>
                                        {!! Form::select('tax_rate_id', $taxes['tax_rates'], null, ['placeholder' => __('Please select'), 'class' => 'form-control', 'data-default'=> 0], $taxes['attributes']); !!}

                                        <input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" 
                                        value="0" data-default="0">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <b>@lang( 'Tax' ):</b>(+) 
                                <span class="display_currency" id="order_tax">0</span>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-4">
                                <div><b id="text_total">@lang('Tot. Payable'): </b>
                                    <input type="hidden" name="final_total" id="final_total_input">
                                    <span id="total_payable" class="text_total">0</span>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div style="display:flex;gap:10px;">
                                <span id="text_total">Rece. </span>
                                    <input type="text" name="received_amount" id="received_amount" class="form-control input_number"  style="height:40px;font-size:18px;width:50%;">
                                    </div>
                                
                            </div><br>
                            <div class="clearfix"></div>
                            <div id="payment_rows_div"   style="background:black;color:skyblue;"><!--box start-->
                                
                                <div class="payment_row">
                                    @foreach($payment_lines as $payment_line)

                                        @include('retails.partials.payment_row', ['removable' => !$loop->first, 'row_index' => $loop->index, 'payment_line' => $payment_line])
                                    @endforeach
                                    <hr>
                                    
                                    <br>
                                    <div class="row">
                                        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4" style="padding-right:10px;float: right;">
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transactionModal" style="position: absolute; right: 10px;width:150px;">Sales</button>
                                    </div>
                                    <div class="col-md-4" style="padding-right:10px;float: right;">
                                        <button type="button" class="btn btn-primary" id="add-payment-row"  style="position: absolute; right: 10px;width:150px;">+ ADD MORE</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                </div>    
            <!-- <div class="col-md-4">
            </div>   -->
        </div>    
	</div>
    {!! Form::close() !!}   
    <input type="hidden" id="row_count" value="0">
    <div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="transactionModalLabel">Daily Sales</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div>
                    <table width="100%"  class="table table-bordered" id="sale_table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Invoice No</th>
                                <th>bill No</th>
                                <th>Customer</th>
                                <th>Total Qty</th>
                                <th>Total Amount</th>
                                <th>Total Paid</th>
                                <th>Total Credit</th>
                            </tr>
                        </thead>
                     </table>
                </div>
            </div>
            <div class="modal-footer">
            </div>
        </div>
        </div>
    </div>
</section>
@endsection
@section('javascript')
<script src="{{asset('js/retail.js')}}"></script>
    <script>
        $(document).ready(function () {
            var sale_table = $('#sale_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/today-data',
                columnDefs: [{
                    "targets": [5,6,7],
                    "orderable": false,
                    "searchable": false
                }],
                columns: [
                    { data: 'transaction_date', name: 'transaction_date' },
                    { data: 'invoice_no', name: 'invoice_no' },
                    { data: 'bill_no', name: 'bill_no' },
                    { data: 'account_name', name: 'account_name' },
                    { data: 'total_qty', name: 'total_qty' },
                    { data: 'final_total', name: 'final_total' },
                    { data: 'total_paid', name: 'total_paid' },
                    { data: 'due', name: 'due' },
                ],
                "fnDrawCallback": function (oSettings) {
                    __currency_convert_recursively($('#sale_table'));
                },
                createdRow: function (row, data, dataIndex) {
                    $(row).attr('class', 'clickable_td');
                    $(row).attr('data-url', data.url);
                }
            });

            $("#sale_table tbody").on("click", "tr", function() {
                var url = $(this).data('url');
                window.location.href = url;
            });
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

            $('button#add-payment-row').click(function () {
		            var row_index = $('#payment_row_index').val();
                    $.ajax({
                        method: "POST",
                        url: '/get_payment_row',
                        data: { row_index: row_index },
                        dataType: "html",
                        success: function (result) {
                            if (result) {
                                var appended = $('#payment_rows_div').append(result);

                                var total_payable = __read_number($('input#final_total_input'));
                                var total_paying = __read_number($('input#total_paying_input'));
                                var b_due = total_payable - total_paying;
                                $(appended).find('input.payment-amount').focus();
                                $(appended).find('input.payment-amount').last().val(__currency_trans_from_en(b_due, false)).change().select();
                                __select2($(appended).find('.select2'));
                                $('#payment_row_index').val(parseInt(row_index) + 1);
                            }
                        }
                    });
	        });

            $(document).on('click', '.remove_payment_row', function () {
                swal({
                    title: LANG.sure,
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        $(this).closest('.payment_row').remove();
                        calculate_balance_due();
                    }
                });
            });
        });
        $(document).on('click', 'button#modalClose', function () {
            $('.edit_product_weight_model').removeClass('in');
            $('.edit_product_weight_model').modal('hide');
            // $(".modal-backdrop").remove();
    // $('body').removeClass('modal-open');
    $('.edit_product_weight_model').css('display', 'none');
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
        
