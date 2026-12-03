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
<!-- Main content -->
<section class="content no-print"  style="background:black;">
	{!! Form::open(['url' => action('StockAdjustmentController@store'), 'method' => 'post', 'id' => 'stock_adjustment_form' ]) !!}
	<div class="box box-solid"  style="background:black;color:skyblue;">
		<div class="box-body"   style="margin-left:20px;margin-right:20px;">
			<div class="row">
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('store_id', __('Store').':*') !!}
						{!! Form::select('store_id', $business_locations, null, ['class' => 'form-control', 'placeholder' => __('Select'), 'required' ,  'style'=>"height:50px;font-size:18px;"]); !!}
					</div>
				</div>
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('ref_no', __('Reference No').':') !!}
						{!! Form::text('entry_no', null, ['class' => 'form-control',  'style'=>"height:50px;font-size:18px;"]); !!}
					</div>
				</div>
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('transaction_date', __('Date') . ':*') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-calendar"></i>
							</span>
							{!! Form::date('transaction_date', date('Y-m-d'), ['class' => 'form-control', 'required',  'style'=>"height:50px;font-size:18px;"]); !!}
						</div>
					</div>
				</div>
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('adjustment_type', __('Type') . ':*') !!}
						{!! Form::select('adjustment_type', [ 'normal' =>  __('Normal'), 'abnormal' =>  __('Abnormal')], null, ['class' => 'form-control', 'placeholder' => __('Select Type'), 'required',  'style'=>"height:50px;font-size:18px;"]); !!}
					</div>
				</div>
			</div>
		</div>
	</div> <!--box end-->
	<div class="box box-solid" style="background:black;color:skyblue;">
		<div class="box-body"  style="margin-left:20px;margin-right:20px;">
			<div class="row">
				<div class="col-sm-8 col-sm-offset-2">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-search"></i>
							</span>
							{!! Form::text('search_product', null, ['class' => 'form-control', 'id' => 'search_product_for_srock_adjustment', 'placeholder' => __('SEARCH PRODUCT NAME / CODE'),  'style'=>"height:50px;font-size:18px;"]); !!}
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-10 col-sm-offset-1">
					<input type="hidden" id="product_row_index" value="0">
					<input type="hidden" id="total_amount" name="final_total" value="0">
					<div class="table-responsive">
					<table class="table table-bordered table-striped table-condensed" 
					id="stock_adjustment_product_table">
						<thead>
							<tr>
								<th class="col-sm-4 text-center">	
									Item Code
								</th>
								<th class="col-sm-2 text-center">
									QTY
								</th>
								<th class="col-sm-2 text-center">
									Unit
								</th>
								<th class="col-sm-2 text-center">
									Unit Price
								</th>
								<th class="col-sm-2 text-center">
									Sub Total
								</th>
								<th class="col-sm-2 text-center"><i class="fa fa-trash" aria-hidden="true"></i></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
						<tfoot>
							<tr class="text-center"><td colspan="5"></td><td><div class="pull-right"><b>@lang('Total Amount'):</b> <span id="total_adjustment">0.00</span></div></td></tr>
						</tfoot>
					</table>
					</div>
				</div>
			</div>
		</div>
	</div> <!--box end-->
	<div class="box box-solid" style="background:black;color:skyblue;">
		<div class="box-body"  style="margin-left:20px;margin-right:20px;">
			<div class="row">
				<div class="col-sm-4">
					<div class="form-group">
							{!! Form::label('total_amount_recovered', __('Total recovered Amount_') . ':') !!}
							{!! Form::text('total_amount_recovered', 0, ['class' => 'form-control input_number', 'placeholder' => __(''),  'style'=>"height:50px;font-size:18px;"]); !!}
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group">
							{!! Form::label('details', __('Reason') . ':') !!}
							{!! Form::textarea('details', null, ['class' => 'form-control', 'placeholder' => __('Note'), 'rows' => '3',  'style'=>"height:50px;font-size:18px;"]); !!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-12">
					<button type="submit" class="btn btn-primary pull-right">SAVE</button>
				</div>
			</div>

		</div>
	</div> <!--box end-->
	{!! Form::close() !!}
</section>
@endsection
@section('javascript')

<script src="{{asset('js/stock_adjustment.js')}}"></script>
@endsection
