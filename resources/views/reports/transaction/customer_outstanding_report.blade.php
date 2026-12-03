@extends('layouts.app')

@section('content')
<style>
    @media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 2mm;
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
    
    }

.stroke-single,
.stroke-double {
  position: relative;
  background: transparent;
  z-index: 0;
  color:white;
  font-size: 60px;
  font-family: 'Oswald';
  margin: 20px 100px ;
}
/* add a single stroke */
.stroke-single:before,
.stroke-double:before {
  content: attr(title);
  position: absolute;
  -webkit-text-stroke: 0.11em red; 
  
  left: 0;
  z-index: -1;
}
/* add a double stroke */
.stroke-double:after {
  content: attr(title);
  position: absolute;
  -webkit-text-stroke: 0.25em black;
  left: 0;
  z-index: -2;
}

}
.stroke-single,
.stroke-double {
  position: relative;
  background: transparent;
  z-index: 0;
  color:white;
  font-size: 60px;
  font-family: 'Oswald';
  margin: 20px 100px ;
}
/* add a single stroke */
.stroke-single:before,
.stroke-double:before {
  content: attr(title);
  position: absolute;
  -webkit-text-stroke: 0.11em red; 
  
  left: 0;
  z-index: -1;
}
/* add a double stroke */
.stroke-double:after {
  content: attr(title);
  position: absolute;
  -webkit-text-stroke: 0.25em black;
  left: 0;
  z-index: -2;
}
</style>
<section class="content" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header no-print">
        	<h2 style="color:skyblue;Font-size:30px;">Customer OutStanding Report ({{date('d-m-Y', strtotime(request()->get('start_date')))}} - {{date('d-m-Y', strtotime(request()->get('end_date')))}} )</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div style="">
                 <address>
                    <p class="stroke-double" style="font-size:3rem; text-align: center;">J T LANKA (PVT) LTD.</p>
                    <p style="font-size:1.5rem; text-align: center;">Regd Office : No. 243, Main Street, Colombo 11, Sri Lanka</p>
                    <p  style="font-size:1.5rem; text-align: center;">TEL : 011 232 8571 | 011 234 5826  , E- mail :Jtrade243@gmail.com</p>
                </address>
            </div>
                   
            <div class="category-table" style="position: relative;padding: 15px;">
                <div class="table-responsive">
                    <table class="table" border="1" id="sscl_report_table" style="font-size:16px;">
                        <thead>
                            <tr>
                                <th colspan="{{request()->get('account') == '' ? 11 : 10}}" style="text-align: center;border:1px solid black;">Customer Outstanding Detail (Invoice Wise)</th>
                            </tr>
                            <tr style="border:1px solid black;">
                                <th colspan="5" style="border-bottom:2px solid black;">Printed By : {{auth()->user()->first_name ?? ''}}</th>
                                 
                                <th colspan="2" style="border-bottom:2px solid black;">As At Date</th>
                                <th colspan="3" style="border-bottom:2px solid black;">{{date('d/m/Y H:i A')}}</th>
                                @if(request()->get('account') == '') 
                                <th colspan="1" style="border-bottom:2px solid black;"></th>
                                @endif
                            </tr>
                            <tr style="border:1px solid black;">
                                <th colspan="{{request()->get('account') == '' ? 11 : 10}}" style="border-bottom:2px solid black;">Customer : {{$customer}}</th>
                            </tr>
                            
                            <tr>
                                <th width="6%" style="text-align: center;border:1px solid black;">Date</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Invoice No</th>
                                 @if(request()->get('account') == '')   
                                <th style="text-align: center;border:1px solid black;">Customer</th>
                                @endif
                                <th width="6%" style="text-align: center;border:1px solid black;">Amount</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Rec. Amount</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Cash</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Cheque</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Bank Tra.</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Remaining Amount</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Due</th>
                                <th width="6%" style="text-align: center;border:1px solid black;">Unrealized chq.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sells as $transaction)
                            <tr>
                                <td style="text-align: left;border:0.25px dotted black;padding-left:5px;">{{$transaction['date']}}</td>
                                <td style="text-align: center;border:0.25px dotted black;">{{$transaction['invoice_no']}}</td>
                                @if(request()->get('account') == '')
                                <td style="text-align: left;border:0.25px dotted black;">{{$transaction['customer']}}</td>
                                @endif
                                <td style="text-align: right;border:0.25px dotted black;">{{number_format($transaction['final_total'], 2)}}</td>
                                <td style="text-align: right;border:0.25px dotted black;">{{number_format($transaction['paid'], 2)}}</td>
                                <td style="text-align: right;border:0.25px dotted black;">{{number_format($transaction['cash'], 2)}}</td>
                                <td style="text-align: right;border:0.25px dotted black;">{{number_format($transaction['cheque'], 2)}}</td>
                                <td style="text-align: right;border:0.25px dotted black;">{{number_format($transaction['bank_transfer'], 2)}}</td>
                                <td style="text-align: right;border:0.25px dotted black;">{{number_format($transaction['due'], 2)}}</td>
                                <td style="text-align: right;border:0.25px dotted black;">{{$transaction['days']}}</td>
                                <td style="text-align: right;border:0.25px dotted black;">{{number_format($transaction['unreliable'])}}</td>
                            </tr>
                            @endforeach
                            <tr>
                                <td style="text-align: center;border-top:0.25px dotted black;"></td>
                                <td style="text-align: left;border-top:0.25px dotted black;"></td>
                                @if(request()->get('account') == '')
                                <td style="text-align: left;border-top:0.25px dotted black;"></td>
                                @endif
                                <td style="text-align: right;border-top:0.25px dotted black;"></td>
                                <td style="text-align: right;border-top:0.25px dotted black;"></td>
                                <td style="text-align: right;border-top:0.25px dotted black;"></td>
                                <td style="text-align: right;border-top:0.25px dotted black;"></td>
                                <td style="text-align: right;border-top:0.25px dotted black;"></td>
                                <td style="text-align: right;border-top:0.25px dotted black;">{{number_format($sells->sum('due'), 2)}}</td>
                                <td style="text-align: right;border-top:0.25px dotted black;"></td>
                                <td style="text-align: right;border-top:0.25px dotted black;"></td>
                            </tr>

                        </tbody>
                    </table>
</br>
                    <table class="table" border="1" id="sscl_report_table" style="font-size:16px;">
                        <thead>
                            
                            
                            <tr>
                                <th style="text-align: center;border:1px solid black;">0-30 Days</th>
                                <th style="text-align: center;border:1px solid black;">31-60 Days</th>
                                <th style="text-align: center;border:1px solid black;">61-90 Days</th>
                                <th style="text-align: center;border:1px solid black;">Over 90 days</th>
                                <th style="text-align: center;border:1px solid black;">Cheque In Hand</th>
                                <th style="text-align: center;border:1px solid black;">Total</th>

                                
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @php 
                                    $days = $sells->where('days', '<=', 30)->sum('due');
                                    $days_one = $sells->where('days', '>', 30)->where('days', '<=', 60)->sum('due');
                                    $days_two = $sells->where('days', '>', 60)->where('days', '<=', 90)->sum('due');
                                    $days_three = $sells->where('days', '>', 60)->where('days', '<=', 90)->sum('due');
                                    $hand = $sells->sum('unreliable');
                                    $total = $sells->sum('due');                        
                                @endphp
                                <td style="text-align: right;border:1px solid black;">{{number_format($days, 2)}}</td>
                                <td style="text-align: right;border:1px solid black;">{{number_format($days_one, 2)}}</td>
                                <td style="text-align: right;border:1px solid black;">{{number_format($days_two, 2)}}</td>
                                <td style="text-align: right;border:1px solid black;">{{number_format($days_three, 2)}}</td>
                                <td style="text-align: right;border:1px solid black;">{{number_format($hand, 2)}}</td>
                                <td style="text-align: right;border:1px solid black;">{{number_format($total, 2)}}</td>
                                
                            </tr>
                        </tbody>
                    </table>
                    <table class="table" border="2" id="sscl_report_table" style="font-size:16px;">
                        <tr>
                            <td style="border-bottom: none;"><strong>For any discrepancy in the above mentioned outstanding details, please do not hesitate to contact us.</strong></td>
                        </tr>
                        <tr>
                            <td><strong>All cheques should be A/C PAYEE and address to J T Lanka (PVT) LTD.</strong></td>
                        </tr>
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