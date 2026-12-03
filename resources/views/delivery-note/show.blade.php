@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2>Delivery - {{$purchase->entry_no}}</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                @lang('Account'):
                    <address>
                        <strong>{{ $purchase->customer->account_name }} ({{ $purchase->customer->account_no }})</strong>
                        <br>
                        <strong>{{ $purchase->customer->address }}</strong>
                        <br>
                        <strong>{{ $purchase->customer->contact }}</strong>
                        <br>
                        <strong>{{ $purchase->customer->phone}}</strong>
                    </address>
                </div>
                <div class="col-sm-4 invoice-col">
                    <b>Ref No:</b> #{{$purchase->entry_no ?? ''}}<br/>
                    <b>Pur Order:</b> #{{ $purchase->purchase_order_no ?? ''}}<br/>
                    <b>AOD No:</b> {{ $purchase->m_aod_no ?? ''}}<br/>
                </div>
                <div class="col-sm-4 invoice-col">
                    <b>Invoice Date:</b> {{$old_invoice->transaction_date ?? ''}}<br/>
                    <b>Invoice No:</b> {{$old_invoice->entry_no ?? ''}}<br/>
                    <b>Issue Date:</b> {{ $purchase->transaction_date }}<br/>
                </div>
                <div class="col-sm-4 invoice-col">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <table class="table bg-gray">
                    <thead>
                        <tr  style="">
                        <th style="">#</th>
                        <th>Item Code</th>
						<th>Description</th>
						<th>Invoiced Qty</th>
						<th>Issue Qty</th>
						<th>Balance Qty</th>
                        </tr>
                    </thead>
                    @foreach($purchase->delivery_lines as $key => $line)
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $line->product->code ?? '' }}</td>
							<td>{{$line->product->name ?? ''}}</td>
							<td >{{$line->invoice_quantity ?? 0}}</td>
							<td >{{$line->issue_quantity ?? 0}}</td>
                            <td >{{$line->balance_quantity ?? 0}}</td>
                        </tr>
                    @endforeach
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection