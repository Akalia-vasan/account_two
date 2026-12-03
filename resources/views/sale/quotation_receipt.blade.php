<style>
    @media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 0.5mm;
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact; 
    }
}
    body{margin-top:20px;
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
<div class="container">
    <div class="row gutters">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body p-0">
                    <div class="row gutters" style="padding: 1.25rem">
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
								
								<div class="col-lg-6 col-md-8 col-sm-6">
									<address  style="font-size:24px;">
                                    <p>243 Main Street</p> 	
                                    <p>Colombo 11 , Sri lanka</p>	
                                    <p>Phone  +942328571 , 2345826</p>	
                                    <p>Email	Jtrade243@gmail.com</p>

									</address>
								</div>
								<div class="col-xl-6 col-lg-6 col-md-4 col-sm-6">
                                    <address  style="font-size:24px;">
                                    <p>Date   : {{$transaction->created_at}}</p> 	
                                    <p>Quote no. : {{$transaction->quotation_no}}</p>	
                                    <p>Customer Code : {{$customer->account_no}}</p>	
                                    <p>Valid Until : _________________________________</p>

									</address>
								</div>
							</div>
							<!-- Row start -->
							<div class="row gutters">
								<div class="col-lg-6 col-md-8 col-sm-6">
                                    <p style="background: #800000 !important;color: #ffffff !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font: size 22px;font-weight: 700;">CUSTOMER</p>
                                    <address style="font-size:24px;">
                                        <p>Name   : {{$customer->account_name}}</p> 	
                                        <p>Address. : {{$customer->address ?? ''}}</p>	
                                        <p>Email : _______________________________</p>
                                    </address>
								</div>
								<div class="col-lg-6 col-md-8 col-sm-6">
                                    <br>
                                    <address style="font-size:24px;">
                                        <p></p> 	
                                        <p></p>	
                                        <p>Phone No :   _______________________________</p>
                                        <p>Mobile :     _______________________________</p>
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
                                            @foreach($transaction->sell_lines as $purchase_line)
                                                <tr style="line-height:5px;">
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">{{ $purchase_line->product->code }}</td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">
                                                        <strong>{{ $purchase_line->product->name }}</strong><br>
                                                        
                                                    </td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">{{ $purchase_line->quantity }}</td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;text-align: right;"><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->unit_price, 2) }}</span></td>
                                                 
                                                    
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;text-align: right;"><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->line_total, 2) }}</span></td>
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
                                            if($transaction->discount_type == 'percentage')
                                            {
                                                $discount_amount =  $total_before_tax * ($transaction->discount_amount/100);
                                            }
                                            else
                                            {
                                                $discount_amount = $transaction->discount_amount;
                                            }
                                            $tax_amount =  $transaction->tax_amount > 0 ? $total_before_tax * ($transaction->tax_amount/100) : 0;
                                            @endphp
                                                <tr>
                                                    <td colspan="3" rowspan="4"  style="border:1px solid #800000 !important;font-size: 22px;">
                                                        <p><strong>Special Deliver Condition</strong></p>
                                                        {{$transaction->details}}
                                                    </td>
                                                    <td colspan="1"  style="border:1px solid #800000 !important;font-size: 22px;">SUB TOTAL :</td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{  number_format($total_before_tax,2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" style="border:1px solid #800000 !important;font-size: 22px;">Discount : </td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{number_format($discount_amount,2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" style="border:1px solid #800000 !important;font-size: 22px;">Tax :</td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{number_format($tax_amount,2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" style="border:1px solid #800000 !important;font-size: 22px;">Grand Total :</td>
                                                    <td style="border:1px solid #800000 !important;font-size: 22px;text-align: right;">{{number_format($transaction->final_total,2) }}</td>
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
                                    <td style="padding-left:12px;font-size: 20px;">Contact Person Name</td>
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
                                <tr>
                                    <td  style="padding-left:12px;font-size: 20px;">Mobile No</td>
                                    <td>________________________</td>
                                    <td style="font-size: 20px;">Date</td>
                                    <td>________________________</td>
                                </tr>
                                    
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
</div>