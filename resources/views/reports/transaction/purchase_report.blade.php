@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:blue">
    <div class="box box-solid">
        <div class="box-header">
        	<h2>Purchase Entry Sequence Report</h2>
        </div>
        <div class="box-body"  style="margin-left:10px;margin-right:10px;">
            <div class="table-responsive">
                @foreach($purchases as $purchase)
                <table width="100%">
                    <thead>
                        <tr style="border-top:1px solid black">
                            <th>Entry No:</th>
                            <td>{{$purchase->id}}</td>
                            <th>Date:</th>
                            <td>{{date('Y-m-d', strtotime($purchase->transaction_date))}}</td>
                            <th>GRN No:</th>
                            <td>{{$purchase->invoice_no}}</td>
                            <th>Purchase Type:</th>
                            <td>{{$purchase->purchase_type}}</td>
                        </tr>
                        <tr style="border-bottom:1px solid black">
                            <th>Type:</th>
                            <td>{{$purchase->account_type}}</td>
                            <th>Account Code</td>
                            <td>{{$purchase->account->account_code}}</td>
                            <th>Account Name:</th>
                            <td>{{$purchase->account->account_name}}</td>
                        </tr>
                        <hr>
                        <tr style="border-bottom:1px solid black">
                            <th>Item Code</th>
                            <th>Description</th>
                            <th>qty</th>
                            <th>STR</th>
                            <th>Rate</th>
                            <th>Amount</th>
                        </tr>
                        @php 
                        $total_before_tax = 0.00;
                        @endphp
                        @foreach($purchase->lines_of_purchase as $purchase_line)
                        <tr style="border-bottom:1px dashed black">
                            <td>
                                {{ $purchase_line->product->code }}
                            </td>
                            <td>
                                {{ $purchase_line->product->name }}
                            </td>
                            <td>{{ $purchase_line->quantity }}</td>
                            
                            <td>{{ $purchase_line->store->name }}</td>
                            <td><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->rate }}</span></td>
                            <td><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->rate * $purchase_line->quantity }}</span></td>
                        </tr>
                        @php 
                        $total_before_tax += ($purchase_line->quantity * $purchase_line->rate);
                        @endphp
                        @endforeach
                    </thead>
                </table>
                <table class="table">
                        <tr style="border-bottom:double dashed black">
                            <td><span class="display_currency pull-right">{{ $total_before_tax }}</span></td>
                        </tr>
                </table>
                <br>
                @endforeach
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection