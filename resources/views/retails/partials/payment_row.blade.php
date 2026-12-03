<div class="">
	<div class="payment_row" style="background:black;color:skyblue;">
		@if($removable)
			<div class="box-header">
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-sm btn-danger remove_payment_row"><i class="fa fa-times fa-2x"></i></button>
              </div>
            </div>
        @endif
        @if(!empty($payment_line['id']))
        	{!! Form::hidden("payment[$row_index][payment_id]", $payment_line['id']); !!}
        @endif

		<div class="box-body" style="background:black;color:skyblue;">
			@include('retails.partials.payment_type_form')
		</div>
	</div>
</div>