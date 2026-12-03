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
    {!! Form::open(['url' => action('StockTransferController@store'), 'class' => '', 'method' => 'post', 'id' => 'stock_transfer_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-3">
                    <div class="">
                        <p>Ref No:</p>
                        <input type="text" class="form-control" id="invoice_no" name="invoice_no" required value="{{$ref_no ?? ''}}" style="height:50px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="">
                        <p>Date:</p>
                        <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}" style="height:50px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="">
                        <p>From Store:</p>
                        {!! Form::select('store_id',$business_locations, null,  ['class' => 'form-control', 'id'=>'location_id','placeholder'=>'Select Store', 'required',  'style'=>"height:50px;font-size:18px;"]); !!}
                        
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="">
                        <p>To Store:</p>
                        {!! Form::select('transfer_location_id',$to_locations, null,  ['class' => 'form-control', 'id'=>'transfer_location_id', 'placeholder'=>'Select Store', 'required',  'style'=>"height:50px;font-size:18px;"]); !!}
                        
                    </div>
                </div>
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">

                
                
                
                <div class="col-md-2" style="float:right;margin-top:20px;">
                    <button type="button" class="btn btn-lg btn-primary pull-right" id="save_stock_transfer">CONFIRM</button>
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
							{!! Form::text('search_product_for_srock_adjustment', null, ['class' => 'form-control mousetrap', 'id' => 'search_product_for_srock_adjustment', 'placeholder' => __('Search Product'), 'autofocus', 'style'=>"height:50px;font-size:18px;"]); !!}
						</div>
					</div>
				</div>
                <div class="col-sm-12">
					<div class="table-responsive">
						<table class="table table-condensed table-bordered table-th-green text-center" id="stock_adjustment_product_table">
							<thead>
								<tr>
									<th>Description</th>
									<th>Qty</th>
                                    <th>Unit</th>
                                    <th width="10%">Purchase Price</th>
                                    <th  width="5%">Line Total</th>
									<th><i class="fa fa-trash" aria-hidden="true"></i></th>
								</tr>
							</thead>
							<tbody>
							{!! Form::hidden('exit_product_id', null, ['id' => 'exit_product_id']); !!}
							</tbody>
						</table>
					</div>
					
				</div>
                
            </div>
            
        </div>
        <div class="box box-solid"   style="background:black;color:skyblue;">
            <div class="box-body">
                <div class="col-md-8">
                    <div class="form-group">
                    </div>
                </div>
                <div class="col-md-4"><br>
                    <b>@lang( 'Sub Total' ):</b>(-) 
                    <span id="total_adjustment" class="display_currency"></span>
                    <!-- This is total before purchase tax-->
                    {!! Form::hidden('final_total', 0 , ['id' => 'total_amount']); !!}
                    <input type="hidden" id="total_subtotal_input" value=0  name="total_before_tax">
                </div>
                <div class="clearfix"></div>
                <div class="col-md-4 col-md-offset-8">
                    <div><b id="text_total">@lang('Total Payable'): </b>
                        <span id="total_adjustment" class="display_currency">0</span>
                    </div>
                </div>
            </div>
        </div><!-- /.box -->
    {!! Form::close() !!}   
    <input type="hidden" id="product_row_index" value="0"> 
    </div>
</section>
@endsection
@section('javascript')
<script src="{{asset('js/stock_transfer.js')}}"></script>
<script>
     $(document).on('click', 'button#modalClose', function () {
            console.log('close button clicked');
            $('.row_roll_data_model').removeClass('show');
            $('.row_roll_data_model').modal('hide');
        });
        $(document).on('change', '.roll_data_check', function () {
            var row = $(this).closest('tr');

            let total = 0;

            $('.roll_data_check:checked').each(function () {
                total += parseFloat($(this).val()) || 0;
            });

            row.find('.product_quantity').val(total);
        }); 
    </script>
@endsection
        
