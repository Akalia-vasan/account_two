@extends('layouts.app')

@section('content')
<style>
        @media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 0.5mm;
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact; 
    }
}
    body{
    color: #2e323c;
    background: #f5f6fa;
    position: relative;
    height: 100%;
    
}
    .invoice-container {
    padding: 1rem;
}
.invoice-container .invoice-header .invoice-logo {
    margin: 0.8rem 0 0 0;
    display: inline-block;
    font-size: 4rem;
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

@media (max-width: 767px) {
    .invoice-container {
        padding: 1rem;
    }
}


.custom-table {
    border: 1px solid #e0e3ec;
}
.custom-table thead {
    background: #007ae1;
}
.custom-table thead th {
    border: 0;
    color: #ffffff;
}
.custom-table > tbody tr:hover {
    background: #fafafa;
}
.custom-table > tbody tr:nth-of-type(even) {
    background-color: #ffffff;
}
.custom-table > tbody td {
    border: 1px solid #e6e9f0;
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
</style>
<section class="content" style="background:black">
    <div class="box box-solid"    style="background:black;color:skyblue;">
        <div class="box-header  no-print">
            
        	<h2 style="background:black;color:skyblue;">
            Quotation
            </h2>
           @can("quotation.print")
            <div style="display:block">
            <!-- <button style="margin-left:80%" data-href="{{action('SellController@printInvoice', $purchase->id)}}" class="btn btn-info print-invoice">PRINT</button> -->
            <button data-href="{{action('SellController@quotationInvoice', $purchase->id)}}" class="btn btn-warning print-invoice">PRINT</button>
            </div>
            @endcan
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
             <div class="card">
				<div class="card-body p-0">
                    <div class="row gutters" style="">
                        <table width="100%">
                            <tr>
                            <td width="60%" style="text-align:center;font-size: 4.5rem;font-weight: 700;color: #2d4edb !important;border:1px black solid;" rowspan="2">J T LANKA (PVT) LTD</td>
                            <td  width="40%" style=" print-color-adjust: exact;
                            -webkit-print-color-adjust: exact; text-align:center;background: #800000 !important;color: #ffffff !important;font-size: 3rem;font-weight: 700;"  rowspan="2">QUOTATION</td>
                            </tr>
                        </table>
                    </div>
					<div class="invoice-container">
						<div class="invoice-header">
							<div class="row gutters">
								
								<div class="col-lg-8 col-md-8 col-sm-8">
									<address  style="font-size:24px;">
                                    <p>243 Main Street</p> 	
                                    <p>Colombo 11 , Sri lanka</p>	
                                    <p>Phone  +942328571 , 2345826</p>	
                                    <p>Email	Jtrade243@gmail.com</p>

									</address>
								</div>
								<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                    <address  style="font-size:24px;">
                                    <p>Date   : {{date('m/d/Y', strtotime($purchase->transaction_date))}}</p> 	
                                    <p>Quote no. : {{$purchase->quotation_no}}</p>	

									</address>
								</div>
							</div>
							<!-- Row start -->
							<div class="row gutters">
								<div class="col-lg-6 col-md-8 col-sm-6">
                                    <p style="padding-left:5px;background: #800000 !important;color: #ffffff !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font: size 18px;font-weight: 700;">CUSTOMER</p>
                                    <address style="font-size:24px;">
                                        <p>Name   : {{$purchase->customer->account_name}}</p> 	
                                        <p>Address. : {{$purchase->customer->address ?? ''}}</p>	
                                        <p>Email : _______________________________</p>
                                    </address>
								</div>
								<div class="col-lg-6 col-md-8 col-sm-6">
                                    <br>
                                    <address style="font-size:24px;">
                                        <p></p> 	
                                        <p></p>	
                                        <p></p>
                                        <p></p>
                                    </address>
								</div>
							</div>
							<!-- Row end -->
						</div>
						<div class="invoice-body">
							<!-- Row start -->
							<div class="row gutters">
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="table-responsive" style="font-size:14px">
										<table class="table custom-table m-0">
											<thead>
												<tr>
													<th width="4%" style="background: #800000 !important;color: #ffffff !important;print-color-adjust: exact;
                            -webkit-print-color-adjust: exact;font-size: 24px;">Item</th>
													<th width="20%" style="background: #800000 !important;color: #ffffff !important;print-color-adjust: exact;
                            -webkit-print-color-adjust: exact;font-size: 24px;">Des.</th>
													<th width="4%" style="background: #800000 !important;color: #ffffff !important;print-color-adjust: exact;
                            -webkit-print-color-adjust: exact;font-size: 24px;">Qty.</th>
                                                    <th  width="6%" style="background: #800000 !important;color: #ffffff !important;print-color-adjust: exact;
                            -webkit-print-color-adjust: exact;font-size: 24px;">Unit Price</th>
                                                    <th  width="10%" style="background: #800000 !important;color: #ffffff !important;print-color-adjust: exact;
                            -webkit-print-color-adjust: exact;font-size: 24px;">Total</th>
												</tr>
											</thead>
											<tbody>
                                            @php 
                                                $total_before_tax = 0.00;
                                            @endphp
                                            @foreach($purchase->sell_lines as $purchase_line)
                                                <tr style="line-height:5px;">
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">{{ $purchase_line->product->code }}</td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">
                                                        <strong>{{ $purchase_line->product->name }}</strong><br>
                                                        
                                                    </td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">{{ $purchase_line->quantity }}</td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;text-align: right;"><span >{{ $purchase_line->currency }} {{ number_format($purchase_line->unit_price, 2) }}</span></td>
                                                 
                                                    
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;text-align: right;"><span >{{ $purchase_line->currency }} {{ number_format($purchase_line->line_total, 2) }}</span></td>
                                                </tr>
                                                @php 
                                                $total_before_tax += $purchase_line->line_total;
                                                @endphp
                                            @endforeach
                                            <tr style="line-height:5px;">
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            
											</tbody>
                                            <tfoot>
                                            @php 
                                            $discount_amount =  0;
                                            if($purchase->discount_type == 'percentage')
                                            {
                                                $discount_amount =  $total_before_tax * ($purchase->discount_amount/100);
                                            }
                                            else
                                            {
                                                $discount_amount = $purchase->discount_amount;
                                            }
                                            $tax_amount =  $purchase->tax_amount > 0 ? $total_before_tax * ($purchase->tax_amount/100) : 0;
                                            $first = $purchase->sell_lines()->first();
                                            @endphp
                                                <tr>
                                                    <td colspan="3" rowspan="4"  style="border:1px solid #800000 !important;font-size: 22px;">
                                                        <p><strong>Special Deliver Condition</strong></p>
                                                        {{$purchase->details}}
                                                    </td>
                                                    <td colspan="1"  style="border:1px solid #800000 !important;font-size: 22px;">SUB TOTAL :</td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{$first ? $first->currency : ''}} {{  number_format($total_before_tax,2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" style="border:1px solid #800000 !important;font-size: 22px;">Discount : </td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{number_format($discount_amount,2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" style="border:1px solid #800000 !important;font-size: 22px;">Tax :</td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{$first ? $first->currency : ''}} {{number_format($tax_amount,2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" style="border:1px solid #800000 !important;font-size: 22px;">Grand Total :</td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{$first ? $first->currency : ''}} {{number_format($purchase->final_total,2) }}</td>
                                                </tr>
                                            </tfoot>
										</table>
									</div>
								</div>
							</div>
							<br><br>
                            <div class="row">
                            <table style="font-size:12px;" width="100%">
                                <tr>
                                    <td colspan="4" style="padding-left:12px;">
                                        <p style="font-size: 20px;">
                                        We will be Happy to supply further information you may need and trust that you call on us to fill your order, 					
                                        </p>
                                        <p style="font-size: 20px;">
                                        which will receive  prompt and carefull attention	

                                        </p>
                                    </td>
                                </tr>
                                <br>
                                <tr>
                                    <td style="padding-left:12px;font-size: 20px;">Issued By</td>
                                    <td>________________________</td>
                                    <td style="font-size: 20px;">Signature</td>
                                    <td>________________________</td>
                                </tr><br>
                                 <tr>
                                    <td style="padding-left:12px;font-size: 20px;"> </td>
                                    <td><br></td>
                                    <td></td>
                                    <td></td>
                                </tr><br>
                                    
                            </table>
                            </div>
						</div>
						<!-- <div class="invoice-footer">
                        <p style="background: #800000 !important;color: #ffffff !important;font-size:18px;font-weight: 700;">Thank You for your Business</p>
						</div> -->
					</div>
				</div>
			</div>  
        </div>
    </div>
</section>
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
					// $('#receipt_section').html(result.html_content);
					setTimeout(function () { window.print(); }, 1000);
				} else {
					toastr.error(result.msg);
				}
			}
		});
	});     
    </script>
@endsection