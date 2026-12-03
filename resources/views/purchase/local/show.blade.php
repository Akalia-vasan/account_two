@extends('layouts.app')

@section('content')
<style>
        @media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 0.5mm;
    print-color-adjust: exact; 
    }
    body{margin-top:5px;
    color: #2e323c;
    background: #f5f6fa;
    position: relative;
    height: 100%;
    zoom:100%;
    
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
                                    <tr class="no-print">
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                        @can('sale.print')
                                        <div style="display:block">
                                            <button style="margin-left:80%" data-href="{{action('PurchaseController@printInvoice', $purchase->id)}}" class="btn btn-info print-invoice">PRINT</button>
                
                                        </div>
                                        @endcan
                                    </td>
                                    </tr>
                                    <tr>
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                        <span style="border: 2px solid #00008B; padding: 6px;">
                                        PURCHASE ORDER
                                    </span>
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
                                    <div class="bill-row">
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table" width="100%">
                                                <tr>
                                                <td colspan="2" style="margin-right:0px;width:29% !important;font-size:16px">Date Of Invoice : {{date('m/d/Y', strtotime($purchase->transaction_date))}}</td>
                                                </tr>
                                                
                                            </table>
                                        </div>
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table"  width="100%">
                                                <tr>
                                                <td  colspan="2">Invoice No. : {{$purchase->invoice_no}}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="bill-row" style="margin-top:10px;">
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Supplier’s TIN: <span style="font-size:15px;color:black;">{{$purchase->account->vat_no ? str_replace(' - 7000', "", $purchase->account->vat_no) : ''}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Supplier: <span style="font-size:15px;color:black;">{{$purchase->account->account_name}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:black;">{{$purchase->account->address}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:black;">{{$purchase->account->contact}}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Purchaser’s TIN: <span style="font-size:15px;color:black;">100875195</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Purchaser’s Name: <span style="font-size:15px;color:black;">J T LANKA (PVT) LTD</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:black;">No.243,Main Street, Colombo 11, Sri Lanka</td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:black;">0112328571</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="bill-row"   style="margin-top:22px;">
                                        <div class="" style="width:100% !important;">
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:16px" colspan="2">Additional Information if any:</td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:16pxcolor:black;" colspan="2">{{ isset($purchase->purchase_no) ? 'PO NO. :'. $purchase->purchase_no  : ''}}</td>
                                                </tr>
                                            </table>
                                        </div>

                                    </div>
                                    
                                </div>
                                <div class="invoice-body" style="margin-top: 1rem;">
                                    <!-- Row start -->
                                    <div class="row gutters">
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
                                                <tbody style="border: 1px solid #2d4edb">
                                                    @php 
                                                    $total_before_tax = 0.00;
                                                @endphp
                                                @foreach($purchase->lines_of_purchase as $purchase_line)
                                                    
                                                    <tr style="line-height:2;font-size:16px;">
                                                        <td style="border: 1px solid #2d4edb;padding-left: 4px;">{{ $purchase_line->product->code }}</td>
                                                        <td style="border: 1px solid #2d4edb;padding-left: 4px;">
                                                            <strong>{{ $purchase_line->product->name }}</strong><br>
                                                            
                                                        </td>
                                                        <td style="border: 1px solid #2d4edb;text-align:center;">{{ $purchase_line->quantity }}</td>
                                                        <td style="border: 1px solid #2d4edb;text-align:center;">{{ number_format($purchase_line->rate, 2) }}</td>
                                                        <td style="border: 1px solid #2d4edb;padding-left: 4px;;text-align:right;">{{ number_format($purchase_line->amount, 2) }}</td>
                                                    </tr>
                                                    </tr>
                                                    @php 
                                                    $total_before_tax += $purchase_line->amount;
                                                    @endphp
                                                @endforeach
                                                @if($purchase->lines_of_purchase->count() < 9)
                                                @php
                                                $count = 9-$purchase->lines_of_purchase->count();

                                                @endphp
                                                @for($i=0;$i<$count;$i++)
                                                    <tr style="line-height:2;font-size:16px;">
                                                        <td style="border: 1px solid #2d4edb;padding-left: 4px;"></td>
                                                        <td style="border: 1px solid #2d4edb;padding-left: 4px;">
                                                            <strong></strong><br>
                                                            
                                                        </td>
                                                        <td style="border: 1px solid #2d4edb;text-align:center;"></td>
                                                        <td style="border: 1px solid #2d4edb;text-align:center;"></td>
                                                        <td style="border: 1px solid #2d4edb;padding-left: 4px;;text-align:right;"></td>
                                                    </tr>
                                                    @endfor
                                                    
                                                @endif
                                                
                                                </tbody>
                                                <tfoot>
                                                    @php 
                                                $discount_amount =  0;
                                                if($purchase->discount_type == 'percentage')
                                                {
                                                    $discount_amount =  $total_before_tax * ($purchase->discount/100);
                                                }
                                                else
                                                {
                                                    $discount_amount = $purchase->discount;
                                                }
                                                $net_total =  $total_before_tax - $discount_amount;
                                                if($purchase->credit_type === 'V' && $purchase->vat_type == 'E')
                                                {
                                                    $tax_amount =  $purchase->tax_amount > 0 ? $net_total * ($purchase->tax_amount/100) : 0;
                                                }
                                                else
                                                {
                                                        $tax_amount = 0;
                                                }   
                                                if($purchase->credit_type === 'V' && $purchase->vat_type == 'E')
                                                {
                                                    $final_total = $purchase->final_total;
                                                }
                                                else
                                                    {
                                                        $final_total = $purchase->final_total;
                                                    }   
                                                @endphp
                                                
                                                    <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 1px solid #2d4edb;">Total Value of Supply:</td>
                                                        <td colspan="1" style="border: 1px solid #2d4edb;text-align:right;">{{  number_format( $total_before_tax,2) }}</td>
                                                    </tr>
                                                    <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 1px solid #2d4edb;">VAT Amount (Total Value of Supply @ 18%)</td>
                                                        <td colspan="1" style="border: 1px solid #2d4edb;text-align:right;;print-color-adjust: exact;-webkit-print-color-adjust: exact;">{{number_format($purchase->tax_amount,2) }}</td>
                                                    </tr>
                                                    <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 1px solid #2d4edb;">Total Amount :</td>
                                                        <td colspan="1" style="border: 1px solid #2d4edb;text-align:right;">{{number_format($final_total,2) }}</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <br>
                                            @php
                                            $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);

                                            @endphp
                                            <table class="customer-table" width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                <tr style="color: #00008B;line-height:2;">
                                                        <td colspan="5" style="border: 1px solid #2d4edb;font-size:16px">Total Amount in words: <span style="font-size:15px;color:black;">{{strtoupper($formatter->format($final_total))}} ONLY </span></td>
                                                    </tr>
                                                    <tr style="color: #00008B;line-height:2;">
                                                        <td colspan="5" style="border: 1px solid #2d4edb;font-size:16px">Mode of Payment: <span style="font-size:15px;color:black;">CASH / CHEQUE</span></td>
                                                    </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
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
        $(document).bind("keyup keydown", function(e){
    if(e.ctrlKey && e.keyCode == 80){
        return false;
    }
});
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