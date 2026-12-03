@extends('layouts.app')

@section('content')
<style>
        @media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 0.2mm;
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
    
    <div class="box box-solid"    style="padding:20px;">
        <div class="container" style="padding:5px;">
            <div class="row gutters">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="card" style="border:none;">
                        <div class="card-body p-0">
                            <div class="row gutters" style="padding: 0.5rem">
                                <table width="100%">
                                    <tr>
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                        
                                    </td>
                                    </tr>
                                    <tr>
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                      <br>
                                    </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="">
                                <div class="">
                                    
                                    <div class="bill-row" style="margin-top:10px;">
                                        <div class="" style="width:80% !important;">
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:20px" colspan="2">Company : <span style="font-size:20px;color:black;">J T LANKA (PVT) LTD</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:20px" colspan="2">Address: <span style="font-size:20px;color:black;">No.243,Main Street Colombo 11, Sri Lanka</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:20px" colspan="2"><span style="font-size:20px;color:black;"></span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:20px" colspan="2">Telephone No: <span style="font-size:20px;color:black;">0112328571</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="" style="width:20% !important;">
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                <tr style="border: none;">
                                                    <td rowspan="4"   style="border: none;font-size:20px"><br><br><br><br></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <div class="bill-row"   style="margin-top:22px;">
                                        <table class="customer-table"  width="100%" style="border-collapse: collapse;">
                                            <tr style="border: none;background-color: #FFEA00 !important;print-color-adjust: exact;-webkit-print-color-adjust: exact;">
                                                <td  style="border: none;font-size:25px;text-align:center;" colspan="2">CREDIT NOTE</td>
                                            </tr> 
                                        </table>
                                    </div>
                                    <div class="bill-row"   style="margin-top:22px;">
                                        <div class="" style="width:100% !important;">
                                            @php 
                                            $old_transaction = App\Models\Transaction::find($transaction->parent_id);
                                            @endphp
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;">
                                                <tr style="border: 0.5px dotted #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="2"><strong>Return/Credit From :</strong></td>
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:center;color: #B2BEB5;">Sales return</td>
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;"  colspan="2">{{$transaction->customer->account_name}}</td>
                                                </tr>
                                                <tr style="border: 0.5px dotted #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="3">Name : {{$transaction->customer->account_name}}</td>
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="2">Date : {{date('m/d/Y', strtotime($transaction->transaction_date))}}</td>
                                                </tr>
                                                <tr style="border: 0.5px dotted #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="3"></td>
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="2">Ref No. : {{$transaction->invoice_no}}</td>
                                                </tr>
                                                <tr style="border: 0.5px dotted #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="3">Address : {{$transaction->customer->address}}</td>
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="2">Credit No. : {{$transaction->cn_no}}</td>
                                                </tr>
                                                <tr style="border: 0.5px dotted #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="3">Contact : {{$transaction->customer->contact}}</td>
                                                    <td  style="border: 0.5px dotted #2d4edb;font-size:16px;text-align:left;" colspan="2">Invoice No : {{$old_transaction->invoice_no ?? ''}}</td>
                                                </tr>    
                                                
                                            </table>
                                        </div>

                                    </div>
                                    
                                </div>
                                <div class="invoice-body" style="margin-top: 1rem;">
                                    <div class="table-responsive" style="">
                                        <table class="custom-table" width="100%;">
                                            <thead>
                                                <tr style="font-size:1.5rem;
                                                    border: 1px solid #000; 
                                                    -webkit-border-radius: 30px!important;line-height:2">
                                                    <th width="10%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;">Code</th>
                                                    <th  width="50%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;
                                                    print-color-adjust: exact;">Description of Goods</th>
                                                    <th   width="5%" style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Quantity</th>
                                                    <th   width="8%"style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Unit Price</th>
                                                    <th   width="20%" style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Amount
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody style="border: 0.5px dotted  #2d4edb">
                                                @php 
                                                $total_before_tax = 0.00;
                                            @endphp
                                            @foreach($transaction->return_lines as $purchase_line)
                                                
                                                <tr style="line-height:2;font-size:16px;">
                                                    <td style="border: 0.5px dotted #2d4edb;padding-left: 4px;">{{ $purchase_line->product->code }}</td>
                                                    <td style="border: 0.5px dotted #2d4edb;padding-left: 4px;">
                                                        <strong>{{ $purchase_line->product->name }}</strong><br>
                                                        
                                                    </td>
                                                    <td style="border: 0.5px dotted #2d4edb;text-align:center;">{{ $purchase_line->quantity }}</td>
                                                    <td style="border: 0.5px dotted #2d4edb;text-align:center;">{{ number_format($purchase_line->unit_price, 2) }}</td>
                                                    <td style="border: 0.5px dotted  #2d4edb;padding-left: 4px;;text-align:right;">{{ number_format($purchase_line->quantity * $purchase_line->unit_price, 2) }}</td>
                                                </tr>
                                                </tr>
                                                @php 
                                                $total_before_tax += $purchase_line->quantity * $purchase_line->unit_price ;
                                                @endphp
                                            @endforeach
                                            @if($transaction->return_lines->count() < 9)
                                            @php
                                            $count = 7-$transaction->return_lines->count();

                                            @endphp
                                            @for($i=0;$i<$count;$i++)
                                                <tr style="line-height:2;font-size:16px;">
                                                    <td style="border: 0.5px dotted  #2d4edb;padding-left: 4px;"></td>
                                                    <td style="border: 0.5px dotted #2d4edb;padding-left: 4px;">
                                                        <strong></strong><br>
                                                        
                                                    </td>
                                                    <td style="border: 0.5px dotted  #2d4edb;text-align:center;"></td>
                                                    <td style="border: 0.5px dotted #2d4edb;text-align:center;"></td>
                                                    <td style="border: 0.5px dotted  #2d4edb;padding-left: 4px;;text-align:right;"></td>
                                                </tr>
                                                @endfor
                                                
                                            @endif
                                            
                                            </tbody>
                                            <tfoot>
                                               
                                            
                                                <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                    <td colspan="4" style="border: 0.5px dotted  #2d4edb;">Total Value of Supply:</td>
                                                    <td colspan="1" style="border: 0.5px dotted  #2d4edb;text-align:right;">{{  number_format($total_before_tax,2) }}</td>
                                                </tr>
                                              
                                                <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                    <td colspan="4" style="border: 0.5px dotted  #2d4edb;">Total Amount:</td>
                                                    <td colspan="1" style="border: 0.5px dotted  #2d4edb;text-align:right;">{{number_format($transaction->final_total,2) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
</br>
                                        @php
                                            $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
                                            @endphp
                                            <table class="customer-table" width="100%" style="border-collapse: collapse;border: 0.5px dotted  #2d4edb;">
                                                <tr style="color: #00008B;line-height:2;">
                                                        <td colspan="5" style="border: 0.5px dotted  #2d4edb;font-size:16px">Total Amount in words: <span style="font-size:15px;color:black;">{{strtoupper($formatter->format($transaction->final_total))}} ONLY </span></td>
                                                    </tr>
                                                    <tr style="color: #00008B;line-height:2;">
                                                        <td colspan="5" style="border: 0.5px dotted  #2d4edb;font-size:16px">Mode of Payment: <span style="font-size:15px;color:black;">CASH / BANK TRANSFER / CHEQUE</span></td>
                                                    </tr>
                                            </table>
                                    </div>
                                </div>
</br>
                                <div class="invoice-footer">
                                    <div class="row" style="display:flex;gap2px;position: relative;">
                                        <div class="col-md-4">
                                            <p style="text-align: center;">_____________</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Prepared By</p>
                                        </div> 
                                        <div class="col-md-4">
                                            <p style="text-align: center;">_____________</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Approved By</p>
                                        </div>    
                                        <div class="col-md-4">
                                            <p style="text-align: center;">_____________</p>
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