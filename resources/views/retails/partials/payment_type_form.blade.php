<div class=" payment_row">	
	<div class="">
		<input type="hidden" class="payment_row_index" value="{{ $row_index}}">
		<div style="align-items: center; gap: 20px;">
			<div class="form-group">
				{!! Form::label("amount_$row_index" ,__('Amount') . ':*') !!}
				{!! Form::text("payment[$row_index][amount]", $payment_line['amount'], ['class' => 'form-control payment-amount input_number', 'required', 'id' => "amount_$row_index", 'placeholder' => __('Amount'), 'style' => 'height:40px;font-size:18px;']); !!}
			</div>
		</div>
		<div style="align-items: center; gap: 20px;">
			<div class="form-group">
				{!! Form::label("method_$row_index" , __('Payment Method') . ':*') !!}
				{!! Form::select("payment[$row_index][method]", $payment_types, $payment_line['method'], ['class' => 'form-control col-md-12 payment_types_dropdown', 'id' => "method_$row_index",  'style' => 'height:40px;font-size:18px;']); !!}
			</div>
		</div>
	</div>
	<br>
	@include('sale.partial.payment_type_details')	
	<!-- <div class="grid grid-cols-1 gap-5">
		<div class="form-group">
			{!! Form::label("note_$row_index", __('Payment Remarks') . ':') !!}
			{!! Form::textarea("payment[$row_index][note]", $payment_line['note'], ['class' => 'form-control', 'rows' => 3, 'id' => "note_$row_index"]); !!}
		</div>
	</div> -->
	<div class="payment_details_div @if( $payment_line['method'] !== 'card' ) {{ 'hide' }} @endif" data-type="card" >
		<!-- <div class="col-md-12"> -->
			<div class="form-group">
				{!! Form::label("card_type_$row_index", __('Card Type')) !!}
				{!! Form::select("payment[$row_index][card_type]", ['visa' => 'Visa', 'master' => 'MasterCard', 'amex' => 'Amex', 'other' => 'Other'], $payment_line['card_type'],['class' => 'form-control', 'id' => "card_type_$row_index" ,  'style' => 'height:40px;font-size:18px;']); !!}
			</div>
		<!-- </div> -->
	</div>
</div>