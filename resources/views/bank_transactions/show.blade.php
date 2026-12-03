@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content">
    <div class="box box-solid">
        <div class="box-header">
        	<h2>Cash & Cheque In Hand - {{ $transaction->ref_no }}</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row invoice-info" style="font-size:18px;color: #000000;">
                <div class="col-sm-4 invoice-col">
                    <b>Ref No:</b> #{{$transaction->ref_no ?? ''}}<br/>
                    <b>Transaction Date:</b> {{ $transaction->transaction_date ?? '' }}<br/>
                    <b>Mode:</b> {{ $transaction->mode ?? '' }}<br/>
                </div>
                <div class="col-sm-4 invoice-col">
                    <b>Bank:</b> {{ $transaction->bank->account_name ?? '' }}<br/>
                    <b>Bank Code:</b> {{ $transaction->bank->account_no ?? '' }}<br/>
                    <b>Source:</b> CASH & CHEQUE IN HAND<br/>
                </div>
                <div class="col-sm-4 invoice-col">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <table class="table bg-gray" style="font-size:18px;color: #000000;">
                        <thead>
                            <tr  style="">
                                <th style="">#</th>
                                <th>Cheque No</th>
                                <th>Branch Name</th>
                                <th>Date</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->bankTransactionLines as $key => $line)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $transaction->mode == 'cash' ? $line->note : $line->cheque_no }}</td>
                                    <td>{{$line->branch_name ?? ''}}</td>
                                    <td >{{ $transaction->mode == 'cash' ? $line->paid_on : $line->cheque_due_date}}</td>
                                    <td >{{$line->amount ?? 0}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="text-align:right;">Total : </td>
                                <td>{{ number_format($transaction->bankTransactionLines->sum('amount'), 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection