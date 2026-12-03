<tr data-id="{{$row_count}}">
    <td style="font-size:14px">
        <strong>
        {{ $product->code}}
        </strong>
        
        </td>
        <td style="font-size:14px">
        <strong>
        {{ $product->name}}
        </strong>
        
        </td>
            {!! Form::hidden('purchases[' . $row_count . '][product_id]', $product->id ); !!}

           
            {!! Form::hidden('purchases[' . $row_count . '][quantity]', number_format(1, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_quantity input_number mousetrap', 'required', 'id' => 'product_quantity_'.$row_count, 'data-msg-abs_digit' => __('lang_v1.decimal_value_not_allowed' )]); !!}
        <td>
            {!! Form::text('purchases[' . $row_count . '][retail_price]', number_format($product->retail_price, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number mousetrap', 'required']); !!}
        </td>
        <td>
            {!! Form::text('purchases[' . $row_count . '][wholesale_price]', number_format($product->wholesale_price, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number mousetrap', 'required']); !!}
        </td>
        <td>
            {!! Form::text('purchases[' . $row_count . '][purchase_rate]', number_format($product->purchase_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number mousetrap', 'required']); !!}
        </td>
        <td>
            {!! Form::text('purchases[' . $row_count . '][min_rate]', number_format($product->min_rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number mousetrap', 'required']); !!}
        </td>
        <td>
            <div style="display:flex">
            <i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
        <?php $row_count++ ;?>
    </tr>

<input type="hidden" id="row_count" value="{{ $row_count }}">