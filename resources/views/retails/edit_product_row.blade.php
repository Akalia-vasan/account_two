@foreach($transaction->sell_lines as $lKey => $line)
<tr data-id="{{$lKey}}" class="product_row" data-row_index="{{$lKey}}" id="{{'tr'.$line->product_id}}">
        
        <td>
        <strong style="font-size:18px;line-height:3px;">{{ substr($line->product->name, 0, 20)}}</strong>
        @if($line->product->is_pack == 'Y')
        {!! Form::text('products[' . $lKey . '][pack_qty]',
            number_format(0, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
        @endif
        </td>
        @php 
        $unit_price_inc_tax = $line->product->default_sell_price;
        @endphp

        <td>
            {!! Form::hidden('products[' . $lKey . '][product_id]', $line->product_id ); !!}
            {!! Form::hidden('products[' . $lKey . '][line_id]', $line->id ); !!}
            <div class="input-group input-number">
            <input type="text" id="pos_quantity" class="form-control pos_quantity input_number mousetrap valid" value="{{$line->quantity}}" name="products[{{$lKey}}][quantity]" style="height:50px;font-size:18px">
        </div>
        </td>
        <td>
        {!! Form::select('products[' . $lKey . '][unit_id]',$units, $line->unit_id,  ['class' => 'form-control', 'placeholder'=>'Select Unit', 'id' => 'unit_id', 'style'=>"height:50px;font-size:18px"]); !!}
        </td>
        <!-- <td> -->
        {!! Form::hidden('products[' . $lKey . '][store_id]',1,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'required']); !!}
        <!-- </td> -->
        <td>
        <input type="text" name="products[{{$lKey}}][unit_price]" class="form-control pos_unit_price input_number mousetrap" value="{{number_format($line->unit_price, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}" style="height:50px;font-size:18px">
            {!! Form::hidden('products[' . $lKey . '][rate]',number_format($line->unit_price, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm pos_unit_price_inc_tax input_number']); !!}
        </td>
        {!! Form::hidden("products[$lKey][line_discount_type]",'fixed' , ['class' => 'form-control row_discount_type']); !!}
        <td>    
        {!! Form::text("products[$lKey][line_discount_amount]", $line->discount, ['class' => 'form-control input_number row_discount_amount', 'style'=>"height:50px;font-size:18px"]); !!}
        </td>
        <td>
            <span class="display_currency pos_line_total_text" data-currency_symbol="true">{{$line->line_total}}</span>
            <input type="hidden" class="pos_line_total" name="products[{{$lKey}}][line_total]" value="{{$line->line_total}}">
        </td>
        <td>
            <div style="display:flex">
            <i class="fa fa-times pos_remove_row text-danger" title="Remove" style="cursor:pointer;" id="{{$line->product_id}}"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
    </tr>
@endforeach