<tr data-id="{{$row_count}}" class="product_row" data-row_index="{{$row_count}}" id="{{'tr'.$product->product_id}}" style="font-size:18px;">
        <td>
        <span class="text-link text-info"><strong>{{ $product->product_name}}</strong></span>
        @if($product->is_pack == 'Y')
        {!! Form::text('products[' . $row_count . '][pack_qty]',
            number_format(0, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
        @endif
        <textarea class="form-control" rows="4" name="products[{{$row_count}}][note]"></textarea>
        </td>
        
        <td>
            {!! Form::hidden('products[' . $row_count . '][product_id]', $product->product_id ); !!}
            <div class="input-group input-number">
            <input type="text" id="pos_quantity" class="form-control pos_quantity input_number mousetrap valid" value="1" name="products[{{$row_count}}][quantity]" style="height:40px;font-size:18px">
        </div>
        </td>
        <td>
        {!! Form::select('products[' . $row_count . '][unit_id]',$units, $product->unit_id,  ['class' => 'form-control', 'placeholder'=>'Select Unit','id'=>'unit_id', 'style'=>"height:40px;font-size:18px"]); !!}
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

