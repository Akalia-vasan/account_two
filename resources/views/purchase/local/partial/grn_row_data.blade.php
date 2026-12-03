@foreach($sell_details as $pu_key => $line)
<tr data-id="{{$pu_key}}">
        <td style="font-size:14px">
        <strong>{{ $line->product->name}} <br>
        {{ $line->product->code}}
        </strong>
        @if($line->product->is_pack == 'Y')
        {!! Form::text('purchases[' . $pu_key . '][pack_qty]',
            number_format($line->pack_qty, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
        @endif
        </td>
        <!-- <td>
            {!! Form::text('purchases[' . $pu_key . '][umo]',null, ['class' => 'form-control purchase_umo']); !!}
        </td>
        <td>
            {!! Form::text('purchases[' . $pu_key . '][width]',null, ['class' => 'form-control purchase_width']); !!}
        </td> -->
        <td>
            {!! Form::hidden('purchases[' . $pu_key . '][product_id]', $line->product_id ); !!}

           {!! Form::hidden('purchases[' . $pu_key . '][purchase_line_id]', $line->id ); !!}
            {!! Form::text('purchases[' . $pu_key . '][quantity]', number_format( $line->quantity, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_quantity input_number mousetrap', 'required', 'id' => 'product_quantity_'.$pu_key, 'data-msg-abs_digit' => __('lang_v1.decimal_value_not_allowed' )]); !!}
        </td>
        <td>
                {!! Form::select('purchases[' . $pu_key . '][unit_id]', $units, $line->unit_id, ['class' => 'form-control', 'placeholder' => 'Select Unit', 'required', 'disabled']); !!}
        </td>
        <td>
            <input type="text" name="purchases[{{$pu_key}}][weight]" class="form-control input_number" value="{{$line->weight}}" placeholder="WEIGHT KG">
            <input type="text" name="purchases[{{$pu_key}}][width]" class="form-control input_number" placeholder="LENGTH METER" alue="{{$line->width}}">
        </td>
        <td>
        {!! Form::hidden('purchases[' . $pu_key . '][store_id]',$line->store_id, []); !!}
        {!! Form::select('purchases[' . $pu_key . '][store_id]',$stores, $line->store_id,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'required', 'disabled']); !!}
        </td>
        <td>
        {!! Form::hidden('purchases[' . $pu_key . '][rate_inc_tax]',$line->rate_inc_tax, ['class' => 'form-control input-sm purchase_unit_cost_after_tax input_number']); !!}
            {!! Form::hidden('purchases[' . $pu_key . '][rate]',number_format($line->rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_cost input_number']); !!}
            <span>{{number_format($line->rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
        </td>
        <td>
            <input type="text" class="form-control input-sm input_number purchase_product_unit_tax" name="purchases[{{$pu_key}}][tax_amount]" value="{{$line->tax_amount}}" disabled>
        </td>
        <td>
            <span class="row_subtotal">{{number_format($line->amount, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
            <input type="hidden" class="row_subtotal_hidden" name="purchases[{{$pu_key}}][line_total]" value="{{$line->amount}}">
        </td>
        <td>
            <div style="display:flex">
            <i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
        <?php $pu_key++ ;?>
    </tr>
@endforeach
<input type="hidden" id="row_count" value="{{ $pu_key }}">