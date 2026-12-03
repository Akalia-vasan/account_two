<?php $row_count = 0; ?>
@foreach($purchase->lines_of_purchase as $purchase_line)
@php 
$product = $purchase_line->product;
@endphp
<tr data-id="{{$row_count}}">
        <td style="font-size:14px">
        <strong>{{$purchase_line->product->name}} <br>
        {{ $purchase_line->product->code}}
        </strong>
        @if($purchase_line->product->is_pack == 'Y')
        {!! Form::text('purchases[' . $row_count . '][pack_qty]',
            number_format($purchase_line->pack_qty, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
        @endif
        </td>
        <!-- <td>
            {!! Form::text('purchases[' . $row_count . '][umo]',null, ['class' => 'form-control purchase_umo']); !!}
        </td>
        <td>
            {!! Form::text('purchases[' . $row_count . '][width]',null, ['class' => 'form-control purchase_width']); !!}
        </td> -->
        <td>
            {!! Form::hidden('purchases[' . $row_count . '][product_id]', $purchase_line->product_id ); !!}

            {!! Form::hidden('purchases[' . $row_count . '][purchase_line_id]', $purchase_line->id ); !!}
            {!! Form::text('purchases[' . $row_count . '][quantity]', number_format($purchase_line->quantity, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_quantity input_number mousetrap', 'required', 'id' => 'product_quantity_'.$row_count, 'data-msg-abs_digit' => __('lang_v1.decimal_value_not_allowed' )]); !!}
        </td>
        <td>
                {!! Form::select('purchases[' . $row_count . '][unit_id]', $units, $purchase_line->unit_id, ['class' => 'form-control', 'placeholder' => 'Select Unit', 'required']); !!}
        </td>
        <td>
        {!! Form::select('purchases[' . $row_count . '][store_id]',$stores, $purchase_line->store_id,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'required']); !!}
        </td>
        <!-- <td> -->
            {!! Form::hidden('purchases[' . $row_count . '][rate]',number_format($purchase_line->rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_cost input_number']); !!}
        <!-- </td> -->
        <!-- <td> -->
            {!! Form::hidden('purchases[' . $row_count . '][exchange_rate]',$purchase_line->exchange_rate, ['class' => 'form-control input-sm purchase_exchange_rate input_number']); !!}
        <!-- </td> -->
        <!-- <td>
            @if($product->is_size  == 'Y')
            <div style="display:flex">
                <input type="text" name="purchases[{{$row_count}}][size]" class="form-control">
                <input type="text" name="purchases[{{$row_count}}][gage]" class="form-control">
            </div>
            @endif
        </td> -->
        <!-- <td>
            @if($product->is_vat  == 'Y')
            <input type="hidden" class="purchase_product_unit_tax" name="purchases[{{$row_count}}][tax_amount]" value=0>
            <select class="form-control purchase_line_tax_id" name="purchases[{{$row_count}}][tax_id]" id="line-tax-input">
                <option value="">Select</option>
                @foreach($taxes as $tax)
                    <option value="{{$tax->id}}" data-tax_amount="{{$tax->tax_amount}}">{{$tax->name}}</option>
                @endforeach
            </select>
            @endif
        </td> -->
        <!-- <td> -->
            <!-- <span class="row_subtotal">{{$purchase_line->amount}}</span> -->
            <input type="hidden" class="row_subtotal_hidden" name="purchases[{{$row_count}}][line_total]" value="{{$purchase_line->amount}}">
        <!-- </td> -->
        <td>
            <div style="display:flex">
            <i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
        <?php $row_count++ ;?>
    </tr>
    @endforeach
    <input type="hidden" id="row_count" value="{{ $row_count }}">