<div class="modal-dialog" role="document">
	<div class="modal-content">
		<div class="modal-header">
			<h4 class="modal-title" id="myModalLabel">{{$product->product_name}} - {{$product->sub_sku}}</h4>
		</div>
		<div class="modal-body">
			<div class="row">
				<div class="form-group col-xs-12">
					<label>@lang('Weight')</label>
						<input type="text" name="products[{{$row_count}}][weights]" class="form-control pos_weights_sum" value="">
				</div>
				
			</div>
		</div>
		<div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"   id="modalClose">Close</button>
		</div>
	</div>
</div>