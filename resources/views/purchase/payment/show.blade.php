@extends('layouts.app')

@section('content')
<style>
        @media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: -5mm;
    print-color-adjust: exact; 
    }
    body{margin-top:5px;
    color: #2e323c;
    background: #f5f6fa;
    position: relative;
    height: 100%;
    
    }
}
    .bill-row {
            display: flex;
            width: 100%;
            gap: 15px;
        }
    .force-break-before {
        page-break-before: always;
    }
.invoice-container {
    padding: 1rem;
}
.invoice-container .invoice-header .invoice-logo {
    margin: 0.8rem 0 0 0;
    display: inline-block;
    font-weight: 700;
    color: #2d4edb;
}
.invoice-container .invoice-header .invoice-logo img {
    max-width: 130px;
}
.invoice-container .invoice-header address {
    font-size: 0.8rem;
    color: #9fa8b9;
    margin: 0;
}
.invoice-container .invoice-details {
    margin: 1rem 0 0 0;
    padding: 1rem;
    line-height: 180%;
    background: #f5f6fa;
}
.invoice-container .invoice-details .invoice-num {
    text-align: right;
    font-size: 0.8rem;
}
.invoice-container .invoice-body {
    padding: 1rem 0 0 0;
}
.invoice-container .invoice-footer {
    text-align: center;
    font-size: 0.7rem;
    margin: 5px 0 0 0;
}

.invoice-status {
    text-align: center;
    padding: 1rem;
    background: #ffffff;
    -webkit-border-radius: 4px;
    -moz-border-radius: 4px;
    border-radius: 4px;
    margin-bottom: 1rem;
}
.invoice-status h2.status {
    margin: 0 0 0.8rem 0;
}
.invoice-status h5.status-title {
    margin: 0 0 0.8rem 0;
    color: #9fa8b9;
}
.invoice-status p.status-type {
    margin: 0.5rem 0 0 0;
    padding: 0;
    line-height: 150%;
}
.invoice-status i {
    font-size: 0.25rem;
    margin: 0 0 1rem 0;
    display: inline-block;
    padding: 1rem;
    background: #f5f6fa;
    -webkit-border-radius: 50px;
    -moz-border-radius: 50px;
    border-radius: 50px;
}
.invoice-status .badge {
    text-transform: uppercase;
}



.custom-table > tbody td {
}


.card {
    background: #ffffff;
    -webkit-border-radius: 5px;
    -moz-border-radius: 5px;
    border-radius: 5px;
    border: 0;
    margin-bottom: 1rem;
}

.text-success {
    color: #00bb42 !important;
}

.text-muted {
    color: #9fa8b9 !important;
}

.custom-actions-btns {
    margin: auto;
    display: flex;
    justify-content: flex-end;
}

.custom-actions-btns .btn {
    margin: .3rem 0 .3rem .3rem;
}

table.customer-table {
  border-collapse: separate;
  border-spacing: 0;
  font-size:16px;
  font-weight:bold;
  color: #00008B;
}
table.customer-table tr td {
  border-right: 1px solid #2d4edb;
  border-bottom: 1px solid #2d4edb;
  border-top: 1px solid #2d4edb;
  border-left: 1px solid #2d4edb;
  padding: 5px;
  color: #00008B !important;
}

</style>
<section class="content" style="background:black">
    
    <div class="box box-solid" >
        <div class="container">
            <div class="row gutters">
                <table>
                    <tr class="">
                        <td colspan="4" style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                            <p style="font-size:2.5rem;">JT Lanka (Pvt) Ltd</p>
                            <p>No-243, Main Street, Colombo 11.</p>
                            <p>Tel: +94 11 234 5826</p>
                        </td>
                    </tr>
                </table>
                <div class="{{$return->count() > 0 ? 'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6' : 'col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12'}}">
                    <div class="card" style="border:none;">
                        <div class="card-body p-0">
                            <div class="row gutters" style="padding: 0.5rem">
                                <table width="100%" class="customer-table">
                                    <tr>
                                        <td style="width: 30%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            GRN: {{$transaction->grn_no}}
                                        <br>
                                        </td>
                                        <td style="width: 40%;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            Invoice No: {{$transaction->invoice_no}}
                                        <br>
                                        </td>
                                    </tr>
                                </table>
                                </br>
                                <table width="100%" class="customer-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 40%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Product</th>
                                            <th style="width: 20%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Quantity</th>
                                            <th style="width: 30%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Unit Price</th>
                                            <th style="width: 10%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                        @endphp
                                        @foreach($transaction->lines_of_purchase as $key => $line)
                                            <tr data-id="{{$line->id}}" >
                                                <td style="font-size:14px;border: 1px dashed #2d4edb;">
                                                <strong>{{ $line->product->name}} <br>
                                                <!-- {{ $line->product->code}} -->
                                                </strong>
                                                </td>
                                                <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">
                                                    {{number_format($line->quantity, 2)}}
                                                </td>
                                                <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">
                                                    {{number_format($line->rate, 2)}}
                                                </td>
                                                
                                                <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">
                                                    {{number_format($line->amount, 2)}}
                                                </td>
                                                @php
                                                    $total_amount += $line->amount;
                                                @endphp
                                            </tr>  
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">Total Value of Supply</td>
                                            <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">{{number_format($total_amount, 2)}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">VAT Amount (Total Value of Supply @ 18%)</td>
                                            <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">{{number_format($transaction->tax_amount, 2)}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">Total Amount including VAT</td>
                                            <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">{{number_format($transaction->final_total, 2)}}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @if($return->count() > 0)
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
                    <div class="card" style="border:none;">
                        <div class="card-body p-0">
                            <div class="row gutters" style="padding: 0.5rem">
                                @foreach($return as $key => $return_transaction)
                                <table width="100%" class="customer-table">
                                    <tr>
                                        <td style="width: 30%;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            RTN No: {{$return_transaction->purchase_no}}
                                        <br>
                                        </td>
                                        <td style="width: 40%;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            Date: {{date('m/d/Y', strtotime($return_transaction->transaction_date))}}
                                        <br>
                                        </td>
                                    </tr>
                                </table>
                                </br>
                                <table width="100%" class="customer-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 40%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Product</th>
                                            <th style="width: 20%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Quantity</th>
                                            <th style="width: 30%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Unit Price</th>
                                            <th style="width: 10%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                        $total = 0;
                                        @endphp
                                        @foreach($return_transaction->lines_of_purchase_return as $key => $return_line)
                                            <tr data-id="{{$return_line->id}}" >
                                                <td style="font-size:14px;border: 1px dashed #2d4edb;">
                                                <strong>{{ $return_line->product->name}} <br>
                                                <!-- {{ $return_line->product->code}} -->
                                                </strong>
                                                </td>
                                                <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">
                                                    {{number_format($return_line->quantity, 2)}}
                                                </td>
                                                <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">
                                                    {{number_format($return_line->unit_price, 2)}}
                                                </td>
                                                
                                                <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">
                                                    {{number_format($return_line->unit_price * $return_line->quantity, 2)}}
                                                </td>
                                            </tr>
                                            @php
                                                $total += $return_line->unit_price * $return_line->quantity;
                                            @endphp
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">Total Value of Supply</td>
                                            <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">{{number_format($total, 2)}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">VAT Amount (Total Value of Supply @ 18%)</td>
                                            <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">{{number_format($return_transaction->tax_amount, 2)}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="text-align:right;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">Total Amount including VAT</td>
                                            <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border: 1px dashed #2d4edb;">{{number_format($return_transaction->final_total, 2)}}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                </br>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <table  class="customer-table" width="100%">
                        <tr>
                            <td style="border-top: 2px dashed #00008B;">Total Amount</td><td style="border-top: 2px dashed #00008B;">{{ number_format($output['final_total'],2)}}</td>
                            <td style="border-top: 2px dashed #00008B;">RTN AMt.</td><td style="border-top: 2px dashed #00008B;">{{ number_format($output['return_amount'], 2)}}</td>
                            <td style="border-top: 2px dashed #00008B;">Paid</td><td style="border-top: 2px dashed #00008B;">{{ number_format($output['total_paid'], 2)}}</td>
                            <td style="border-top: 2px dashed #00008B;">Due</td><td style="border-top: 2px dashed #00008B;">{{ number_format($output['due_amount'],2)}}</td>
                        </tr>
                    </table>
                </div>
                @if($transaction->payments()->where('id', '!=', $payment_detail->id)->count() > 0)
                </br>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <table  class="customer-table" width="100%">
                        <tr>
                            <td colspan="3">Payments</td>
                        </tr>    
                        @foreach($transaction->payments->where('id', '!=', $payment_detail->id) as $payment)
                        <tr>
                            <td style="border-top: 2px dashed #00008B;">Type : {{$payment->method}}</td>
                            <td style="border-top: 2px dashed #00008B;">Amount : {{ number_format($payment->amount, 2)}}</td>
                            <td style="border-top: 2px dashed #00008B;">Date : {{ date('m/d/Y', strtotime($payment->paid_on))}}</td>
                            
                        </tr>
                        @endforeach
                    </table>
                </div>
                @endif
                </br>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="card" style="border:none;">
                        <div class="card-body p-0">
                            <div class="row gutters" style="padding: 0.5rem">
                                <table width="100%">
                                    
                                    <tr>
                                    <td colspan="4" style="text-align:center;font-size: 2rem;font-weight: 500;color: #00008B !important;">
                                        <span style="padding: 6px;">
                                        Payment Voucher
                                    </span>
                                    </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;border-top: 2px dashed #00008B;">
                                            <span style="padding: 6px;">
                                            Payee GRN NO: {{$transaction->grn_no}}
                                        <br>
                                        </td>
                                        <td style="width: 40%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border-top: 2px dashed #00008B;">
                                            <span style="padding: 6px;">
                                           
                                        <br>
                                        </td>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;border-top: 2px dashed #00008B;">
                                            <span style="padding: 6px;">
                                           Voucher No: {{$payment_detail->id}}
                                        <br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            
                                        <br>
                                        </td>
                                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            
                                        <br>
                                        </td>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            Date: {{\Carbon\Carbon::parse($payment_detail->paid_on)->format('m/d/Y')}}
                                        <br>
                                        </td>

                                    </tr>
                                    <tr>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;border-bottom: 2px dashed #00008B;">
                                            <span style="padding: 6px;">
                                            Bank: {{$payment_detail->bank_name}}
                                        <br>
                                        </td>
                                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;border-bottom: 2px dashed #00008B;">
                                            <span style="padding: 6px;">
                                            
                                        <br>
                                        </td>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;border-bottom: 2px dashed #00008B;">
                                            <span style="padding: 6px;">
                                            @if($payment_detail->method == 'cheque')
                                            Cheque No: {{$payment_detail->cheque_number}}
                                            @elseif($payment_detail->method == 'cash')
                                            Type : CASH
                                            @elseif($payment_detail->method == 'bank_transfer')

                                            A/C No. : {{$payment_detail->bank_account_number}}
                                            @endif
                                        <br>
                                        </td>

                                    </tr>
                                    <tr style="line-height: 5rem;">
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            Invoice No: {{$transaction->invoice_no}}
                                        <br>
                                        </td>
                                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            
                                        <br>
                                        </td>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            {{number_format($payment_detail->amount, 2)}}
                                        <br>
                                        </td>

                                    </tr>
                                    <tr style="line-height: 5rem;">
                                        <td style="font-size: 2rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            Payee :   
                                            {{$transaction->account->account_name}}
                                        <br>
                                        </td>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            
                                        <br>
                                        </td>

                                    </tr>
                                    <tr style="line-height: 5rem;">
                                        <td style="font-size: 2rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                        <br>
                                        </td>
                                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            Total Amount
                                        <br>
                                        </td>
                                        <td style="font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                            {{number_format($payment_detail->amount, 2)}}
                                        <br>
                                        </td>

                                    </tr>
                                    @php
                                            $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);

                                            @endphp
                                    <tr style="line-height: 5rem;">
                                        <td colspan="3" style="font-size: 2rem;font-weight: 500;color: #00008B !important;">
                                            <span style="padding: 6px;">
                                                Amount in Words: {{strtoupper($formatter->format($payment_detail->amount))}} ONLY
                                        <br>
                                        </td>
                                        

                                    </tr>
                                </table>
                            </div>
                            <div class="invoice-footer">
                                    <div class="row" style="display:flex;gap2px;position: relative;">
                                        <div class="col-md-3">
                                            <p style="text-align: center;">__________</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Prepared By</p>
                                        </div> 
                                        <div class="col-md-3">
                                            <p style="text-align: center;">__________</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Checked By</p>
                                        </div> 
                                        <div class="col-md-3">
                                            <p style="text-align: center;">__________</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Approved By</p>
                                        </div>    
                                        <div class="col-md-3">
                                            <p style="text-align: center;">__________</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Received By</p>
                                        </div>
                                    </div>
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<section>    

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
				// 	$('#receipt_section').html(result.html_content);
					setTimeout(function () { window.print(); }, 1000);
				} else {
					toastr.error(result.msg);
				}
			}
		});
	});     
    </script>
@endsection