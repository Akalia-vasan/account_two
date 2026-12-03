<tr data-id="{{$row_count}}" class="product_row" data-row_index="{{$row_count}}" id="{{'tr'.$product->product_id}}" style="font-size:18px;">
        <td>
        <span class="text-link text-info" data-toggle="modal" data-target="#editProductPriceModal_{{$row_count}}"><strong>{{ $product->product_name}}</strong></span>
        @if($product->is_pack == 'Y')
        {!! Form::text('products[' . $row_count . '][pack_qty]',
            number_format(0, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
        @endif
         <div class="modal fade {{$product->is_weight == 'Y' ? 'in' : ''}} edit_product_weight_model" id="edit_product_weight_model_{{$row_count}}" tabindex="-1" role="dialog" style="display:{{$product->is_weight == 'Y' ? 'block' : ''}};">
			@include('sale.partial.edit_product_weight_model', ['row_index' => $row_count, 'product' => $product])
		</div>
        </td>
        @php
        $customer = App\Models\ContactLedger::find($customer_id);
        $unit_price_inc_tax = 0;
        if(isset($customer) && $customer->vat_no)
        {
            $vat = $product->default_sell_price * (18/100);
            $unit_price_inc_tax = $product->default_sell_price - $vat;
        }
        else
            {
                $unit_price_inc_tax = $product->default_sell_price;
            }
        
        @endphp
        @php
			$max_qty_rule = $product->qty_available;
			$max_qty_msg = __('validation.custom-messages.quantity_not_available', ['qty'=> $product->formatted_qty_available  ]);
		@endphp

        <td>
            {!! Form::hidden('products[' . $row_count . '][customer_id]', $customer_id ); !!}
            {!! Form::hidden('products[' . $row_count . '][product_id]', $product->product_id ); !!}
            {!! Form::hidden('products[' . $row_count . '][is_weight]', $product->is_weight ); !!}
            <div class="input-group input-number">
            <input type="text" id="pos_quantity" class="form-control pos_quantity input_number mousetrap valid" value="1" name="products[{{$row_count}}][quantity]" style="height:40px;font-size:18px">
        </div>
        </td>
        <td>
        {!! Form::select('products[' . $row_count . '][unit_id]',$units, $product->unit_id,  ['class' => 'form-control', 'placeholder'=>'Select Unit','id'=>'unit_id', 'style'=>"height:40px;font-size:18px"]); !!}
        </td>
        <td>
        {!! Form::select('products[' . $row_count . '][store_id]',$stores, 1,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'id'=>'select_store_id', 'required', 'style'=>"height:40px;font-size:18px"]); !!}
        </td>
        <td>
        <input type="text" name="products[{{$row_count}}][unit_price]" class="form-control pos_unit_price input_number mousetrap" value="{{number_format($unit_price_inc_tax, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}" style="height:40px;font-size:18px;">
            {!! Form::hidden('products[' . $row_count . '][rate]',number_format($product->default_sell_price, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm pos_unit_price_inc_tax input_number']); !!}
        </td>
        {!! Form::hidden("products[$row_count][line_discount_type]",'percentage' , ['class' => 'form-control row_discount_type']); !!}
        <td>    
        {!! Form::text("products[$row_count][line_discount_amount]", 0, ['class' => 'form-control input_number row_discount_amount']); !!}
        </td>
        <td>
            <span class="display_currency pos_line_total_text" data-currency_symbol="true">{{$product->quantity_ordered*$unit_price_inc_tax}}</span>
            <input type="hidden" class="pos_line_total" name="products[{{$row_count}}][line_total]" value="{{$product->quantity_ordered*$unit_price_inc_tax}}">
            <input type="hidden" class="pos_line_exclu_total" name="products[{{$row_count}}][exclu_total]" value="{{$product->quantity_ordered*$product->default_sell_price}}">
        </td>
        <td>
            <div style="display:flex">
            <i class="fa fa-times pos_remove_row text-danger" title="Remove" style="cursor:pointer;" id="{{$product->product_id}}"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
        <?php $row_count++ ;?>
    </tr>

