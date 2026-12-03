
	<div class="grid grid-cols-1 gap-4">
		<div class="table-responsive">
			<table class="table table-condensed bg-gray">
				<tr>
					<th>@lang('Product')</th>
					<th>@lang('Qty')</th>
					<th>@lang('Unit_price')</th>
					<th>@lang('Subtotal')</th>
				</tr>
				@foreach( $stock_adjustment_details as $details )
					<tr>
						<td>
							{{ $details->product }} 
							
							( {{ $details->code }} )
						</td>
						<td>
							{{number_format($details->quantity,0)}}
						</td>
						<td>
							{{number_format($details->unit_price, 2)}}
						</td>
						<td>
							{{number_format($details->unit_price * $details->quantity, 2)}}
						</td>
					</tr>
				@endforeach
			</table>
		</div>
	</div>