@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">SSCL Report</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div style=" display:flex;position: absolute;margin-left: 15px;margin-top: -19px;z-index:9;">
                <a data-href="{{action('TransactionReportController@printSSCL',['startDate' => request()->startDate, 'endDate' => request()->endDate])}}" class="btn btn-primary print-invoice" style="width:100px;height:30px;font-size:18px;">PRINT</a>
                
                    </div>
            <div class="category-table" style="position: relative;padding: 15px;">
                <div class="table-responsive">
                    <table class="table  text-nowrap table-striped table-bordered" border="1" id="sscl_report_table">
                        <thead>
                            
                            <tr>
                                <th rowspan="3" style="text-align: center;">Date</th>
                                <th rowspan="3" style="text-align: center;">Invoice No</th>
                                <th rowspan="3" style="text-align: center;">Bill No</th>
                                <th rowspan="3" style="text-align: center;">Buyer Details</th>
                                <th rowspan="3" style="text-align: center;">Vat No</th>
                                <th rowspan="3" style="text-align: center;">Product Name</th>
                                <th colspan="4" style="text-align: center;">VAT</th>
                               <th colspan="4" style="text-align: center;">SSCL</th>
                            </tr>
                            <tr>
                                <th colspan="2" style="text-align: center;">Registerd vat</th>
                                <th colspan="2" style="text-align: center;">Non Registered vat</th>
                                <th colspan="2" style="text-align: center;">Manufacturer</th>
                                <th colspan="2" style="text-align: center;">Trading</th>
                            </tr>
                            <tr>
                                <th style="text-align: center;">Sales</th>
                                <th style="text-align: center;">Vat</th>
                                <th style="text-align: center;">Sales</th>
                                <th style="text-align: center;">Vat</th>
                                <th style="text-align: center;">Sales</th>
                                <th style="text-align: center;">SSCL</th>
                                <th style="text-align: center;">Sales</th>
                                <th style="text-align: center;">SSCL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                            <tr>
                                <td style="text-align: center;">{{$transaction['transaction_date']}}</td>
                                <td style="text-align: center;">{{$transaction['invoice_no']}}</td>
                                <td style="text-align: center;">{{$transaction['bill_no']}}</td>
                                <td style="text-align: center;">{{$transaction['account_name']}}</td>
                                <td style="text-align: center;">{{$transaction['vat_no']}}</td>
                                <td style="text-align: center;">{{$transaction['product_name']}}</td>
                                @if($transaction['vat_no'])
                                    <td style="text-align: center;">{{number_format($transaction['final_total'], 2)}}</td>
                                    <td style="text-align: center;">{{number_format($transaction['vat_amount'],2)}}</td>
                                    <td style="text-align: center;"></td>
                                    <td style="text-align: center;"></td>
                                @else
                                    <td style="text-align: center;"></td>
                                    <td style="text-align: center;"></td>
                                    <td style="text-align: center;">{{number_format($transaction['final_total'], 2)}}</td>
                                    <td style="text-align: center;">{{number_format($transaction['vat_amount'], 2)}}</td>
                                @endif
                                @if($transaction['product_type'] == 2)
                                    <td style="text-align: center;"></td>
                                    <td style="text-align: center;"></td>
                                <td style="text-align: center;">{{number_format($transaction['final_total'], 2)}}</td>
                                <td style="text-align: center;">{{number_format($transaction['sscl_amount'], 2)}}</td>
                                @else
                                    <td style="text-align: center;">{{number_format($transaction['final_total'], 2)}}</td>
                                    <td style="text-align: center;">{{number_format($transaction['sscl_amount'], 2)}}</td>
                                    <td style="text-align: center;"></td>
                                    <td style="text-align: center;"></td>
                                @endif
                            </tr>
                            @endforeach
                    </table>
                </div>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
    <script>
$(document).on('click', 'a.print-invoice', function (e) {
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