@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    {!! Form::open(['url' => action('TransferApprovalController@store'), 'class' => '', 'method' => 'post', 'id' => 'doc_add_form' , 'files' => true]) !!}
    <input type="hidden" name="transaction_id" value="{{$stock_detail->id}}">
    <div class="box box-solid"    style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="background:black;color:skyblue;">
            Stock Transfer - {{$stock_detail->invoice_no}}
            </h2>
            <div style="display:block">
            </div>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                    <b>Ref No:</b> #{{ $stock_detail->invoice_no }}<br/>
                    <b>Date:</b> {{ $stock_detail->transaction_date }}<br/>
                    <b>Total Amount:</b> <span class="display_currency" data-currency_symbol="true">{{ $stock_detail->final_total }}</span><br/>
                </div>
                <div class="col-sm-4 invoice-col">
                    
                </div>
                <div class="col-sm-4 invoice-col">
                    <b>Location:</b> {{ $stock_detail->store->name ?? '' }}<br/>
                    <b>From:</b>  {{ isset($to) ? $to->store->name : '' }}<br/>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <table class="table">
                    <thead>
                        <tr  style="">
                        <th style="">#</th>
                        <th style="">@lang('Code')</th>
                        <th style="">@lang('Description')</th>
                        <th style="">@lang('Qty')</th>
                        <th style="">@lang('Unit')</th>
                        <th style="">@lang('Rate')</th>
                        <th style="">@lang('Amount')</th>
                        </tr>
                    </thead>
                    @php 
                        $total_before_tax = 0.00;
                    @endphp
                    @foreach($stock_detail->sell_lines as $purchase_line)
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $purchase_line->product->code }}
                        </td>
                        <td>
                            {{ $purchase_line->product->name }}
                        </td>
                        <td>{{ $purchase_line->quantity }}</td>
                        
                        <td>{{ $purchase_line->unit->code ?? '' }}</td>
                        <td><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->unit_price,2) }}</span></td>
                        <td><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->line_total, 2) }}</span></td>
                        </tr>
                    @endforeach
                    </table>
                </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12 col-xs-12">
                </div>
                <div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="table-responsive">
                        <table class="table">
                        <tr>
                            <th>@lang('Grand Total'): </th>
                            <td></td>
                            <td><span class="display_currency pull-right">{{ number_format($stock_detail->final_total,2) }}</span></td>
                        </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-sm-6">
                    @if($stock_detail->status !== 'received')
                    <div class="form-group">
                        {!! Form::label('doc', __('Document') . ':') !!}
                        {!! Form::file('doc', []); !!}
                    </div>
                    @endif
                </div>
            </div>
         
            @if($to->status !== 'received')
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-lg btn-primary pull-right">Accept</button>
                </div>
            </div>
            @endif
        </div>
    </div>
    {!! Form::close() !!}
</section>
@endsection
@section('javascript')
    <script>
$(document).on('click', 'button.print-invoice', function (e) {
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