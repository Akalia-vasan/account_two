<div class="row">
	<input type="hidden" class="payment_row_index" value="{{ $row_index}}">
	<div class="col-md-6">
		<div class="form-group">
			{!! Form::label("amount_$row_index" ,__('Amount') . ':*') !!}
			{!! Form::text("payment[$row_index][amount]", 0, ['class' => 'form-control payment-amount input_number', 'required', 'id' => "amount_$row_index", 'placeholder' => __('Amount'), 'style' => 'height:40px;font-size:18px;']); !!}
		</div>
	</div>
	<div class="col-md-6">
		<div class="form-group">
			{!! Form::label("method_$row_index" , __('Method') . ':*') !!}
			{!! Form::select("payment[$row_index][method]", $payment_types, $payment_line['method'], ['class' => 'form-control col-md-12 payment_types_dropdown', 'id' => "method_$row_index", 'style' => 'height:40px;font-size:18px;']); !!}
			
		</div>
	</div>
	<div class="clearfix"></div>
    @include('sale.partial.payment_type_details')
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label("note_$row_index", __('Narration') . ':') !!}
			{!! Form::textarea("payment[$row_index][note]", $payment_line['note'], ['class' => 'form-control', 'rows' => 3, 'id' => "note_$row_index"]); !!}
		</div>
	</div>
</div>