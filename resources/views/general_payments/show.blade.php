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
                        <p style="font-size:16px;"><strong>Type:</strong> @if($payment->type == 'C') Casher @else Bank @endif</p>
                        @if($payment->mode == null)
                            <p style="font-size:16px;"><strong>Mode:</strong> Not specified</p>
                        @else
                            <p style="font-size:16px;"><strong>Mode:</strong> {{ $payment->mode == 'Q' ? 'Cheque' : 'Bank Transfer' }}</p>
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
                                        <td>{{ $line->type == 4 ? 'GL' : 'CR/DR' }}</td>
                                        <td>{{ $line->account->account_no ?? ' ' }} {{ $line->account->account_name ?? ' ' }}</td>
                                        <td>{{ $line->description }}(Cash & Cheque in Hand)</td>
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
                    @if($payment->type == 'B')
                    <div class="col-md-12">
                        @if($payment->mode == 'Q')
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
                                @foreach($payment->payments as $line)
                                <tr>
                                    <td>{{ $line->cheque_number }} {{ $line->bank_code }} {{ $line->branch_code}}</td>
                                    <td>{{ $line->bank_name }} {{ $line->branch_name }}</td>
                                    <td>{{ $line->cheque_due_date }}</td>
                                    <td>{{ $line->amount }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                        <table class="table table-bordered" style="font-size:16px;">
                            <thead>
                                <tr>
                                    <th>Account No.</th>
                                    <th>Bank</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payment->payments as $line)
                                <tr>
                                    <td>{{ $line->bank_account_number }}</td>
                                    <td>{{ $line->bank_name }} {{ $line->branch_name }}</td>
                                    <td>{{ $line->amount }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection