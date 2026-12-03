<tr data-id="{{$row_count}}">
        <td style="font-size:14px">
        <strong>{{ $product->name}}
        </strong>
        </td>
        <td>
            {!! Form::hidden('purchases[' . $row_count . '][product_id]', $product->id ); !!}

           
            {!! Form::text('purchases[' . $row_count . '][quantity]', null, ['class' => 'form-control input-sm purchase_quantity input_number mousetrap next-input', 'required', 'id' => 'product_quantity_'.$row_count, 'data-msg-abs_digit' => __('lang_v1.decimal_value_not_allowed' )]); !!}
        </td>
        <td>
                {!! Form::select('purchases[' . $row_count . '][unit_id]', $units, $product->unit_id, ['class' => 'form-control', 'placeholder' => 'Select Unit', 'required']); !!}
        </td>
        {!! Form::hidden('purchases[' . $row_count . '][store_id]', 1,  ['class' => 'form-control next-input',  'id'=>'select-store', 'placeholder'=>'Select Store', 'required']); !!}
       
        <td>
        {!! Form::hidden('purchases[' . $row_count . '][rate_inc_tax]',$product->purchase_rate, ['class' => 'form-control input-sm purchase_unit_cost_after_tax input_number']); !!}
            {!! Form::text('purchases[' . $row_count . '][rate]',number_format($product->purchase_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_cost input_number next-input']); !!}
        </td>
        <td>
            <span class="row_subtotal">{{number_format($product->purchase_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
            <input type="hidden" class="row_subtotal_hidden" name="purchases[{{$row_count}}][line_total]" value="{{number_format($product->purchase_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}">
        </td>
        <td>
            <div style="display:flex">
            <i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i>
            </div>
        </td>
        <?php $row_count++ ;?>
    </tr>

<input type="hidden" id="row_count" value="{{ $row_count }}">