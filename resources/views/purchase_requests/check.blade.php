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

.comments-container {
        margin: 0 auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
    }

    .timeline-title {
        font-size: 1.5rem;
        margin-bottom: 25px;
        color: #333;
    }

    .timeline {
        position: relative;
        list-style: none;
        padding-left: 30px;
    }

    /* Timeline Line */
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 10px;
        bottom: 0;
        width: 2px;
        background-color: #e0e0e0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    /* Timeline Dots */
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -11px;
        top: 5px;
        width: 8px;
        height: 8px;
        background-color: #007bff;
        border-radius: 50%;
        border: 2px solid #fff;
    }

    .comment-header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .user-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 15px;
        object-fit: cover;
        border: 1px solid #ddd;
    }

    .user-meta {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: bold;
        font-size: 1rem;
        color: #333;
    }

    .comment-time {
        font-size: 1rem;
        color: #888;
    }

    .comment-body {
        background-color: #f9fbfb;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #edf1f1;
        color: #444;
        line-height: 1;
        margin-left: 5px;
    }
</style>
<section class="content " style="background:black">
    <div class="box box-solid"    style="background:black;color:skyblue;">
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
             <div class="">
				<div class="p-0">
                    <div class="row gutters" style="">
                        <table class="no-print" width="100%">
                            <tr>
                            <td width="100%" style="padding-right:10px;">
                                <a style="height:40px;font-size:25px;"class="btn btn-primary pull-right" href="{{action('PurchaseRequestController@sendApprovalEmail', [$purchase->id])}}">
                                    <i class="fa fa-envelope"></i> Mail
                                </a>
                            </td>
                            
                            </tr>
                        </table>
                        <table width="100%">
                            <tr>
                            <td width="60%" style="text-align:center;font-size: 4.5rem;font-weight: 700;color: #2d4edb !important;border:1px black solid;" rowspan="2">J T LANKA (PVT) LTD</td>
                            <td  width="40%" style=" print-color-adjust: exact;
                            -webkit-print-color-adjust: exact; text-align:center;background: #800000 !important;color: #ffffff !important;font-size: 3rem;font-weight: 700;"  rowspan="2">PURCHASE REQUEST</td>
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
                                    <p>Date   : {{$purchase->transaction_date}}</p> 	
                                    <p>Quote no. : {{$purchase->invoice_no}}</p>	
                                    <p>Staff  : {{$purchase->rep->name ?? ''}}</p>	
                                    <p>Store : {{$purchase->store->name ?? ''}}</p>

									</address>
								</div>
							</div>
						</div>
						<div class="invoice-body">
							<!-- Row start -->
							<div class="row gutters">
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="table-responsive" style="font-size:14px">
										<table class="table custom-table m-0">
											<thead>
												<tr>
													<th width="20%" style="background: #800000 !important;color: #ffffff !important;print-color-adjust: exact;
                            -webkit-print-color-adjust: exact;font-size: 24px;">Item</th>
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
                                            @foreach($purchase->lines_of_purchase as $purchase_line)
                                                <tr style="line-height:5px;">
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">
                                                        <strong>{{ $purchase_line->product->name }}</strong><br>
                                                        
                                                    </td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;">{{ $purchase_line->quantity }}  {{ $purchase_line->unit ? $purchase_line->unit->code : '' }}</td>
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;text-align: right;"><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->rate, 2) }}</span></td>
                                                 
                                                    
                                                    <td style="border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 24px;text-align: right;"><span class="display_currency" data-currency_symbol="true">{{ number_format($purchase_line->amount, 2) }}</span></td>
                                                </tr>
                                                @php 
                                                $total_before_tax += $purchase_line->amount;
                                                @endphp
                                            @endforeach
                                            <tr style="line-height:5px;">
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;">
                                                    <strong><br></strong>
                                                    
                                                </td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                                
                                                
                                                <td style="border:1px solid #800000 !important;font-size: 22px;"></td>
                                            </tr>
                                            
											</tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="3" style="border:1px solid #800000 !important;font-size:1.5rem">Total Value of Supply</td>
                                                    <td style="border:1px solid #800000 !important;text-align: right;font-size:1.5rem"><span class="display_currency" data-currency_symbol="true">{{ number_format($total_before_tax, 2) }}</span></td>
                                                </tr>
                                                <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                    <td colspan="3" style="border:1px solid #800000">VAT Amount (Total Value of Supply @ 18%)</td>
                                                    <td colspan="1" style="border:1px solid #800000;text-align:right;;print-color-adjust: exact;-webkit-print-color-adjust: exact;"><span class="display_currency" data-currency_symbol="true">{{number_format($purchase->tax_amount,2) }}</span></td>
                                                </tr>
                                                <tr style="color: #00008B;line-height:2;font-size:1.5rem">
                                                    <td colspan="3" style="border:1px solid #800000">Total Amount including VAT :</td>
                                                    <td colspan="1" style="border:1px solid #800000;text-align:right;"><span class="display_currency" data-currency_symbol="true">{{number_format($purchase->final_total,2) }}</span></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4" rowspan="4"  style="border:1px solid #800000 !important;font-size: 22px;">
                                                        <p><strong>Note</strong></p>
                                                        {{$purchase->details}}
                                                    </td>
                                                   
                                                </tr>
                                               
                                            </tfoot>
										</table>
									</div>
								</div>
							</div>
							<br><br>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                   @if($purchase->approval_status == 0)
                                        <table style="font-size:12px;" width="100%">
                                            <tr>
                                                <td colspan="4">
                                                    <p style="font-size: 24px;font-weight: 700;">Have you checked the Purchase Request details? Please confirm whether all the details are correct.</p>
                                                    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4">
                                                    <p style="font-size: 20px;font-weight: 700;">Any Note</p>
                                                    <textarea id="approval_reason" style="width: 100%;height: 100px;border:1px solid #800000 !important;print-color-adjust: exact; -webkit-print-color-adjust: exact;font-size: 16px;" name="approval_reason"></textarea>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td colspan="2" style="text-align:right;display:flex;justify-content:flex-end;gap:10px;">
                                                    @can('purchase-request.check')
                                                    {!! Form::open(['url' => '/purchase-request/yes/' . $purchase->id, 'method' => 'post']) !!}
                                                    <input type="hidden" name="approval_reason" value="" id="approval_reason_input">
                                                    <button type="submit" class="btn btn-success">YES</button>
                                                    {!! Form::close() !!}
                                                    @endcan
                                                    @can('purchase-request.check')
                                                    {!! Form::open(['url' => '/purchase-request/no/' . $purchase->id, 'method' => 'post']) !!}
                                                    <input type="hidden" name="approval_reason" value="" id="approval_reason_input">
                                                    <button type="submit" class="btn btn-danger">NO</button>
                                                    {!! Form::close() !!}
                                                    @endcan
                                                </td>
                                            </tr>

                                            
                                                
                                        </table>
                                    @endif
                                    
                                    @if($purchase->flows()->count() > 0)
                                        @foreach($purchase->flows ?? [] as $flow)
                                        <div class="comments-container">
                                            @php

                                            $targetTime = new DateTime($flow->approved_at); // Replace with your timestamp
                                            $currentTime = new DateTime(); 
                                            $interval = $currentTime->diff($targetTime);

                                            if ($interval->days == 0) {
                                                if ($interval->h > 0) {
                                                    $time =  $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
                                                } elseif ($interval->i > 5) { // Adjust threshold as needed
                                                    $time =  $interval->i . ' minutes ago';
                                                } else {
                                                    $time =   'just now';
                                                }
                                            } else {
                                                $time =  $targetTime->format('M j, Y'); // Fallback to date
                                            }

                                            @endphp
                                            @if($flow->status > 0)
                                            <ul class="timeline">
                                                <!-- Comment 1 -->
                                                <li class="timeline-item">
                                                    <div class="comment-header">
                                                        <img src="https://miro.medium.com/v2/resize:fill:176:176/0*UDsVLu4jwIH3UveH.png" alt="User Avatar" class="user-icon">
                                                        <div class="user-meta">
                                                            <span class="user-name">{{ $flow->approved_by}}</span>
                                                            <span class="comment-time">{{$time}}</span>
                                                            <span class="comment-time label {{ $flow->status == 1 ? 'label-success' : 'label-danger'}}">{{ $flow->status == 1 ? 'Approved' : 'Rejected'}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="comment-body">
                                                        {{$flow->approval_reason}}
                                                    </div>
                                                </li>
                                            </ul>
                                            @endif
                                        </div>
                                        @endforeach
                                    @else
                                        @if($purchase->approval_status == 1 || $purchase->approval_status == 2)
                                        <div class="comments-container">
                                            @php

                                            $targetTime = new DateTime($purchase->approved_at); // Replace with your timestamp
                                            $currentTime = new DateTime(); 
                                            $interval = $currentTime->diff($targetTime);

                                            if ($interval->days == 0) {
                                                if ($interval->h > 0) {
                                                    $time =  $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
                                                } elseif ($interval->i > 5) { // Adjust threshold as needed
                                                    $time =  $interval->i . ' minutes ago';
                                                } else {
                                                    $time =   'just now';
                                                }
                                            } else {
                                                $time =  $targetTime->format('M j, Y'); // Fallback to date
                                            }

                                            @endphp
        
                                            <ul class="timeline">
                                                <!-- Comment 1 -->
                                                <li class="timeline-item">
                                                    <div class="comment-header">
                                                        <img src="https://miro.medium.com/v2/resize:fill:176:176/0*UDsVLu4jwIH3UveH.png" alt="User Avatar" class="user-icon">
                                                        <div class="user-meta">
                                                            <span class="user-name">{{ $purchase->approver->first_name}}</span>
                                                            <span class="comment-time">{{$time}}</span>
                                                            <span class="comment-time label {{ $purchase->approval_status == 1 ? 'label-success' : 'label-danger'}}">{{ $purchase->approval_status == 1 ? 'Approved' : 'Rejected'}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="comment-body">
                                                        {{$purchase->approval_reason}}
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        @endif
                                    @endif
                                </div>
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
					$('#receipt_section').html(result.html_content);
					setTimeout(function () { window.print(); }, 1000);
				} else {
					toastr.error(result.msg);
				}
			}
		});
	});     
    </script>
@endsection