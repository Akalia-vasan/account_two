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


table.customer-table {
    font-family: 'Roboto', sans-serif;
  border-collapse: separate;
  border-spacing: 0;
  font-size:16px;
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
</style>
<section class="content" style="background:black;">
    
    <div class="box box-solid"    style="padding:5px;">
        <div class="" style="padding-left:2px;padding-right:2px;"> 
            <div class="row">
                <!-- <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12"> -->
                    <div class="card" style="border:none;">
                        <div class="card-body" style="margin-top:5mm;">
                            <div class="row" style="margin-top: -8px;">
                                <table width="100%">
                                    <tr class="no-print">
                                        <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                            @can('sale.print')
                                            <div style="display:block">
                                                <button style="margin-left:80%" data-href="{{action('SellController@printInvoice', $purchase->id)}}" class="btn btn-info print-invoice">PRINT</button>
                    
                                            </div>
                                            @endcan
                                        </td>
                                    </tr>
                                    <tr style="line-height:18px">
                                        <td style="width:30%;text-align:center;font-weight: 500;color: #00008B !important;">
                                            
                                        <img  class="pull-left" src="{{asset('img/lo_png.png')}}" alt="Description of the image" style="width: 178px; /* Limits maximum width on desktop */
                                                     /* Maintains width proportions */
                                                height: 115px">
                                                
                                                
                                        </td>
                                        <td style="width:40%;text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                        <span style="font-size: 3rem;border-radius: 10px;font-weight:bold;">
                                        Delivery Order
                                    </span></br></br>
                                    <span style="font-size:24px;color:black;border: 1px dotted #00008B; padding: 3px;border-radius: 10px;">AOD No: {{$purchase->aod_no}}</span>
                                    </td>
                                        <td style="width:30%;text-align:left;color: #00008B !important;">
                                            
                                            <p style="line-height:4px;font-size:19px;font-weight:bold">J T LANKA (PVT) LTD</p><br>
                                            <p style="line-height:4px;font-size:16px;">No.243,Main Street, Colombo 11</p><br>
                                            <p  style="line-height:4px;font-size:16px;">TP : 0112328571</p>   
                                                
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="">
                                <div class="">
                                    
                                    <div class="bill-row" style="margin-top:10px;">
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table"  width="100%" style="border: solid 2px #2d4edb;border-radius: 10px;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:20px" colspan="2">Customer: <span style="font-size:20px;color:black;">{{$purchase->customer->account_name}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:20px" colspan="2">Address: <span style="font-size:20px;color:black;">{{$purchase->customer->address}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:20px" colspan="2">Telephone No: <span style="font-size:20px;color:black;">{{$purchase->customer->contact}}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table"  width="100%" style="border: solid 2px #2d4edb;border-radius: 10px;">
                                                <tr style="border: none;line-height:19px;">
                                                <td  style="border: none;font-size:20px" colspan="2">PO No.: <span style="font-size:20px;color:black;">{{$purchase->po_no}}</span></td>
                                                </tr>
                                                <tr style="border: none;line-height:19px;">
                                                <td  style="border: none;font-size:20px" colspan="2">Vehicle No.: <span style="font-size:20px;color:black;">{{$purchase->vehicle_no ?? ''}}</td>
                                                </tr>
                                                <tr style="border: none;line-height:19px;">
                                                <td  style="border: none;font-size:20px" colspan="2">Date of Delivery: <span style="font-size:20px;color:black;">{{$purchase->delivery_date ? date('m/d/Y', strtotime($purchase->delivery_date)) : '' }}</span></td>
                                                </tr>
                                                <tr style="border: none;line-height:19px;">
                                                <td  style="border: none;font-size:20px" colspan="2">Place of Supply: <span style="font-size:20px;color:black;">{{$purchase->deStore ? $purchase->deStore->name : '' }}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="bill-row" style="margin-top:10px;">
                                        <p style="border: none;font-size:15px">Please receive the undermentioned goods & sign & return the attached receipt.</p>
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
                                                        <th width="10%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 2px solid #2d4edb;">Code</th>
                                                        <th  width="40%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 2px solid #2d4edb;
                                                        print-color-adjust: exact;">Description of Goods</th>
                                                        <th  width="20%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 2px solid #2d4edb;
                                                        print-color-adjust: exact;">Note</th>
                                                        <th   width="10%" style="font-weight:bold;text-align:center;color: #00008B !important;border: 2px solid #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Quantity</th>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody style="border: 2px solid #2d4edb">
                                                @foreach($purchase->sell_lines as $purchase_line)
                                                    <tr style="line-height:2;font-size:18px;">
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;padding-left: 4px;">{{ $purchase_line->product->code }}</td>
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;padding-left: 4px;">
                                                            {{ $purchase_line->product->name }}
                                                            
                                                        </td>
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;padding-left: 4px;">
                                                            {{$purchase_line->note}}
                                                            
                                                        </td>
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;text-align:center;">{{ $purchase_line->quantity }} {{ $purchase_line->unit->code }}</td>
                                                    </tr>
                                                    </tr>
                                                @endforeach
                                                @if($purchase->sell_lines->count() < 9)
                                                @php
                                                $count =  17-$purchase->sell_lines->count();

                                                @endphp
                                                @for($i=0;$i<$count;$i++)
                                                    <tr style="line-height:2;font-size:16px;">
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;padding-left: 4px;"></td>
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;padding-left: 4px;">
                                                            <strong></strong><br>
                                                            
                                                        </td>
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;padding-left: 4px;">
                                                            <strong></strong><br>
                                                            
                                                        </td>
                                                        <td style="border-right: 2px solid #2d4edb;border-left: 2px solid #2d4edb;text-align:center;"></td>
                                                    </tr>
                                                    @endfor
                                                    
                                                @endif
                                                
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="invoice-footer">
                                    <div class="bill-row" style="margin-top:10px;">
                                        <p style="border: none;font-size:15px">Received the above goods in good Condition</p>
                                    </div>
                                    <div class="row" style="display:flex;">
                                        <div class="col-md-6">
                                            <p style="text-align: center;">______</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Customer Signature</p>
                                        </div>   
                                        <div class="col-md-6">
                                            <p style="text-align: center;">______</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Approved By</p>
                                        </div>
                                    </div>
                                    <div class="row" style="display:flex;gap2px;position: relative;">
                                        <div class="col-md-6">
                                            <p style="text-align: center;">______</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Date</p>
                                        </div>    
                                        <div class="col-md-6">
                                            <p style="text-align: center;">______</p>
                                            <p style="font-size:16px;text-align: center;color: #00008B !important;">Issued By</p>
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
		window.print();
	});     
    </script>
@endsection