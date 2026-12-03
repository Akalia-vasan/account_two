@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('SaleReturnController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_adjustment_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="">
                        <p>Reference No:</p>
                        <input type="text" class="form-control" id="entry_no" name="entry_no" required value="{{$ref_no ?? ''}}" style="height:50px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="">
                        <p>Date:</p>
                        <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}"  style="height:50px;font-size:18px;">
                    </div>
                </div>
            </div>
            <br>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
            <br>
                <div class="col-sm-8 col-sm-offset-2">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-search"></i>
							</span>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_invoice', 'placeholder' => __('Search Invoice'), 'autofocus', 'style'=>"height:50px;font-size:18px;"]); !!}
						</div>
					</div>
				</div>
            </div>
            <div class="purchase-return-div">
            @include('sale-return.partial.row_data_form', ['row_count' => 0])    
        </div>

        <div class="buttons"
            style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 50px;">
            <button type="submit" data-status="received" class="btn btn-primary btn-lg btn-flat  gap-2">CONFIRM</button>
        </div>
        </div>
    {!! Form::close() !!}   
    <input type="hidden" id="row_count" value="0"> 
    </div>
</section>
@endsection
@section('javascript')
<script src="{{asset('js/return.js')}}"></script>
<script src="{{asset('js/purchase-return.js')}}"></script>
<script src="{{ asset('js/product.js') }}"></script>

@endsection
        
