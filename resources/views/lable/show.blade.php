@extends('layouts.app')
@section('title', __('Barcode'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
<br>
    <h1>Barcode Printer</h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content no-print" style="background:black;color:skyblue;">
	{!! Form::open(['url' => '#', 'method' => 'post', 'id' => 'preview_setting_form', 'onsubmit' => 'return false']) !!}
	<div class="box box-solid" style="background:black;color:skyblue;">
		<div class="box-body">
			<div class="row">
				<div class="col-sm-8 col-sm-offset-2">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-search"></i>
							</span>
							{!! Form::text('search_product', null, ['class' => 'form-control', 'id' => 'search_product_for_label', 'placeholder' => __('SEARCH BY PRODUCT NAME / CODE'), 'autofocus', 'style'=>'height:50px;']); !!}
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-8 col-sm-offset-2">
					<table class="table table-bordered table-striped table-condensed" id="product_table">
						<thead>
							<tr  style="">
								<th class="col-sm-8">@lang( 'Product' )</th>
								<th class="col-sm-4">@lang( 'quantity' )</th>
							</tr>
						</thead>
						<tbody>
							@include('lable.partials.show_table_rows', ['index' => 0])
						</tbody>
					</table>
				</div>
			</div>

		</div>
	</div> <!--box end-->
	
	<div class="box box-solid" style="background:black;color:skyblue;">
		<div class="box-header" style="color:skyblue;">
			<h2 class="box-title">Lable Info</h2>
        </div>

		<div class="box-body">
			<div class="row">
				<div class="col-sm-3">
					<div class="checkbox">
					    <label>
					    	<input type="checkbox" checked name="print[name]" value="1"> <b>@lang( 'barcode.print_name' )</b>
					    </label>
					</div>
				</div>

				<div class="col-sm-3">
					<div class="checkbox">
					    <label>
					    	<input type="checkbox" checked name="print[price]" value="1" id="is_show_price"> <b>@lang( 'barcode.print_price' )</b>
					    </label>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group">
						{!! Form::label('price_type', @trans( 'barcode.barcode_setting' ) . ':') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-cog"></i>
							</span>
							{!! Form::select('barcode_setting', $barcode_settings, null, ['class' => 'form-control']); !!}
						</div>
					</div>
				</div>

				<div class="clearfix"></div>
				
				<div class="col-sm-4 col-sm-offset-8">
					<button type="button" id="labels_preview" class="btn btn-primary pull-right btn-flat btn-block">Preview</button>
				</div>
			</div>
		</div>

	</div><!--box end-->
	{!! Form::close() !!}

	<div class="col-sm-8 hide display_label_div">
		<h3 class="box-title">Preview</h3>
		<button type="button" class="col-sm-offset-2 btn btn-success btn-block" id="print_label">Print</button>
	</div>
	<div class="clearfix"></div>
</section>

<!-- Preview section-->
<div id="preview_box">
</div>

@stop
@section('javascript')
	<script src="{{ asset('js/labels.js?v=' . $asset_v) }}"></script>
@endsection
