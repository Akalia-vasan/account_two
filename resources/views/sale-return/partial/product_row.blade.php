@php 
$permitted_users = auth()->user()->permitted_locations();
$sell_lines = $invoice->sell_lines;
if ($permitted_users != 'all') {
    $sell_lines->whereIn('store_id', $permitted_users);
}
@endphp
@foreach($sell_lines ?? [] as $line)
@php 
$return_line = 0;
if($line->is_deliver == 1)
{
    $return_line = App\Models\SaleReturnLine::where('transaction_id', $invoice->id)->where('status', 1)->sum('quantity');
}
$quantity = $line->quantity - $return_line;

@endphp
@if($quantity > 0)
<tr data-id="{{$line->id}}">
    <input type="hidden" name="purchases[{{$row_count}}][line_id]" value="{{$line->id}}">
    <td>
        <input type="checkbox" id="check-box" class="form-checkbox" value="{{$line->id}}"/>
    </td>
    <td>
        <strong>{{ $line->product->name ?? ''}}</strong>
    </td>
        {!! Form::hidden('purchases[' . $row_count . '][store_id]', $line->store_id ); !!}
    <td>
        {!! Form::hidden('purchases[' . $row_count . '][product_id]', $line->product->id ); !!}
        <span>{{$line->quantity}}</span>
    </td>
    <td>
        <input width="100%" type="number" name="purchases[{{$row_count}}][quantity]" value="{{number_format($quantity, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}" class="form-input input-sm purchase_quantity input_number mousetrap" required id="product_quantity_{{$row_count}}" min="1" max="{{$quantity}}" >
        <br>
        <span class="error error_1" style="display:none;margin-bottom: .375rem;">Quantity require greater than or equal 1</span>
        <span class="error error_2" style="display:none;margin-bottom: .375rem;">Quantity require less than or equal {{$quantity}}</span>
    </td>
    <!-- <td> -->
    {!! Form::hidden('purchases[' . $row_count . '][discount_type]',
        'percentage', ['class' => 'form-input input-sm product_discount_type input_number']); !!}
    {!! Form::text('purchases[' . $row_count . '][discount]',
        $line->discount, ['class' => 'form-input input-sm inline_discounts input_number']); !!}
        
    <!-- </td> -->
    <td>
        {!! Form::hidden('purchases[' . $row_count . '][purchase_price]',
        number_format($line->unit_price, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-input input-sm purchase_cost input_number']); !!}
        <span  class="display_currency">{{number_format($line->unit_price, 2, $currency_details->decimal_separator, $currency_details->thousand_separator)}}</span>
    </td>
    <td>
        <span class="row_subtotal">{{ $line->line_total }}</span>
        <input type="hidden" class="row_subtotal_hidden" name="purchases[{{$row_count}}][line_total]" value="{{ $line->line_total }}">
    </td>
    
    <?php $row_count++ ;?>
</tr>
@endif
@endforeach
<input type="hidden" id="row_count" value="{{ $row_count }}">