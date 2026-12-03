<div class="payment_details_div @if( $payment_line['method'] !== 'card' ) {{ 'hide' }} @endif" data-type="card" >
	<div class="col-md-4">
		<div class="form-group">
			{!! Form::label("card_number", 'Card No') !!}
			{!! Form::text("card_number", null, ['class' => 'form-control', 'placeholder' => 'Card No']); !!}
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			{!! Form::label("card_holder_name", 'Card Holder Name') !!}
			{!! Form::text("card_holder_name", null, ['class' => 'form-control', 'placeholder' => 'Card Holder Name']); !!}
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			{!! Form::label("card_transaction_number",'Card Transaction Number') !!}
			{!! Form::text("card_transaction_number", null, ['class' => 'form-control', 'placeholder' => 'Card Transaction Number']); !!}
		</div>
	</div>
	<div class="clearfix"></div>
	<div class="col-md-3">
		<div class="form-group">
			{!! Form::label("card_type", 'Card Type') !!}<br>
			{!! Form::select("card_type", ['visa' => 'Visa', 'master' => 'MasterCard'], null,['class' => 'form-control select2']); !!}
		</div>
	</div>
	<div class="col-md-3">
		<div class="form-group">
			{!! Form::label("card_month", 'Month') !!}
			{!! Form::text("card_month", null, ['class' => 'form-control', 
			'placeholder' => 'Month' ]); !!}
		</div>
	</div>
	<div class="col-md-3">
		<div class="form-group">
			{!! Form::label("card_year", 'Year') !!}
			{!! Form::text("card_year", null, ['class' => 'form-control', 'placeholder' => 'Year' ]); !!}
		</div>
	</div>
	<div class="col-md-3">
		<div class="form-group">
			{!! Form::label("card_security",'Security Code') !!}
			{!! Form::text("card_security", null, ['class' => 'form-control', 'placeholder' => 'Security Code']); !!}
		</div>
	</div>
	<div class="clearfix"></div>
</div>
<div class="payment_details_div @if( $payment_line['method'] !== 'cheque' ) {{ 'hide' }} @endif" data-type="cheque" >
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label("cheque_number",'Cheque No') !!}
			{!! Form::text("cheque_number", null, ['class' => 'form-control', 'placeholder' => 'Check No']); !!}
		</div>
	</div>
</div>
<div class="payment_details_div @if( $payment_line['method'] !== 'bank_transfer' ) {{ 'hide' }} @endif" data-type="bank_transfer" >
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label("bank_account_number",'Bank Account No') !!}
			{!! Form::text( "bank_account_number", null, ['class' => 'form-control', 'placeholder' => 'Bank Account No']); !!}
		</div>
	</div>
</div>
<div class="payment_details_div @if( $payment_line['method'] !== 'custom_pay_1' ) {{ 'hide' }} @endif" data-type="custom_pay_1" >
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label("transaction_no_1", __('Transaction No')) !!}
			{!! Form::text("transaction_no_1", null, ['class' => 'form-control', 'placeholder' => __('Transaction No')]); !!}
		</div>
	</div>
</div>
<div class="payment_details_div @if( $payment_line['method'] !== 'custom_pay_2' ) {{ 'hide' }} @endif" data-type="custom_pay_2" >
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label("transaction_no_2", __('Transaction No')) !!}
			{!! Form::text("transaction_no_2", null, ['class' => 'form-control', 'placeholder' => __('Transaction No')]); !!}
		</div>
	</div>
</div>
<div class="payment_details_div @if( $payment_line['method'] !== 'custom_pay_3' ) {{ 'hide' }} @endif" data-type="custom_pay_3" >
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label("transaction_no_3", __('Transaction No')) !!}
			{!! Form::text("transaction_no_3", null, ['class' => 'form-control', 'placeholder' => __('Transaction No')]); !!}
		</div>
	</div>
</div>
<div class="payment_details_div @if( $payment_line['method'] !== 'credit' ) {{ 'hide' }} @endif" data-type="credit" >
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label("credit_date", 'Credit Date') !!}
			<div class="input-group">
				<span class="input-group-addon">
					<i class="fa fa-calendar"></i>
				</span>
				{!! Form::text("credit_date", date('Y-m-d'), ['class' => 'form-control', 'placeholder' => __('Credit Date'), 'id' => "credit_date"]); !!}
			</div>
		</div>
	</div>
</div>