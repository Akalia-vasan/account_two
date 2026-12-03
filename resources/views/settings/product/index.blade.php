
@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="font-size:3.5rem !important;background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('SettingController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_purchase_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table>
                <tbody>
                    <tr>
                        <td colspan="4">Product Price Settings</td>
                    </tr>
                </tbody>
            </table>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
            <br>
                <div class="col-sm-8 col-sm-offset-2">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-search"></i>
							</span>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('SEARCH PRODUCT NAME / CODE'), 'autofocus']); !!}
						</div>
					</div>
				</div>
            </div>
            <br>
            <input type="hidden" id="stock_type" value="open">
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-sm-12">
					<div class="table-responsive">
                    <table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
							<thead>
								<tr>
									<th>Code</th>
									<th>Description</th>
                                    <th>Retail Price</th>
                                    <th>Wholesale Price</th>
									<th>Purchase Price</th>
									<th>Min Price</th>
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
					
				</div>
                
            </div>
            
        </div>
		<div class="box-body payment_row" style="background:black;color:skyblue;">
            <div class="row">
                <div class="col-md-12" style="float:right">
                    <button type="button" class="btn btn-lg btn-primary pull-right" id="submit_purchase_form">SAVE</button>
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
<script src="{{asset('js/setting.js')}}"></script>
@endsection
        
