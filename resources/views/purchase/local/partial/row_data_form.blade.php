<tr data-id="{{$row_count}}" data-product="{{$product->id}}">
        <td style="font-size:14px">
        <strong>{{ $product->name}} <br>
        {{ $product->code}}
        </strong>
        @if($product->is_pack == 'Y')
        {!! Form::text('purchases[' . $row_count . '][pack_qty]',
            number_format(0, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
        @endif
        </td>
        <!-- <td>
            {!! Form::text('purchases[' . $row_count . '][umo]',null, ['class' => 'form-control purchase_umo']); !!}
        </td>
        <td>
            {!! Form::text('purchases[' . $row_count . '][width]',null, ['class' => 'form-control purchase_width']); !!}
        </td> -->
        <td>
            {!! Form::hidden('purchases[' . $row_count . '][product_id]', $product->id ); !!}

           
            {!! Form::text('purchases[' . $row_count . '][quantity]', null, ['class' => 'form-control input-sm purchase_quantity input_number mousetrap next-input', 'required', 'id' => 'product_quantity_'.$row_count, 'data-msg-abs_digit' => __('lang_v1.decimal_value_not_allowed' )]); !!}
        </td>
        <td style="display:{{$type == 'open' ? '' : 'none'}}">
            <input type="text" class="form-control input-sm input_number purchase_loose_quantity" name="purchases[{{$row_count}}][loose_quantity]" value="">
        </td>
        <td>
                {!! Form::select('purchases[' . $row_count . '][unit_id]', $units, $product->unit_id, ['class' => 'form-control', 'placeholder' => 'Select Unit', 'required']); !!}
        </td>
        <!-- <td>
            <input type="text" name="purchases[{{$row_count}}][weight]" class="form-control input_number" placeholder="WEIGHT KG">
            <input type="text" name="purchases[{{$row_count}}][width]" class="form-control input_number" placeholder="LENGTH METER">
        </td> -->
        <td>
        {!! Form::select('purchases[' . $row_count . '][store_id]',$stores, null,  ['class' => 'form-control next-input',  'id'=>'select-store', 'placeholder'=>'Select Store', 'required']); !!}
        </td>
        <td>
        {!! Form::hidden('purchases[' . $row_count . '][rate_inc_tax]',$product->purchase_rate, ['class' => 'form-control input-sm purchase_unit_cost_after_tax input_number']); !!}
            {!! Form::text('purchases[' . $row_count . '][rate]',number_format($product->purchase_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_cost input_number next-input']); !!}
        </td>
        <!-- <td>
            {!! Form::text('purchases[' . $row_count . '][exchange_rate]',1, ['class' => 'form-control input-sm purchase_exchange_rate input_number', 'disabled']); !!}
        </td> -->
        <!-- <td>
            @if($product->is_size  == 'Y')
            <div style="display:flex">
                <input type="text" name="purchases[{{$row_count}}][size]" class="form-control">
                <input type="text" name="purchases[{{$row_count}}][gage]" class="form-control">
            </div>
            @endif
        </td> -->
        <td style="display:{{$type != 'open' ? '' : 'none'}}">
            <input type="text" class="form-control input-sm input_number purchase_product_unit_tax" name="purchases[{{$row_count}}][tax_amount]" value="">
        </td>
        <td>
            <span class="row_subtotal">{{number_format($product->purchase_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
            <input type="hidden" class="row_subtotal_hidden" name="purchases[{{$row_count}}][line_total]" value="{{number_format($product->purchase_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}">
        </td>
        <td>
            <div style="display:flex">
                <i class="fa fa-eye-slash view_stock_adjustment" aria-hidden="true"  style="font-size:4rem;color:#a000ff;"></i>
            <i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
        <?php $row_count++ ;?>
    </tr>

<input type="hidden" id="row_count" value="{{ $row_count }}">