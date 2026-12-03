@extends('layouts.app')

@section('content')
<section class="content no-print" style="">
    <div class="box box-solid" style="">
            <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                    <div class="col-md-6">
                        <h2>General Payment Details</h2>
                        <p style="font-size:16px;"><strong>Ref No:</strong> {{ $payment->entity_id }}</p>
                        <p style="font-size:16px;"><strong>Date:</strong> {{ $payment->date }}</p>
                        <p style="font-size:16px;"><strong>Total Payment:</strong> {{ $payment->amount }}</p>
                    </div>
                    <div class="col-md-6">
                        <h2> </h2>
                        @if($payment->mode == null)
                            <p style="font-size:16px;"><strong>Mode:</strong> Not specified</p>
                        @else
                            <p style="font-size:16px;"><strong>Mode:</strong> {{ $payment->mode == 'cheque' ? 'Cheque' : 'Cash' }}</p>
                        @endif
                    </div>
                    </br>
                    <div class="col-md-12">
                        <h2>Payment Lines</h2>
                        <table class="table table-bordered" style="font-size:16px;">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Account</th>
                                    <th>Narration</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payment->lines as $line)
                                    <tr>
                                        <td>{{ $line->type }}</td>
                                        <td>{{ $line->account->account_no ?? ' ' }} {{ $line->account->account_name ?? ' ' }}</td>
                                        <td>{{ $line->description ?? ' ' }}</td>
                                        <td style="text-align: right;">{{ $line->amount }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                                    <td style="text-align: right;"><strong>{{ $payment->amount }}</strong></td>
                                </tr>
                                </tfoot>
                        </table>
                    </div>
                    <div class="col-md-12">
                        @if($payment->mode == 'cheque')
                        <table class="table table-bordered" style="font-size:16px;">
                            <thead>
                                <tr>
                                    <th>Cheque No</th>
                                    <th>Bank</th>
                                    <th>Posted date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payment->payments as $pay)
                                <tr>
                                    <td>{{ $pay->cheque_number }} {{ $pay->bank_code }} {{ $pay->branch_code}}</td>
                                    <td>{{ $pay->bank_name }} {{ $pay->branch_name }}</td>
                                    <td>{{ $pay->cheque_issued_date }}</td>
                                    <td>{{ $pay->amount }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection