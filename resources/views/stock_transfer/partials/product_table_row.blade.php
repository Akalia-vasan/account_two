<tr class="product_row">
    <td>
        {{$product->product_actual_name}}
        <br/>
        {{$product->sub_sku}}
    </td>
    <td>
        {{-- If edit then transaction sell lines will be present --}}
        @if(!empty($product->transaction_sell_lines_id))
            <input type="hidden" name="products[{{$row_index}}][transaction_sell_lines_id]" class="form-control" value="{{$product->transaction_sell_lines_id}}">
        @endif

        <input type="hidden" name="products[{{$row_index}}][product_id]" class="form-control product_id" value="{{$product->product_id}}">

        
        @if(empty($product->quantity_ordered))
            @php
                $product->quantity_ordered = 1;
            $max_quantity =  App\Models\ProductStock::where('product_id', $product->product_id)->where('store_id', $product->store_id)->first();
			$max_qty_rule = isset($max_quantity) ? $max_quantity->qty_available: 0;
			$max_qty_msg = __('validation.custom-messages.quantity_not_available', ['qty'=> $max_qty_rule  ]);
		
            @endphp
        @endif
        <input type="text" max="{{$max_qty_rule}}" class="form-control product_quantity input_number" value="{{$product->quantity_ordered}}" name="products[{{$row_index}}][quantity]" 
          style="height:50px;font-size:18px">

          <div class="modal fade {{$product->is_weight == 'Y' ? 'show' : ''}} row_roll_data_model" id="row_roll_data_model_{{$row_index}}" tabindex="-1" role="dialog">
			@include('stock_transfer.partials.row_roll_data_model', ['row_index' => $row_index, 'product' => $product, 'location_id' => $location_id])
		</div>
        
    </td>
    <td>
                {!! Form::select('products[' . $row_index . '][unit_id]', $units, $product->unit_id, ['class' => 'form-control', 'placeholder' => 'Select Unit', 'required', 'style'=>"height:50px;font-size:18px"]); !!}
        </td>
    <td>
        <input type="hidden" name="products[{{$row_index}}][unit_price]" class="form-control product_unit_price input_number" value="{{number_format($product->default_sell_price, 2)}}">
        <span style="text-align:right" class="display_currency">{{number_format($product->default_sell_price, 2)}}</span>
    </td>
    <td>
        <input type="hidden"  name="products[{{$row_index}}][price]" class="form-control product_line_total" value="{{number_format($product->quantity_ordered*$product->default_sell_price, 2)}}">
        <span class="product_line_total display_currency" style="text-align:right">{{number_format($product->quantity_ordered*$product->default_sell_price, 2)}}</span>
    </td>
    <td class="text-center">
        <i class="fa fa-trash remove_product_row cursor-pointer" aria-hidden="true"></i>
    </td>
</tr>