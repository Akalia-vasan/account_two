@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Payment & Deposit Report</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div style=" display:flex;position: absolute;margin-left: 195px;margin-top: 28px;z-index:9;">
                          
                    </div>
            <div class="category-table" style="position: relative;padding: 15px;">
                <div class="table-responsive">
                    <table width="100%"  class="table display nowrap table-bordered" id="stock_report_table">
                        <thead>
                            <tr>
                                <th width="10%">Date</th>
                                <th width="10%">Ref No</th>
                                <th width="20%">Account No</th>
                                <th width="10%">Account Name</th>
                                <th width="10%">Narration</th>
                                <th width="10%">Mode</th>
                                <th width="10%">Debit</th>
                                <th width="10%">Credit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('Y-m-d') }}</td>
                                    <td>{{ $transaction->bankTransaction->ref_no }}</td>
                                    <td>{{ $transaction->bankTransaction->bank->code ?? '' }}</td>
                                    <td>{{ $transaction->bankTransaction->bank->name ?? '' }}</td>
                                    <td>{{ $transaction->cheque_no }}</td>
                                    <td>{{ $transaction->mode ?? '' }}</td>
                                    @if($transaction->mode == 'D')
                                        <td>{{ number_format($transaction->amount, 2) }}</td>
                                        <td></td>
                                    @else
                                        <td></td>
                                        <td>{{ number_format($transaction->amount, 2) }}</td>
                                    @endif
                                </tr>
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('Y-m-d') }}</td>
                                    <td>{{ $transaction->bankTransaction->ref_no }}</td>
                                    <td>{{ $transaction->bankTransaction->bank->code ?? '' }}</td>
                                    <td>Cash & cheque in hand </td>
                                    <td>Cheque Deposit..... </td>
                                    <td>{{ $transaction->mode ?? '' }}</td>
                                    @if($transaction->mode == 'D')
                                        <td></td>
                                        <td>{{ number_format($transaction->amount, 2) }}</td>
                                    @else
                                        <td>{{ number_format($transaction->amount, 2) }}</td>
                                        <td></td>
                                    @endif
                                </tr>
                            @endforeach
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
           
    </script>
@endsection