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
    
    }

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

@media (max-width: 767px) {
    .invoice-container {
        padding: 0.5rem;
    }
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

table.customer-table tr th:first-child,
table.customer-table tr td:first-child {
  border-left: 1px solid #2d4edb;
}
table.customer-table tr th {
  background: #eee;
  text-align: left;
  border-top: solid 1px #2d4edb;
}

/* top-left border-radius */
table.customer-table tr:first-child th:first-child {
  border-top-left-radius: 6px;
}

/* top-right border-radius */
table.customer-table tr:first-child th:last-child {
  border-top-right-radius: 6px;
}

/* bottom-left border-radius */
table.customer-table tr:last-child td:first-child {
  border-bottom-left-radius: 6px;
}

/* bottom-right border-radius */
table.customer-table tr:last-child td:last-child {
  border-bottom-right-radius: 6px;
}
</style>
<div class="container">
    <div class="row gutters">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body p-0">
                    <div class="row gutters" style="padding: 0.5rem">
                        <table width="100%">
                            <tr>
                            <td colspan="3" style="font-family:Tahoma, Geneva, sans-serif;text-align:center;font-size: 4rem;font-weight: bold;color: #00008B !important;font-style: oblique;">J T LANKA (PVT) LTD.</td>
                            </tr>
                            <tr>
                            <td style="text-align:center;font-size: 2rem;font-weight: 500;color: #00008B !important;">Regd Office : No. 243, Main Street, Colombo 11, Sri Lanka</td>
                            </tr>
                            <tr>
                            <td style="text-align:center;font-size: 2rem;font-weight: 500;color: #00008B !important;">TEL : 011 232 8571 | 011 234 5826  , E- mail :Jtrade243@gmail.com</td>
                            </tr>

                            <tr>
                            <td style="float:right;font-size: 2rem;font-weight: 500;color: #00008B !important;"><div style="text-align:center;height:45px;border: 2px solid #2d4edb;
                            border-radius: 10px;padding:2mm;">
                            GRN
                            </div></td>
                            </tr>
                        </table>
                    </div>
					<div class="invoice-container">
						<div class="invoice-header">
							<div class="row gutters"  style="display:flex;gap:2px">
                                <div style="width:57%">
                                    <table class="customer-table" width="100%" style="height:70px !important;">
                                        <tr>
                                        <td colspan="2" style="margin-right:0px;width:29% !important;font-size:16px">Supplier</td>
                                        </tr>
                                        <tr>
                                        <td  colspan="2" style="font-size:16px;border-bottom: none !important;">{{$customer->account_name}}</td>
                                        </tr>
                                        <tr>
                                        <td   colspan="2" style="font-size:16px;border-top: none !important;border-bottom: none !important;">{{$customer->address}}</td>
                                        </tr>
                                        <td  colspan="2" style="font-size:16px;border-top: none !important;">VAT NO. : {{$customer->vat_no}}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div style="width:40%">
                                    <table class="customer-table"  width="100%">
                                        <tr>
                                        <td>Date</td>
                                        <td>{{$transaction->transaction_date}}</td>
                                        </tr>
                                        <tr>
                                        <td style="width:33% !important;">GRN No.</td>
                                        <td>{{$transaction->invoice_no}}</td>
                                        </tr>
                                        <tr>
                                        <td>P/O No.</td>
                                        <td>{{$transaction->purchase_no}}</td>
                                        </tr>
                                    </table>
                                </div>
							</div>
							
						</div>
						<div class="invoice-body">
							<!-- Row start -->
							<div class="row gutters">
                                <div class="table-responsive" style="">
                                    <table class="custom-table" width="100%;">
                                        <thead>
                                            <tr style="font-size:1.25rem;
                                                border: 1px solid #000; 
                                                -webkit-border-radius: 30px!important;line-height:2">
                                                <th width="10%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;background-color: #A7C7E7 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;">Item</th>
                                                <th  width="40%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;background-color: #A7C7E7 !important;-webkit-print-color-adjust: exact;
                                                print-color-adjust: exact;">Description</th>
                                                <th   width="5%" style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;background-color: #A7C7E7 !important;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Qty.</th>
                                                <th   width="5%" style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;background-color: #A7C7E7 !important;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Unit</th>
                                                <th   width="8%"style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;background-color: #A7C7E7  !important;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Unit Price</th>
                                                <th   width="15%" style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;background-color: #A7C7E7  !important;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody style="border: 1px solid #2d4edb">
                                        @php 
                                            $total_before_tax = 0.00;
                                        @endphp
                                        @foreach($transaction->lines_of_purchase as $purchase_line)
                                            @php
                                            $unit_discount = ($purchase_line->discount /100) * $purchase_line->unit_price;
                                            $discount =  $unit_discount * $purchase_line->quantity;
                                            $unit = isset($purchase_line->unit_id) ? App\Models\Unit::find($purchase_line->unit_id) : null;
                                            @endphp
                                            
                                            <tr style="line-height:2;font-size:1.5rem;">
                                                <td style="border: 1px solid #2d4edb;padding-left: 4px;">{{ $purchase_line->product->code }}</td>
                                                <td style="border: 1px solid #2d4edb;padding-left: 4px;">
                                                    {{ $purchase_line->product->name }}
                                                    
                                                </td>
                                                <td style="border: 1px solid #2d4edb;text-align:center;">{{ $purchase_line->quantity }}</td>
                                                <td style="border: 1px solid #2d4edb;text-align:center;">{{ isset($unit) ? $unit->code : '' }}</td>
                                                <td style="border: 1px solid #2d4edb;padding-left: 4px;;text-align:right;"><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->rate, 2) }}</span></td>
                                                
                                                <td style="border: 1px solid #2d4edb;padding-left: 4px;text-align:right;"><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->amount, 2) }}</span></td>
                                            </tr>
                                            @php 
                                            $total_before_tax += $purchase_line->amount;
                                            @endphp
                                        @endforeach
                                        @if($transaction->lines_of_purchase->count() < 9)
                                        @php
                                        $count = 9-$transaction->lines_of_purchase->count();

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
                                                <td style="border: 1px solid #2d4edb;text-align:center;"></td>
                                            </tr>

                                            @endfor
                                             
                                        @endif
                                        
                                        </tbody>
                                        <tfoot>
                                        @php 
                                        $discount_amount =  0;
                                        if($transaction->discount_type == 'percentage')
                                        {
                                            $discount_amount =  $total_before_tax * ($transaction->discount/100);
                                        }
                                        else
                                        {
                                            $discount_amount = $transaction->discount;
                                        }
                                        $net_total =  $total_before_tax - $discount_amount;
                                        $tax_amount =  $transaction->tax_amount > 0 ? $net_total * ($transaction->tax_amount/100) : 0;
                                        if($transaction->credit_type === 'V' && $transaction->vat_type == 'E')
                                        {
                                            $tax = $tax_amount;
                                        }
                                        else
                                            {
                                                $tax = 0;
                                            }

                                        if($transaction->credit_type === 'V' && $transaction->vat_type == 'E')
                                        {
                                            $final_total = $transaction->final_total;
                                        }
                                        else
                                            {
                                                $final_total = $transaction->final_total - $tax_amount;
                                            }   
                                        @endphp
                                            <tr style="color: #00008B;line-height:2;">
                                                <td colspan="3"  style="border-style:none;font-size:1.25rem;font-style: oblique;font-weight:bold;color: #00008B !important;">Payment Details</td>
                                                <td colspan="2"  style="border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;padding-left:1mm;">SUB TOTAL :</td>
                                                <td colspan="1" style="text-align:right;border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;">{{  number_format($total_before_tax,2) }}</td>
                                            </tr>
                                            <tr style="line-height:2;">
                                                <td colspan="3" style="border-style:none;font-size:1.25rem;font-weight:600;color: #00008B !important;">&#9829 Payment should be made within the credit period</td>
                                                <td colspan="2" style="border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;padding-left:1mm;">Discount</td>
                                                <td colspan="1" style="text-align:right;border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;">{{number_format($discount_amount,2) }}</td>
                                            </tr>
                                            <tr style="line-height:2;">
                                                <td colspan="3" style="border-style:none;font-size:1.25rem;font-weight:600;color: #00008B !important;">&#9829 Cheques should be drawn in favour of "J T LANKA"</td>
                                                <td colspan="2" style="border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;"><strong style="font-size:1.25rem;color: #00008B !important;padding-left:1mm;">Net Total</strong></td>
                                                <td colspan="1" style="text-align:right;border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;"><strong style="font-size:1.25rem;color: #00008B !important;">{{number_format($net_total,2) }}</strong></td>
                                            </tr>
                                            <tr style="line-height:2;">
                                                <td colspan="3" style="border-style:none;font-size:1.25rem;font-weight:600;color: #00008B !important;">(PVT) LTD</td>
                                                <td colspan="2" style="border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;"><strong style="font-size:1.25rem;color: #00008B !important;padding-left:1mm;">VAT : {{$tax_amount > 0 ? '('.$transaction->tax_amount.'%)' : ''}}</strong></td>
                                                <td colspan="1" style="text-align:right;border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;"><strong style="color: #00008B !important;font-size:1.25rem;">{{number_format($tax,2) }}</strong></td>
                                            </tr>
                                            <tr style="line-height:2;">
                                                <td colspan="3" style="border-style:none;font-size:1.25rem;font-weight:600">VAT REG. No. : 100875195-7000</td>
                                                <td colspan="2" style="border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;"><strong style="font-size:1.25rem;color: #00008B !important;padding-left:1mm;">TOTAL </strong></td>
                                                <td colspan="1" style="text-align:right;border: 1px solid #2d4edb;font-size:1.25rem;color: #00008B !important;"><strong style="font-size:1.25rem;color: #00008B !important;">{{number_format($final_total,2) }}</strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
							</div>
                             <br>
                            <div style="">
                                <div class="row" style="display:flex;gap2px;position: relative;">
                                    <div class="col-md-4" style="height:190px;width:50%;border: 1px solid #2d4edb;border-radius: 10px;">
                                        <address  style="font-size:1.25rem;line-height:1;color: #00008B !important;">
                                            <br>
                                        <p style="text-align: justify;color: #00008B !important;
                                            text-justify: inter-word;">We hereby certify that the goods delivered are in conformity with the Customer order issued by customer which indicate the quantites and the unit prices.</p>
                                        <div style="display:flex;gap:3px">
                                        <p style="text-align: center;">_________________</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <p style="text-align: center;">_________________</p>
                                        </div>
                                        <div style="display:flex;gap:3px">     
                                        <p style="text-align: center;color: #00008B !important;">Prepared By</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <p style="text-align: right;color: #00008B !important;">Date & Time</p>
                                        </div>
                                        <div style="display:flex;gap:3px">
                                        <p style="text-align: center;">_________________</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <p style="text-align: center;">_________________</p>
                                        </div>
                                        <div style="display:flex;gap:3px">     
                                        <p style="text-align: center;color: #00008B !important;">Approved By</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <p style="text-align: right;color: #00008B !important;">Date & Time</p>
                                        </div>

                                        </address>
                                    </div>
                                    <div class="col-md-7" style="height:190px;width:50%;border: 1px solid #2d4edb;border-radius: 10px;">
                                        <address  style="font-size:1.25rem;line-height:1">
                                            <br>
                                        <p style="color: #00008B !important;">Received the above goods in good conditions</p>
                                        <br>
                                        <div style="display:flex;gap:3px">
                                        <p style="text-align: center;color: #00008B !important;">Name</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <p style="text-align: center;">_________________</p>
                                        </div>
                                        <br><br>
                                        <div style="display:flex;gap:3px">
                                        <p style="text-align: center;">_________________</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <p style="text-align: center;">_________________</p>
                                        </div>
                                        <div style="display:flex;gap:3px">     
                                        <p style="text-align: center;color: #00008B !important;">Signature</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <p style="text-align: right;color: #00008B !important;">Date & Time</p>
                                        </div>
                                        </address>
                                    </div>
                                </div>
                            </div>
						</div>
						<div class="invoice-footer">
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>