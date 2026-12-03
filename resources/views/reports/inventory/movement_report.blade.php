@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Stock Movement Report</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div style=" display:flex;position: absolute;margin-left: 15px;margin-top: -19px;z-index:9;">
                <a data-href="{{action('InventoryReportController@printMovementReport', ['location' => request()->location])}}" class="btn btn-primary print-invoice" style="width:100px;height:30px;font-size:18px;">PRINT</a>
                
                    </div>
            <div class="category-table" style="position: relative;padding: 15px;">
                <div class="table-responsive">
                    <table width="100%"  class="table text-nowrap table-bordered" id="stock_report_table">
                        <thead>
                            <tr>
                                <th width="20%" rowspan="2">Product</th>
                                <th width="5%" rowspan="2">Unit</th>
                                <th width="7%" rowspan="2">Open Sto.</th>
                                <th width="7%" rowspan="2">Purchase</th>
                                <th width="7%" rowspan="2">Total Stock</th>
                                <th colspan="2" width="14%">Stock Transfer</th>
                                <th width="10%" rowspan="2">Sales</th>
                                <th width="10%" rowspan="2">Issue</th>
                                <th width="10%" rowspan="2">Pend</th>
                                <th width="10%" rowspan="2">Balance</th>
                            </tr>
                            <tr>
                                <th>IN</th>
                                <th>OUT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $store => $product)
                                <tr>
                                        <td colspan="11" style="background: #f0f0f0;font-weight: bold;">{{ $store }}</td>
                                    </tr>
                                @foreach($product as $group => $items)
                                    <tr>
                                        <td colspan="11" style="background: #e0e0e0;font-weight: bold;">Group : {{ $group }}</td>
                                    </tr>
                                    @foreach($items as $item)
                                    @php
                                    $image_url = isset($item->image) ? asset('storage/product_img/'.$item->image) : asset('img/default.png');
                                    @endphp
                                    <tr>
                                        <td>
                                            <div style="display:flex;gap:5px">
                                                <img src="{{$image_url}}" alt="image" style="width:100px;height:100px;">
                                                <p>
                                                <strong>{{ $item->product }}</strong><br>
                                                {{ $item->code }}
                                                </p>
                                            </div>
                                        </td>
                                        <td>{{ $item->unit }}</td>
                                        <td>{{ $item->open_stock > 0 ? number_format($item->open_stock, 0) : '' }}</td>
                                        <td>{{ $item->import_stock + $item->total_purchase_stock > 0 ? number_format($item->import_stock + $item->total_purchase_stock, 0) : ''}}</td>
                                        <td>{{ $item->total_balance_stock > 0 ? number_format($item->total_balance_stock, 0) : '' }}</td>
                                        <td>{{ $item->stock_in > 0 ? number_format($item->stock_in, 0) : ''}}</td>
                                        <td>{{ $item->stock_out > 0 ? number_format($item->stock_out, 0) : '' }}</td>
                                        <td>{{ $item->issue_stock > 0 ? number_format($item->issue_stock, 0) : '' }}</td>
                                        <td>{{ $item->deliver_stock  > 0 ? number_format($item->deliver_stock, 0) : ''}}</td>
                                        <td>{{ $item->pending_delivery_stock  > 0 ? number_format($item->pending_delivery_stock, 0) : ''}}</td>
                                        <td><strong>{{ $item->qty_available > 0 ? number_format($item->qty_available, 0) : '' }}</strong></td>
                                    </tr>
                                @endforeach
                                @endforeach

                            @endforeach
                        </tbody>    
                    </table>
                </div>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
    <script>
           $(document).on('click', 'a.print-invoice', function (e) {
		e.preventDefault();
		var href = $(this).data('href');

		$.ajax({
			method: "GET",
			url: href,
			dataType: "json",
			success: function (result) {

				if (result.html_content != '') {
					$('#receipt_section').html(result.html_content);
					setTimeout(function () { window.print(); }, 1000);
				} else {
					toastr.error(result.msg);
				}
			}
		});
	});     
    </script>
@endsection