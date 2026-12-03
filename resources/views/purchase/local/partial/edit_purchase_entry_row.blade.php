<table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
    <thead>
        <tr>
            <th>Des.</th>
            <!-- <th>UOM</th>
            <th>Width</th> -->
            <th>Qty</th>
            <th>Unit</th>
            <th>STR</th>
            <th>Rate</th>
            <!-- <th>Ex. Rate</th>
            <th>Size/Gage</th>
            <th>Tax</th> -->
            <th>Amount</th>
            <th><i class="fa fa-trash" aria-hidden="true"></i></th>
        </tr>
    </thead>
    <tbody>
        <?php $row_count = 0; ?>
        @php
            $productId = $purchase->lines_of_purchase->pluck('product_id')->toArray();
            $productIds = implode(',', $productId)
        @endphp
        {!! Form::hidden('exit_product_id', $productIds, ['id' => 'exit_product_id']); !!}
        {!! Form::hidden('exit_serial', null, ['id' => 'exit_serial']); !!}
        @foreach($purchase->lines_of_purchase as $purchase_line)
            <tr>
            {!! Form::hidden('purchases[' . $loop->index . '][purchase_line_id]',
                $purchase_line->id); !!}
                <td style="font-size:14px">
                <strong>{{ $purchase_line->product->name}} <br>
                {{ $purchase_line->product->code}}
                </strong>
                @if($purchase_line->product->is_pack == 'Y')
                {!! Form::text('purchases[' . $row_count . '][pack_qty]',
                    number_format($purchase_line->pack_qty, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm input_number', 'placeholder' => 'Pack Qty']); !!}
                @endif
                </td>
                <!-- <td>
                    {!! Form::text('purchases[' . $row_count . '][umo]',$purchase_line->umo, ['class' => 'form-control purchase_umo']); !!}
                </td>
                <td>
                    {!! Form::text('purchases[' . $row_count . '][width]',$purchase_line->width, ['class' => 'form-control purchase_width']); !!}
                </td> -->
                <td>
                    {!! Form::hidden('purchases[' . $row_count . '][product_id]', $purchase_line->product->id ); !!}

                
                    {!! Form::text('purchases[' . $row_count . '][quantity]', number_format($purchase_line->quantity, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_quantity input_number mousetrap', 'required', 'id' => 'product_quantity_'.$row_count, 'data-msg-abs_digit' => __('lang_v1.decimal_value_not_allowed' )]); !!}
                </td>
                <td>
                        {!! Form::select('purchases[' . $row_count . '][unit_id]', $units, $purchase_line->unit_id, ['class' => 'form-control', 'placeholder' => 'Select Unit', 'required']); !!}
                </td>
                <td>
                {!! Form::select('purchases[' . $row_count . '][store_id]',$stores, $purchase_line->store_id,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'required']); !!}
                </td>
                <td>
                    {!! Form::text('purchases[' . $row_count . '][rate]',number_format($purchase_line->rate, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm purchase_cost input_number']); !!}
                </td>
                <!-- <td>
                    {!! Form::text('purchases[' . $row_count . '][exchange_rate]',$purchase_line->exchange_rate, ['class' => 'form-control input-sm purchase_exchange_rate input_number', 'disabled']); !!}
                </td>
                <td>
                    @if($purchase_line->product->is_size  == 'Y')
                    <div style="display:flex">
                        <input type="text" name="purchases[{{$row_count}}][size]" class="form-control" value="{{$purchase_line->size}}">
                        <input type="text" name="purchases[{{$row_count}}][gage]" class="form-control" value="{{$purchase_line->gage}}">
                    </div>
                    @endif
                </td> -->
                <!-- <td>
                    @if($purchase_line->product->is_vat  == 'Y')
                    <input type="hidden" class="purchase_product_unit_tax" name="purchases[{{$row_count}}][tax_amount]" value="{{$purchase_line->tax_amount}}">
                    <select class="form-control purchase_line_tax_id" name="purchases[{{$row_count}}][tax_id]" id="line-tax-input">
                        <option value="">Select</option>
                        @foreach($taxes as $tax)
                            <option value="{{$tax->id}}" {{$purchase_line->tax_id ==$tax->id ? 'selected' : ''}} data-tax_amount="{{$tax->tax_amount}}">{{$tax->name}}</option>
                        @endforeach
                    </select>
                    @endif
                </td> -->
                <td>
                    <span class="row_subtotal">{{number_format($purchase_line->amount, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
                    <input type="hidden" class="row_subtotal_hidden" name="purchases[{{$row_count}}][line_total]" value="{{$purchase_line->amount}}">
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
            <?php $row_count = $loop->index + 1 ; ?>
        @endforeach
        <input type="hidden" id="row_count" value="{{ $row_count }}">
    </tbody>
</table>