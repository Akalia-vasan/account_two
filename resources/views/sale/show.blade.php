@extends('layouts.app')

@section('content')
<style>
        @media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 0;
    }
   html, body {
      margin: 0 !important; 
      padding: 0 !important;
    }
    img {
    width: 300px; /* Expands the image to fill the printed page */
    max-width: 100%;
    height: auto; /* Maintains aspect ratio */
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
  border-radius: 10px;
}

table.customer-table-one {
  border-collapse: separate;
  border-spacing: 0;
  font-size:16px;
  font-weight:bold;
  color: #111111;
}
table.customer-table-one tr td {
  border-right: 1px solid #000000;
  border-bottom: 1px solid #000000;
  border-top: 1px solid #000000;
  border-left: 1px solid #000000;
  padding: 5px;
  color: #000000 !important;
  border-radius: 10px;
}
.watermark-container {
    position: relative;
    min-height: 100vh;
}

/* The Watermark Styling */
.watermark-container .watermark-text {
    position: absolute;
    top: 55%;
    left: 50%;
    transform: translate(-70%, -70%) rotate(-45deg);
    font-size: 15rem;
    color: rgba(0, 0, 0, 0.06); 
    font-weight: bold;
    z-index: 9999;
     opacity: 0.19;
    pointer-events: none; /* Allows clicks to go through the watermark */
    user-select: none;
    white-space: nowrap;
    text-align:center;
}

/* Normal screen view */
.invoice-footer {
    width: 100%;
    margin-top: 30px;
}

.signature-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    width: 100%;
    gap: 10px;
}

.signature-col {
    flex: 1;
    min-width: 0;
    text-align: center;
}

.signature-line {
    margin: 0 0 8px;
    color: #000;
    white-space: nowrap;
}

.signature-label {
    margin: 0;
    font-size: 16px;
    color: #00008B !important;
    text-align: center;
}

/* Print view */
@media print {
    .invoice-footer {
        display: block !important;
        width: 100% !important;
        margin-top: 30px !important;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .signature-row {
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
        width: 100% !important;
        gap: 10px !important;
    }

    .signature-col {
        display: block !important;
        flex: 1 1 0 !important;
        width: 33.333% !important;
        text-align: center !important;
    }

    .signature-line {
        margin-bottom: 8px !important;
        color: #000 !important;
        white-space: nowrap !important;
    }

    .signature-label {
        font-size: 16px !important;
        color: #00008B !important;
        text-align: center !important;
    }
}
</style>
<section class="content">
    
    <div class="box box-solid"    style="padding:5px;">
        <div class="" style="padding-left:12px;padding-right:2px;">
            <div class="box-body p-0" style="margin-top:2mm;">
                <div class="row" style="margin-top: -8px;">
                    <table width="100%">
                        <tr class="no-print">
                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                            @if($purchase->is_print == 0)
                            @can('sale.print')
                            <div style="display:block">
                                <button style="margin-left:80%" data-href="{{action('SellController@printInvoice', $purchase->id)}}" class="btn btn-info print-invoice">PRINT</button>
    
                            </div>
                            @endcan
                            @endif
                        </td>
                        </tr>
                        <tr>
                            <td style="text-align:center;font-weight: 500;color: #00008B !important;">
                                <span style="margin-left:20%;font-size: 4rem;border: 1px dotted #00008B; padding: 6px;border-radius: 10px;">
                            @if($purchase->credit_type === 'V')
                            TAX
                            @else
                            @endif
                            INVOICE
                        </span>
                            <img  class="pull-right" src="{{asset('img/lo_png.png')}}" alt="Description of the image" style="width: 178px; /* Limits maximum width on desktop */
                                            /* Maintains width proportions */
                                    height: 135px">
                                    
                        </td>
                        </tr>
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
                                    <td  colspan="2">@if($purchase->credit_type === 'V')
                                Tax
                                @endif Invoice No. : {{$purchase->invoice_no}}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="bill-row" style="margin-top:10px;">
                            <div class="" style="width:50% !important;">
                                <table class="customer-table"  width="100%" style="border: solid 1px #2d4edb;border-radius: 10px;">
                                    @if($purchase->credit_type === 'V')
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Supplier’s TIN: <span style="font-size:15px;color:black;">100875195</span></td>
                                    </tr>
                                    @endif
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Supplier: <span style="font-size:26px;color:black;">J T LANKA (PVT) LTD</span></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:black;">No.243,Main Street, Colombo 11, Sri Lanka</span></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:black;">0112328571</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="" style="width:50% !important;">
                                <table class="customer-table"  width="100%" style="border: solid 1px #2d4edb;border-radius: 10px;">
                                    @if($purchase->credit_type === 'V')
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Purchaser’s TIN: <span style="font-size:15px;color:black;">{{$purchase->customer->vat_no ? str_replace([' - 7000' , '-7000'], "", $purchase->customer->vat_no) : ''}}</span></td>
                                    </tr>
                                    @endif
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Purchaser’s Name: <span style="font-size:15px;color:black;">{{$purchase->customer->account_name}}</span></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:black;">{{$purchase->customer->address}}</td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2"></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:black;">{{$purchase->customer->contact}}</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="bill-row"  style="margin-top:18px;">
                            <div class="" style="width:50% !important;">
                                <table class="customer-table"  width="100%" style="border: solid 1px #2d4edb;border-radius: 10px;">
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16px" colspan="2">Date of Delivery: <span style="font-size:15px">{{$purchase->delivery_date ? date('m/d/Y', strtotime($purchase->delivery_date)) : '' }}</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="" style="width:50% !important;">
                                <table class="customer-table"  width="100%" style="border: solid 1px #2d4edb;border-radius: 10px;">
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16px" colspan="2">Place of Supply: <span style="font-size:15px">{{$purchase->deStore ? $purchase->deStore->name : '' }}</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        @php
                            $method = App\Models\TransactionPayment::where('transaction_id', $purchase->id)->first();
                        @endphp
                        <div class="bill-row"   style="margin-top:22px;">
                            <div class="" style="width:100% !important;">
                                <table class="customer-table"  width="100%" style="border: solid 1px #2d4edb;border-radius: 10px;">
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16px" colspan="2">Additional Information if any :  &nbsp;&nbsp;&nbsp;&nbsp; {{ isset($method->note) ? $method->note  : ''}}</td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16pxcolor:black;" colspan="2">{{ isset($purchase->po_no) ? 'PO NO. :'. $purchase->po_no  : ''}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    {{ isset($purchase->aod_no) ? '      AOD NO. :'. $purchase->aod_no : ''}}</td>
                                    </tr>
                                </table>
                            </div>

                        </div>
                        
                    </div>
                    <div class="invoice-body" style="margin-top: 1rem;">
                        <!-- Row start -->
                        <div class="">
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
                                    @foreach($purchase->sell_lines as $purchase_line)
                                        @php
                                        $unit_discount = ($purchase_line->discount /100) * $purchase_line->unit_price;
                                        $discount =  $unit_discount * $purchase_line->quantity;
                                        $unit = isset($purchase_line->unit_id) ? App\Models\Unit::find($purchase_line->unit_id) : null;
                                        @endphp
                                        
                                        <tr style="line-height:2;font-size:16px;">
                                            <td style="border: 1px solid #2d4edb;padding-left: 4px;">{{ $purchase_line->product->code }}</td>
                                            <td style="border: 1px solid #2d4edb;padding-left: 4px;">
                                                <strong>{{ $purchase_line->product->name }}</strong><br>
                                                
                                            </td>
                                            <td style="border: 1px solid #2d4edb;text-align:center;">{{ $purchase_line->quantity }}</td>
                                            <td style="border: 1px solid #2d4edb;text-align:center;">{{ number_format($purchase_line->unit_price, 2) }}</td>
                                            <td style="border: 1px solid #2d4edb;padding-left: 4px;;text-align:right;">{{ number_format($purchase_line->line_total, 2) }}</td>
                                        </tr>
                                        </tr>
                                        @php 
                                        $total_before_tax += $purchase_line->line_total;
                                        @endphp
                                    @endforeach
                                    @if($purchase->sell_lines->count() < 9)
                                    @php
                                    $count = 9-$purchase->sell_lines->count();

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
                                            <td colspan="1" style="border: 1px solid #2d4edb;text-align:right;"><strong>{{  number_format($purchase->tax_before_total,2) }}</strong></td>
                                        </tr>
                                        @if($purchase->credit_type === 'V')
                                        <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                            <td colspan="4" style="border: 1px solid #2d4edb;">VAT Amount (Total Value of Supply @ 18%)</td>
                                            <td colspan="1" style="border: 1px solid #2d4edb;text-align:right;;print-color-adjust: exact;-webkit-print-color-adjust: exact;"><strong>{{number_format($tax_amount,2) }}</strong></td>
                                        </tr>
                                        @endif
                                        <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                            <td colspan="4" style="border: 1px solid #2d4edb;">Total Amount  {{$purchase->credit_type === 'V' ? 'including VAT ' : ''}}:</td>
                                            <td colspan="1" style="border: 1px solid #2d4edb;text-align:right;"><strong>{{number_format($final_total,2) }}</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                @php
                                $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
                                $method = App\Models\TransactionPayment::where('transaction_id', $purchase->id)->first();

                                @endphp
                                <table class="customer-table" width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;border-radius: 10px;">
                                    <tr style="color: #00008B;line-height:2;">
                                            <td colspan="5" style="border: 1px solid #2d4edb;font-size:16px">Total Amount in words: <span style="font-size:15px;color:black;">{{strtoupper($formatter->format($final_total))}} ONLY </span></td>
                                        </tr>
                                        <tr style="color: #00008B;line-height:2;">
                                            <td colspan="5" style="border: 1px solid #2d4edb;font-size:16px">Mode of Payment: <span style="font-size:15px;color:black;">CASH / BANK TRANSFER / CHEQUE</span></td>
                                        </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    @if($purchase->credit_type === 'N')                               
                    </br></br>
                    @else
                    </br>
                    @endif
                    <div class="invoice-footer">
                        <div class="signature-row">
                            <div class="signature-col">
                                <p class="signature-line">________________</p>
                                <p class="signature-label">Prepared By</p>
                            </div>


                            <div class="signature-col">
                                <p class="signature-line">________________</p>
                                <p class="signature-label">Approved By</p>
                            </div>

                            <div class="signature-col">
                                <p class="signature-line">________________</p>
                                <p class="signature-label">Received By</p>
                            </div>
                        </div>


                    </div>

                </div>
            </div>
        </div>
    </div>
<section>
<section class="content div-hide watermark-container" style="background:black;display:none;">
    <div class="box box-solid"    style="padding:7px;">
        <div class="" style="padding-left:12px;padding-right:2px;margin-top:12px;"> 
            <div class="box-body p-0" style="margin-top:2mm;">
                <div class="row" style="margin-top: -8px;">
                    <table width="100%">
                        <tr class="no-print">
                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #000000 !important;">
                            @can('sale.print')
                            <div style="display:block">
                                <button style="margin-left:80%" data-href="{{action('SellController@printInvoice', $purchase->id)}}" class="btn btn-info print-invoice">PRINT</button>
    
                            </div>
                            @endcan
                        </td>
                        </tr>
                        <tr>
                            <td style="text-align:center;font-weight: 500;color: #000000 !important;">
                                <span style="margin-left:20%;font-size: 4rem;border: 1px dotted #000000; padding: 6px;border-radius: 10px;">
                            @if($purchase->credit_type === 'V')
                            TAX
                            @else
                            @endif
                            INVOICE
                        </span>
                            <img  class="pull-right" src="{{asset('img/black.png')}}" alt="Description of the image" style="width: 178px; /* Limits maximum width on desktop */
                                            /* Maintains width proportions */
                                    height: 135px;mix-blend-mode: screen;">
                                    
                        </td>
                        </tr>
                        <tr>
                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #000000 !important;">
                            
                        </td>
                        </tr>
                        <tr>
                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #000000 !important;">
                            <br>
                        </td>
                        </tr>
                    </table>
                </div>
                <div class="">
                    <div class="">
                        <div class="bill-row">
                            <div class="" style="width:50% !important;">
                                <table class="customer-table-one" width="100%">
                                    <tr>
                                    <td colspan="2" style="margin-right:0px;width:29% !important;font-size:16px">Date Of Invoice : {{date('m/d/Y', strtotime($purchase->transaction_date))}}</td>
                                    </tr>
                                    
                                </table>
                            </div>
                            <div class="" style="width:50% !important;">
                                <table class="customer-table-one"  width="100%">
                                    <tr>
                                    <td  colspan="2">@if($purchase->credit_type === 'V')
                                Tax
                                @endif Invoice No. : {{$purchase->invoice_no}}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="watermark-text">COPY</div>
                        <div class="bill-row" style="margin-top:10px;">
                            <div class="" style="width:50% !important;">
                                <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                    @if($purchase->credit_type === 'V')
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Supplier’s TIN: <span style="font-size:15px;color:#000000;">100875195</span></td>
                                    </tr>
                                    @endif
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Supplier: <span style="font-size:26px;color:#000000;">J T LANKA (PVT) LTD</span></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:#000000;">No.243,Main Street, Colombo 11, Sri Lanka</span></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:#000000;">0112328571</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="" style="width:50% !important;">
                                <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                    @if($purchase->credit_type === 'V')
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Purchaser’s TIN: <span style="font-size:15px;color:#000000;">{{$purchase->customer->vat_no ? str_replace([' - 7000' , '-7000'], "", $purchase->customer->vat_no) : ''}}</span></td>
                                    </tr>
                                    @endif
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Purchaser’s Name: <span style="font-size:15px;color:#000000;">{{$purchase->customer->account_name}}</span></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:#000000;">{{$purchase->customer->address}}</td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2"></td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:#000000;">{{$purchase->customer->contact}}</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="bill-row"  style="margin-top:18px;">
                            <div class="" style="width:50% !important;">
                                <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16px" colspan="2">Date of Delivery: <span style="font-size:15px">{{$purchase->delivery_date ?? '' }}</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="" style="width:50% !important;">
                                <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16px" colspan="2">Place of Supply: <span style="font-size:15px">{{$purchase->deStore ? $purchase->deStore->name : '' }}</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        @php
                            $method = App\Models\TransactionPayment::where('transaction_id', $purchase->id)->first();
                        @endphp
                        <div class="bill-row"   style="margin-top:22px;">
                            <div class="" style="width:100% !important;">
                                <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16px" colspan="2">Additional Information if any :  &nbsp;&nbsp;&nbsp;&nbsp; {{ isset($method->note) ? $method->note  : ''}}</td>
                                    </tr>
                                    <tr style="border: none;">
                                    <td  style="border: none;font-size:16pxcolor:#000000;" colspan="2">{{ isset($purchase->po_no) ? 'PO NO. :'. $purchase->po_no  : ''}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    {{ isset($purchase->aod_no) ? '      AOD NO. :'. $purchase->aod_no : ''}}</td>
                                    </tr>
                                </table>
                            </div>

                        </div>
                        
                    </div>
                    <div class="invoice-body" style="margin-top: 1rem;">
                        <!-- Row start -->
                        <div class="">
                            <div class="table-responsive" style="">
                                <table class="custom-table-one" width="100%;">
                                    <thead>
                                        <tr style="font-size:1.5rem;
                                            border: 0.5px solid #000000; 
                                            -webkit-border-radius: 30px!important;line-height:2">
                                            <th width="10%"  style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;">Code</th>
                                            <th  width="50%"  style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;
                                            print-color-adjust: exact;">Description of Goods</th>
                                            <th   width="5%" style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Quantity</th>
                                            <th   width="8%"style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Unit Price</th>
                                            <th   width="20%" style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Amount
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody style="border: 0.5px solid #000000">
                                        @php 
                                        $total_before_tax = 0.00;
                                    @endphp
                                    @foreach($purchase->sell_lines as $purchase_line)
                                        @php
                                        $unit_discount = ($purchase_line->discount /100) * $purchase_line->unit_price;
                                        $discount =  $unit_discount * $purchase_line->quantity;
                                        $unit = isset($purchase_line->unit_id) ? App\Models\Unit::find($purchase_line->unit_id) : null;
                                        @endphp
                                        
                                        <tr style="line-height:2;font-size:16px;">
                                            <td style="border: 0.5px solid #000000;padding-left: 4px;">{{ $purchase_line->product->code }}</td>
                                            <td style="border: 0.5px solid #000000;padding-left: 4px;">
                                                <strong>{{ $purchase_line->product->name }}</strong><br>
                                                
                                            </td>
                                            <td style="border: 0.5px solid #000000;text-align:center;">{{ $purchase_line->quantity }}</td>
                                            <td style="border: 0.5px solid #000000;text-align:center;">{{ number_format($purchase_line->unit_price, 2) }}</td>
                                            <td style="border: 0.5px solid #000000;padding-left: 4px;;text-align:right;">{{ number_format($purchase_line->line_total, 2) }}</td>
                                        </tr>
                                        </tr>
                                        @php 
                                        $total_before_tax += $purchase_line->line_total;
                                        @endphp
                                    @endforeach
                                    @if($purchase->sell_lines->count() < 9)
                                    @php
                                    if($purchase->credit_type === 'N')
                                    {
                                        $count = 10-$purchase->sell_lines->count();
                                    }
                                    else
                                    {
                                        $count = 9-$purchase->sell_lines->count();
                                    }
                                    

                                    @endphp
                                    @for($i=0;$i<$count;$i++)
                                        <tr style="line-height:2;font-size:16px;">
                                            <td style="border: 0.5px solid #000000;padding-left: 4px;"></td>
                                            <td style="border: 0.5px solid #000000;padding-left: 4px;">
                                                <strong></strong><br>
                                                
                                            </td>
                                            <td style="border: 0.5px solid #000000;text-align:center;"></td>
                                            <td style="border: 0.5px solid #000000;text-align:center;"></td>
                                            <td style="border: 0.5px solid #000000;padding-left: 4px;;text-align:right;"></td>
                                        </tr>
                                        @endfor
                                        
                                    @endif
                                    
                                    </tbody>
                                    <tfoot>
                                        @php
                                    
                                    $tax_amount_non =  $purchase->tax_amount > 0 ? $net_total * ($purchase->tax_amount/100) : 0;
                                        
                                    $final_total_Non = $purchase->final_total;
                                    $net_total_none =  $final_total_Non - $tax_amount_non;  
                                    @endphp
                                        @if($purchase->credit_type === 'V')
                                        <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                            <td colspan="4" style="border: 0.5px solid #000000;">Total Value of Supply:</td>
                                            <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{  number_format($purchase->tax_before_total,2) }}</strong></td>
                                        </tr>
                                        
                                        <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                            <td colspan="4" style="border: 1px solid #000000;">VAT Amount (Total Value of Supply @ 18%)</td>
                                            <td colspan="1" style="border: 1px solid #000000;text-align:right;;print-color-adjust: exact;-webkit-print-color-adjust: exact;"><strong>{{number_format($tax_amount_non,2) }}</strong></td>
                                        </tr>
                                        
                                        <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                            <td colspan="4" style="border: 0.5px solid #000000;">Total Amount  {{$purchase->credit_type === 'V' ? 'including VAT ' : ''}}:</td>
                                            <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{number_format($final_total_Non,2) }}</strong></td>
                                        </tr>
                                        @else
                                        <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                            <td colspan="4" style="border: 0.5px solid #000000;">Total Value of Supply:</td>
                                            <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{  number_format($final_total_Non,2) }}</strong></td>
                                        </tr>
                                        
                                        <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                            <td colspan="4" style="border: 0.5px solid #000000;">Total Amount  {{$purchase->credit_type === 'V' ? 'including VAT ' : ''}}:</td>
                                            <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{number_format($final_total_Non,2) }}</strong></td>
                                        </tr>
                                        @endif
                                    </tfoot>
                                </table>
                                <br>
                                @php
                                $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
                                $method = App\Models\TransactionPayment::where('transaction_id', $purchase->id)->first();

                                @endphp
                                <table class="customer-table-one" width="100%" style="border-collapse: collapse;border: solid 0.5px #000000;border-radius: 10px;">
                                    <tr style="color: #000000;line-height:2;">
                                            <td colspan="5" style="border: 0.5px solid #000000;font-size:16px">Total Amount in words: <span style="font-size:15px;color:black;">{{strtoupper($formatter->format($final_total))}} ONLY </span></td>
                                        </tr>
                                        <tr style="color: #00008B;line-height:2;">
                                            <td colspan="5" style="border: 0.5px solid #000000;font-size:16px">Mode of Payment: <span style="font-size:15px;color:black;">CASH / BANK TRANSFER / CHEQUE</span></td>
                                        </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    @if($purchase->credit_type === 'N')                               
                    </br>
                    @endif
                    <div class="invoice-footer"> 
                        <div class="signature-row"> 
                            <div class="signature-col"> 
                                <p class="signature-line">________________</p> 
                                <p class="signature-label">Prepared By</p> 
                            </div>

                            <div class="signature-col">
                                <p class="signature-line">________________</p>
                                <p class="signature-label">Approved By</p>
                            </div>

                            <div class="signature-col">
                                <p class="signature-line">________________</p>
                                <p class="signature-label">Received By</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
<section>
<section class="content div-hide  watermark-container" style="background:black;display:none;">
    <div class="box box-solid"    style="padding:7px;">
        <div class="" style="padding-left:12px;padding-right:2px;margin-top:12px;"> 
            <div class="row">
                <!-- <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12"> -->
                    <div class="card" style="border:none;">
                        <div class="card-body p-0" style="margin-top:2mm;">
                            <div class="row" style="margin-top: -8px;">
                                <table width="100%">
                                    <tr class="no-print">
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #000000 !important;">
                                        @can('sale.print')
                                        <div style="display:block">
                                            <button style="margin-left:80%" data-href="{{action('SellController@printInvoice', $purchase->id)}}" class="btn btn-info print-invoice">PRINT</button>
                
                                        </div>
                                        @endcan
                                    </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:center;font-weight: 500;color: #000000 !important;">
                                            <span style="margin-left:20%;font-size: 4rem;border: 1px dotted #000000; padding: 6px;border-radius: 10px;">
                                        @if($purchase->credit_type === 'V')
                                        TAX
                                        @else
                                        @endif
                                        INVOICE
                                    </span>
                                        <img  class="pull-right" src="{{asset('img/black.png')}}" alt="Description of the image" style="width: 178px; /* Limits maximum width on desktop */
                                                     /* Maintains width proportions */
                                                height: 135px;mix-blend-mode: screen;">
                                                
                                    </td>
                                    </tr>
                                    <tr>
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #000000 !important;">
                                        
                                    </td>
                                    </tr>
                                    <tr>
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #000000 !important;">
                                      <br>
                                    </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="watermark-text">A/C </br>Copy</div>
                            <div class="">
                                <div class="">
                                    <div class="bill-row">
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table-one" width="100%">
                                                <tr>
                                                <td colspan="2" style="margin-right:0px;width:29% !important;font-size:16px">Date Of Invoice : {{date('m/d/Y', strtotime($purchase->transaction_date))}}</td>
                                                </tr>
                                                
                                            </table>
                                        </div>
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table-one"  width="100%">
                                                <tr>
                                                <td  colspan="2">@if($purchase->credit_type === 'V')
                                            Tax
                                            @endif Invoice No. : {{$purchase->invoice_no}}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="bill-row" style="margin-top:10px;">
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                                @if($purchase->credit_type === 'V')
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Supplier’s TIN: <span style="font-size:15px;color:#000000;">100875195</span></td>
                                                </tr>
                                                @endif
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Supplier: <span style="font-size:26px;color:#000000;">J T LANKA (PVT) LTD</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:#000000;">No.243,Main Street, Colombo 11, Sri Lanka</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:#000000;">0112328571</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                                @if($purchase->credit_type === 'V')
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Purchaser’s TIN: <span style="font-size:15px;color:#000000;">{{$purchase->customer->vat_no ? str_replace([' - 7000' , '-7000'], "", $purchase->customer->vat_no) : ''}}</span></td>
                                                </tr>
                                                @endif
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Purchaser’s Name: <span style="font-size:15px;color:#000000;">{{$purchase->customer->account_name}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:#000000;">{{$purchase->customer->address}}</td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2"></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:#000000;">{{$purchase->customer->contact}}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="bill-row"  style="margin-top:18px;">
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:16px" colspan="2">Date of Delivery: <span style="font-size:15px">{{$purchase->delivery_date ?? '' }}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:16px" colspan="2">Place of Supply: <span style="font-size:15px">{{$purchase->deStore ? $purchase->deStore->name : '' }}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    @php
                                        $method = App\Models\TransactionPayment::where('transaction_id', $purchase->id)->first();
                                    @endphp
                                    
                                    <div class="bill-row"   style="margin-top:22px;">
                                        <div class="" style="width:100% !important;">
                                            <table class="customer-table-one"  width="100%" style="border: solid 0.5px #000000;border-radius: 10px;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:16px" colspan="2">Additional Information if any :  &nbsp;&nbsp;&nbsp;&nbsp; {{ isset($method->note) ? $method->note  : ''}}</td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:16pxcolor:#000000;" colspan="2">{{ isset($purchase->po_no) ? 'PO NO. :'. $purchase->po_no  : ''}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    {{ isset($purchase->aod_no) ? '      AOD NO. :'. $purchase->aod_no : ''}}</td>
                                                </tr>
                                            </table>
                                        </div>

                                    </div>
                                    
                                </div>
                                <div class="invoice-body" style="margin-top: 1rem;">
                                    <!-- Row start -->
                                    <div class="">
                                        <div class="table-responsive" style="">
                                            <table class="custom-table-one" width="100%;">
                                                <thead>
                                                    <tr style="font-size:1.5rem;
                                                        border: 0.5px solid #000000; 
                                                        -webkit-border-radius: 30px!important;line-height:2">
                                                        <th width="10%"  style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;">Code</th>
                                                        <th  width="50%"  style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;
                                                        print-color-adjust: exact;">Description of Goods</th>
                                                        <th   width="5%" style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Quantity</th>
                                                        <th   width="8%"style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Unit Price</th>
                                                        <th   width="20%" style="font-weight:bold;text-align:center;color: #000000 !important;border: 0.5px solid #000000;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Amount
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody style="border: 0.5px solid #000000">
                                                    @php 
                                                    $total_before_tax = 0.00;
                                                @endphp
                                                @foreach($purchase->sell_lines as $purchase_line)
                                                    @php
                                                    $unit_discount = ($purchase_line->discount /100) * $purchase_line->unit_price;
                                                    $discount =  $unit_discount * $purchase_line->quantity;
                                                    $unit = isset($purchase_line->unit_id) ? App\Models\Unit::find($purchase_line->unit_id) : null;
                                                    @endphp
                                                    
                                                    <tr style="line-height:2;font-size:16px;">
                                                        <td style="border: 0.5px solid #000000;padding-left: 4px;">{{ $purchase_line->product->code }}</td>
                                                        <td style="border: 0.5px solid #000000;padding-left: 4px;">
                                                            <strong>{{ $purchase_line->product->name }}</strong><br>
                                                            
                                                        </td>
                                                        <td style="border: 0.5px solid #000000;text-align:center;">{{ $purchase_line->quantity }}</td>
                                                        <td style="border: 0.5px solid #000000;text-align:center;">{{ number_format($purchase_line->unit_price, 2) }}</td>
                                                        <td style="border: 0.5px solid #000000;padding-left: 4px;;text-align:right;">{{ number_format($purchase_line->line_total, 2) }}</td>
                                                    </tr>
                                                    </tr>
                                                    @php 
                                                    $total_before_tax += $purchase_line->line_total;
                                                    @endphp
                                                @endforeach
                                                @if($purchase->sell_lines->count() < 9)
                                                @php
                                                if($purchase->credit_type === 'N'){
                                                    $count = 8-$purchase->sell_lines->count();
                                                }
                                                else
                                                    {
                                                        $count = 7-$purchase->sell_lines->count();
                                                    }

                                                
                                                @endphp
                                                @for($i=0;$i<$count;$i++)
                                                    <tr style="line-height:2;font-size:16px;">
                                                        <td style="border: 0.5px solid #000000;padding-left: 4px;"></td>
                                                        <td style="border: 0.5px solid #000000;padding-left: 4px;">
                                                            <strong></strong><br>
                                                            
                                                        </td>
                                                        <td style="border: 0.5px solid #000000;text-align:center;"></td>
                                                        <td style="border: 0.5px solid #000000;text-align:center;"></td>
                                                        <td style="border: 0.5px solid #000000;padding-left: 4px;;text-align:right;"></td>
                                                    </tr>
                                                    @endfor
                                                    
                                                @endif
                                                
                                                </tbody>
                                                <tfoot>
                                                    @php
                                                $net_total_none_2 =  $purchase->final_total * (100/118);  
                                                $tax_amount_non_2 =  $purchase->final_total - $net_total_none_2;
                                                   
                                                $final_total_Non = $purchase->final_total;
                                                
                                                @endphp
                                                    @if($purchase->credit_type === 'V')
                                                    <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 0.5px solid #000000;">Total Value of Supply:</td>
                                                        <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{  number_format($purchase->tax_before_total,2) }}</strong></td>
                                                    </tr>
                                                    
                                                    <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 1px solid #000000;">VAT Amount (Total Value of Supply @ 18%)</td>
                                                        <td colspan="1" style="border: 1px solid #000000;text-align:right;;print-color-adjust: exact;-webkit-print-color-adjust: exact;"><strong>{{number_format($tax_amount_non,2) }}</strong></td>
                                                    </tr>
                                                   
                                                    <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 0.5px solid #000000;">Total Amount  {{$purchase->credit_type === 'V' ? 'including VAT ' : ''}}:</td>
                                                        <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{number_format($final_total_Non,2) }}</strong></td>
                                                    </tr>
                                                    @else
                                                    <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 0.5px solid #000000;">Total Value of Supply:</td>
                                                        <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{  number_format($net_total_none_2,2) }}</strong></td>
                                                    </tr>
                                                    
                                                    <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 1px solid #000000;">VAT Amount (Total Value of Supply @ 18%)</td>
                                                        <td colspan="1" style="border: 1px solid #000000;text-align:right;;print-color-adjust: exact;-webkit-print-color-adjust: exact;"><strong>{{number_format($tax_amount_non_2,2) }}</strong></td>
                                                    </tr>
                                                   
                                                    <tr style="color: #000000;line-height:2;font-size:1.5rem">
                                                        <td colspan="4" style="border: 0.5px solid #000000;">Total Amount  {{$purchase->credit_type === 'V' ? 'including VAT ' : ''}}:</td>
                                                        <td colspan="1" style="border: 0.5px solid #000000;text-align:right;"><strong>{{number_format($final_total_Non,2) }}</strong></td>
                                                    </tr>
                                                    @endif
                                                </tfoot>
                                            </table>
                                            <br>
                                            @php
                                            $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
                                            $method = App\Models\TransactionPayment::where('transaction_id', $purchase->id)->first();

                                            @endphp
                                            <table class="customer-table-one" width="100%" style="border-collapse: collapse;border: solid 0.5px #000000;border-radius: 10px;">
                                                <tr style="color: #000000;line-height:2;">
                                                        <td colspan="5" style="border: 0.5px solid #000000;font-size:16px">Total Amount in words: <span style="font-size:15px;color:black;">{{strtoupper($formatter->format($final_total))}} ONLY </span></td>
                                                    </tr>
                                                    <tr style="color: #00008B;line-height:2;">
                                                        <td colspan="5" style="border: 0.5px solid #000000;font-size:16px">Mode of Payment: <span style="font-size:15px;color:black;">CASH / BANK TRANSFER / CHEQUE</span></td>
                                                    </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @if($purchase->credit_type === 'N')                               
                                </br>
                                @endif
                                <div class="invoice-footer"> 
                                    <div class="signature-row"> 
                                        <div class="signature-col"> 
                                            <p class="signature-line">________________</p> 
                                            <p class="signature-label">Prepared By</p> 
                                        </div>

                                        <div class="signature-col">
                                            <p class="signature-line">________________</p>
                                            <p class="signature-label">Approved By</p>
                                        </div>

                                        <div class="signature-col">
                                            <p class="signature-line">________________</p>
                                            <p class="signature-label">Received By</p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                <!-- </div> -->
            </div>
        </div>
    </div>
<section>   
@endsection
@section('javascript')
    <script>

$(document).on('click', 'button.print-invoice', function (e) {
		e.preventDefault();
        $('.div-hide').show();
		window.print();
        @php
        $purchase->is_print = 1;
        $purchase->save();
        @endphp
        $('.div-hide').hide();
	});     
    </script>
@endsection