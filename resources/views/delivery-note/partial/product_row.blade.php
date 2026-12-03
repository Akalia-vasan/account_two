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
    $return_line = App\Models\DeliveryNoteLine::where('sale_line', $line->id)->where('status', 1)->sum('issue_quantity');
}
$quantity = $line->quantity - $return_line;

@endphp
@if($quantity > 0)
<tr data-id="{{$line->id}}" class="product_row">
    <input type="hidden" name="purchases[{{$row_count}}][line_id]" value="{{$line->id}}">
    <input type="hidden" name="purchases[{{$row_count}}][product_id]" value="{{$line->product_id}}">
    <td>
        <input type="checkbox" id="check-box" class="form-checkbox" value="{{$line->id}}"/>
    </td>
    <td>
        <strong>{{ $line->product->code ?? ''}}</strong>
    </td>
    <td>
        <strong>{{ $line->product->name ?? ''}}</strong>
    </td>
    <td>
        <span  class="">{{$line->store->name ?? ''}}</span>
    </td>
    @php
            $max_quantity =  App\Models\ProductStock::where('product_id', $line->product_id)->where('store_id', $line->store_id)->first();
			$max_qty_rule = isset($max_quantity) ? $max_quantity->qty_available: 0;
			$max_qty_msg = __('validation.custom-messages.quantity_not_available', ['qty'=> $max_qty_rule  ]);
		@endphp
    <td>
    <input type="hidden" class="delivery-quantity" name="purchases[{{$row_count}}][qty]" value="{{$quantity ?? 0}}">
        <span  class="">{{$line->quantity ?? 0}}</span>
    </td>
    <td>
    <input type="hidden" class="balance-quantity" name="purchases[{{$row_count}}][balance_qty]" value="{{$quantity ?? 0}}">
        <span  class="balance_quantity">{{$quantity ?? 0}}</span>
    </td>
    @php
    $qty_check = $max_qty_rule > $quantity ? $quantity : $max_qty_rule;
    @endphp
    <td>
    <input type="text" class="form-control input_number mousetrap issue-quantity" name="purchases[{{$row_count}}][issue_qty]" value="" min="0" max="{{$max_qty_rule > $quantity ? $quantity : $max_qty_rule}}">
    <span class="error error_1" style="display:none;">Quantity less than or equal {{$qty_check}}</span>
    </td>
    <?php $row_count++ ;?>
</tr>
@endif
@endforeach
<input type="hidden" id="row_count" value="{{ $row_count }}">