@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"  style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2>Purchase - {{$purchase->invoice_no}}</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;background:black;color:skyblue;">
            <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                @lang('Account'):
                    <address>
                        <strong>{{ $purchase->account->account_name }} ({{ $purchase->account->account_no }})</strong>
                        <br>
                        <strong>{{ $purchase->account->address }}</strong>
                        <br>
                        <strong>{{ $purchase->account->contact }}</strong>
                        <br>
                        <strong>{{ $purchase->account->phone}}</strong>
                    </address>
                </div>
                <div class="col-sm-4 invoice-col">
                    <b>Purchase Order:</b> #{{ $purchase->old_purchase_no }}<br/>
                    <b>Ref No:</b> #{{ $purchase->purchase_no }}<br/>
                    <b>Date:</b> {{ $purchase->transaction_date }}<br/>
                </div>
                <div class="col-sm-4 invoice-col">
                    <b>Total Qty.:</b> {{ $purchase->total_qty }}<br/>
                    <b>Total Amount:</b> <span class="display_currency" data-currency_symbol="true">{{ $purchase->final_total }}</span><br/>
                    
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
                        <th style="">@lang('Store')</th>
                        <th style="">@lang('Qty')</th>
                        <th style="">@lang('Rate')</th>
                        <th style="">@lang('Amount')</th>
                        </tr>
                    </thead>
                    @php 
                        $total_before_tax = 0.00;
                    @endphp
                    @foreach($purchase->lines_of_purchase_return as $purchase_line)
                    @php
                    $line = App\Models\PurchaseLine::find($purchase_line->removed_purchase_line);
                    @endphp
                        <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $purchase_line->product->code }}
                        </td>
                        <td>
                            {{ $purchase_line->product->name }}
                        </td>
                        <td>{{$line->store->name}}</td>
                        <td>{{ $purchase_line->quantity }}</td>
                        <td><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->unit_price }}</span></td>
                        <td><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->quantity * $purchase_line->unit_price }}</span></td>
                        </tr>
                        @php 
                        $total_before_tax += $purchase_line->amount;
                        @endphp
                    @endforeach
                    </table>
                </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12 col-xs-12">
                    @php 
                    $discount_amount =  0;
                    if($purchase->discount_type == 'percentage')
                    {
                        $discount_amount =  $total_before_tax * ($purchase->discount_amount/100);
                    }
                    else
                    {
                        $discount_amount = $purchase->discount_amount;
                    }
                    
                    @endphp
                </div>
                <div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="table-responsive">
                        <table class="table">
                        
                        <tr>
                            <th>@lang('Grand Total'): </th>
                            <td></td>
                            <td><span class="display_currency pull-right" data-currency_symbol="true">{{ $purchase->final_total }}</span></td>
                        </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection