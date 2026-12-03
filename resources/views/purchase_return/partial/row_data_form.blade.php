@foreach($transaction->lines_of_purchase as $key => $line)
@if($line->is_return == 0)
    <tr data-id="{{$line->id}}" >
        <td>
            <input type="checkbox" id="check-box" class="form-checkbox" value="{{$line->id}}"/>
        </td>
        <td style="font-size:14px">
        <strong>{{ $line->product->name}} <br>
        <!-- {{ $line->product->code}} -->
        </strong>
        @if($line->product->is_pack == 'Y')
        {!! Form::text('purchases[' . $key . '][pack_qty]',
            number_format($line->pack_qty, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
        @endif
        </td>
        <td>
            {!! Form::hidden('purchases[' . $key . '][product_id]', $line->product->id ); !!}

           
            {!! Form::text('purchases[' . $key . '][quantity]', number_format($line->quantity, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number mousetrap', 'required', 'id' => 'product_quantity_'.$key, 'readonly']); !!}
        </td>
        <td>
            {!! Form::hidden('purchases[' . $key . '][product_id]', $line->product->id ); !!}

           
            {!! Form::text('purchases[' . $key . '][rtn_quantity]', number_format($line->quantity, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_quantity input_number mousetrap', 'required', 'id' => 'product_quantity_'.$key, ]); !!}
        </td>
        <!-- <td> -->
                {!! Form::hidden('purchases[' . $key . '][unit_id]', $line->unit_id, ['class' => 'form-control', 'placeholder' => 'Select Unit', 'required',  'readonly']); !!}
        <!-- </td> -->
        <!-- <td> -->
        {!! Form::hidden('purchases[' . $key . '][store_id]',$line->store_id,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'required', 'readonly']); !!}
        <!-- </td> -->
        <td>
            {!! Form::text('purchases[' . $key . '][rate]',number_format($line->rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_cost input_number', 'readonly']); !!}
        </td>
        
        <td>
            <span class="row_subtotal">{{number_format($line->amount, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
            <input type="hidden" class="row_subtotal_hidden" name="purchases[{{$key}}][line_total]" value="{{$line->amount}}">
        </td>
    </tr>
@endif    
@endforeach
<input type="hidden" id="row_count" value="{{ $key }}">
