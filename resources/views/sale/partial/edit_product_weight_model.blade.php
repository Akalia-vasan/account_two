<div class="modal-dialog modal-lg" role="document">
	<div class="modal-content">
		<div class="modal-header">
			@php
			 	$roll_data = App\Models\ProductStock::where('product_id', $product->product_id)
->where('store_id', 1)->whereNotNull('roll_no')->get();
			 	$roll_index = 0;
    			$loose_index = 0;
			@endphp
			<h4 class="modal-title" id="myModalLabel">{{$product->product_actual_name}} - {{$product->sub_sku}}</h4>
		</div>
		<div class="modal-body">
			<div class="row">
				<p>Roll Avaialble:</p>
				@foreach($roll_data as $roll)
				@if($roll->qty_available > 0)
				<div class="col-md-4">
					<div style="display: flex; align-items: center;gap: 10px;" class="form-group">
						<label for="roll_no_{{$row_index}}_{{$roll->id}}" style="font-size:18px;">{{$roll->roll_no}}-{{number_format($roll->qty_available, 2)}}</label>
						<input type="hidden" name="products[{{$row_index}}][roll_data][{{$roll_index}}][type]" value="roll">
						<input type="hidden" name="products[{{$row_index}}][roll_data][{{$loose_index}}][roll_id]" value="{{$roll->id}}">
						<input type="hidden" name="products[{{$row_index}}][roll_data][{{$roll_index}}][roll_no]" value="{{$roll->roll_no}}">
						<input type="checkbox" name="products[{{$row_index}}][roll_data][{{$roll_index}}][weight]" id="roll_no_{{$row_index}}_{{$roll->id}}" class="checkbox" value="{{$roll->qty_available}}" min="0" max="{{$roll->qty_available}}" style="height:20px !important;width:20px !important;font-size:18px;">
						<input type="text" name="products[{{$row_index}}][roll_data][{{$roll_index}}][take]" class="form-control roll_data_check" value="{{$roll->qty_available}}" min="0" max="{{$roll->qty_available}}" style="font-size:18px;height:35px !important;">
					</div>
				</div>
				@php
						$roll_index++;
						$loose_index++;
					@endphp
				@endif	
				@endforeach
				<p>Loose Items:</p>
				@foreach($roll_data as $roll)
				@if($roll->loose_quantity > 0)
				<div class="col-md-4">
					<div style="display: flex; align-items: center;gap: 10px;" class="form-group">
						<label for="roll_no_{{$row_index}}_{{$roll->id}}"  style="font-size:18px;">{{$roll->roll_no}}-{{number_format($roll->loose_quantity, 2)}}</label>
						<input type="hidden" name="products[{{$row_index}}][roll_data][{{$loose_index}}][type]" value="loose">
						<input type="hidden" name="products[{{$row_index}}][roll_data][{{$loose_index}}][roll_id]" value="{{$roll->id}}">
						<input type="hidden" name="products[{{$row_index}}][roll_data][{{$loose_index}}][roll_no]" value="{{$roll->roll_no}}">
						<input type="checkbox" name="products[{{$row_index}}][roll_data][{{$loose_index}}][weight]" id="roll_no_{{$row_index}}_{{$roll->id}}" class="checkbox" value="{{$roll->loose_quantity}}" min="0" max="{{$roll->loose_quantity}}" style="font-size:18px;height:20px !important;width:20px !important;">
                        <input type="text" name="products[{{$row_index}}][roll_data][{{$loose_index}}][take]" class="form-control roll_data_check" value="{{$roll->loose_quantity}}" min="0" max="{{$roll->loose_quantity}}" style="font-size:18px;height:35px !important;">
					</div>
				</div>
				@php
						$loose_index++;
					@endphp
				@endif
				@endforeach
			</div>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-default" id="modalClose">CLOSE</button>
		</div>
	</div>
</div>