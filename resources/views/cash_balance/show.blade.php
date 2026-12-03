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
<section class="content" style="background:black">
    
    <div class="box box-solid"    style="padding:20px;">
        <div class="container" style="padding:5px;">
            <div class="row gutters">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                    <div class="card" style="border:none;">
                        <div class="card-body p-0">
                            <div class="row gutters" style="padding: 0.5rem">
                                <table width="100%">
                                    <tr>
                                    <td style="text-align:center;font-size: 1.5rem;font-weight: 500;color: #00008B !important;">
                                        <span style="border: 2px solid #00008B; padding: 6px;">
                                        Cash Balance ({{ $cash->date }})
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
                                    
                                    <div class="bill-row" style="margin-top:10px;">
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Company : <span style="font-size:15px;color:black;">J T LANKA (PVT) LTD</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Address: <span style="font-size:15px;color:black;">No.243,Main Street</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2"><span style="font-size:15px;color:black;">Colombo 11, Sri Lanka</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Telephone No: <span style="font-size:15px;color:black;">0112328571</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="" style="width:50% !important;">
                                            <table class="customer-table"  width="100%" style="border-collapse: collapse;border: solid 1px #2d4edb;">
                                                
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Reference No: <span style="font-size:15px;color:black;">{{$cash->ref_no}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2">Date: <span style="font-size:15px;color:black;">{{$cash->date}}</span></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2"></td>
                                                </tr>
                                                <tr style="border: none;">
                                                <td  style="border: none;font-size:18px" colspan="2"></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="invoice-body" style="margin-top: 1rem;">
                                    <!-- Row start -->
                                    <div class="row gutters">
                                        <div class="table-responsive" style="">
                                            <table class="custom-table" width="100%;" style="border-collapse: collapse;border: solid 1px #2d4edb; table-layout: fixed;">
                                                <thead>
                                                    <tr style="font-size:1.5rem;
                                                        border: 1px solid #000; 
                                                        -webkit-border-radius: 30px!important;line-height:2">
                                                        <th width="10%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;">Description</th>
                                                        <th  width="8%"  style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;
                                                        print-color-adjust: exact;">B/F</th>
                                                       
                                                        <th   width="8%"style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Add Amount</th>
                                                        <th   width="8%"style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Deduct Amount</th>
                                                        <th   width="8%"style="font-weight:bold;text-align:center;color: #00008B !important;border: 1px solid #2d4edb;print-color-adjust: exact;-webkit-print-color-adjust: exact;">Balance</th>
                                                       
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($cash->lines as $key => $row)
                                                    @php 
                                                       $code = App\Models\CashCode::find($row->cash_code_id);
                                                    @endphp
                                                    <tr style="line-height:2;font-size:16px;border-bottom: 1px dotted #2d4edb;">
                                                        <td style="border: 1px dotted #2d4edb;padding-left: 4px;">{{$code->name ?? ''}}</td>
                                                        <td style="border: 1px dotted #2d4edb;padding-left: 4px;">{{$row->bf_amount}}</td>
                                                        <td style="border: 1px dotted #2d4edb;padding-left: 4px;">{{$row->add_amount}}</td>
                                                        <td style="border: 1px dotted #2d4edb;padding-left: 4px;">{{$row->deduct_amount}}</td>
                                                        <td style="border: 1px dotted #2d4edb;padding-left: 4px;">{{$row->balance_amount}}</td>
                                                    <tr>    
                                                    @endforeach
                                                
                                                </tbody>
                                                
                                            </table>
                                           
                                        </div>
                                    </div>
                                </div>
</br></br></br>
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
//         $(document).bind("keyup keydown", function(e){
//     if(e.ctrlKey && e.keyCode == 80){
//         return false;
//     }
// });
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