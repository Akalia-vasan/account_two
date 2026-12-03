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
  table {
    width: 100%;
    /* border-collapse: collapse; */
  }
}
</style>
<section class="content">
    
    <div class="box box-solid"    style="padding:5px;">
        <div class="" style="padding-left:2px;padding-right:2px;"> 
            <div class="row">
                <table class="" id="daybook_table" style="color: #766f6f;">
                    <thead>
                        <tr>
                            <th colspan="10" style="text-align: center;font-weight: bold;font-size: 20px;">JT LANKA (PVT) LTD</th>
                        </tr>
                        <tr>
                            <th colspan="10" style="text-align: center;font-weight: bold;font-size: 20px;">LOCAL PURCHASE JOURNAL FOR - {{date('m/d/Y', strtotime(request()->get('start_date')))}} to {{date('m/d/Y', strtotime(request()->get('end_date')))}}</th>
                        </tr>
                        <tr>
                            <th style="font-weight: bold;font-size: 14px;padding-left:15px;border-top:1px solid #000000;border-bottom:1px solid #000000;" width="10%">Date</th>
                            <th style="font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;" width="5%">Ref No</th>
                            <th style="font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;" width="10%">Bill NO</th>
                            <th style="font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;" width="10%">Supplier</th>
                            <th style="font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;" width="10%">Vat No.</th>
                            <th style="font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;" width="10%">Purchase</th>
                            <th style="text-align: right;font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;"  width="10%">Vat Amount</th>
                            <th style="text-align: right;font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;"  width="10%">Cash</th>
                            <th style="text-align: right;font-weight: bold;font-size: 14px;border-top:1px solid #000000;border-bottom:1px solid #000000;"  width="10%">Credit</th>
                            <th style="text-align: right;font-weight: bold;font-size: 14px;padding-right: 15px;border-top:1px solid #000000;border-bottom:1px solid #000000;"  width="15%">Total</th>
                        </tr>
                    </thead>
                    <tbody style="font-size:14px;">
                        @foreach($purchases as $purchase)
                        <tr>
                            <td style="padding-left:15px;">{{date('m/d/Y', strtotime($purchase->transaction_date))}}</td>
                            <td>{{$purchase->id}}</td>
                            <td>{{$purchase->invoice_no}}</td>
                            <td>{{$purchase->account_name}}</td>
                            <td>{{$purchase->vat_no}}</td>
                            <td  style="text-align: right;" data-value="{{$purchase->final_total - $purchase->tax_amount}}">{{number_format($purchase->final_total - $purchase->tax_amount, 2)}}</td>
                            <td  style="text-align: right;"  data-value="{{$purchase->tax_amount}}">{{number_format($purchase->tax_amount, 2)}}</td>
                            @if($purchase->payment_status == 'paid')
                            <td  style="text-align: right;"  data-value="{{$purchase->final_total}}">{{number_format($purchase->final_total, 2)}}</td>
                            <td  data-value="0"></td>
                            @else
                            <td  data-value="0"></td>
                            <td  style="text-align: right;"  data-value="{{$purchase->final_total}}">{{number_format($purchase->final_total, 2)}}</td>
                            @endif
                            <td style="text-align: right;padding-right:15px;"  data-value="{{$purchase->final_total}}">{{number_format($purchase->final_total, 2)}}</td>
                        </tr>

                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;text-align: right;font-weight: bold;font-size: 14px;" class="total_purchase"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;text-align: right;font-weight: bold;font-size: 14px;" class="total_vat"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;text-align: right;font-weight: bold;font-size: 14px;" class="total_cash"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;text-align: right;font-weight: bold;font-size: 14px;" class="total_credit"></td>
                            <td style="border-top:1px solid #000000;border-bottom:1px solid #000000;text-align: right;font-weight: bold;font-size: 14px;padding-right:15px;" class="total_final"></td>
                        </tr>
                    </tfoot>
                </table>    
            </div>
        </div>
    </div>
</section>
@endsection
@section('javascript')
    <script>
        $(document).ready(function() {
            var total_purchase = 0;
            var total_vat = 0;
            var total_cash = 0;
            var total_credit = 0;
            var total_final = 0;
            // Target the second column (index 1) in each row of tbody
            $('#daybook_table tbody tr').each(function() {
                // Get the text from the cell, convert it to a float
                var value = parseFloat($(this).find('td').eq(5).data('value'));
                
                // Check if it's a valid number before adding
                if (!isNaN(value)) {
                    total_purchase += value;
                }
            });
            $('#daybook_table tbody tr').each(function() {
                // Get the text from the cell, convert it to a float
                var value = parseFloat($(this).find('td').eq(6).data('value'));
                
                // Check if it's a valid number before adding
                if (!isNaN(value)) {
                    total_vat += value;
                }
            });

            $('#daybook_table tbody tr').each(function() {
                // Get the text from the cell, convert it to a float
                var value = parseFloat($(this).find('td').eq(7).data('value'));
                
                // Check if it's a valid number before adding
                if (!isNaN(value)) {
                    total_cash += value;
                }
            });

            $('#daybook_table tbody tr').each(function() {
                // Get the text from the cell, convert it to a float
                var value = parseFloat($(this).find('td').eq(8).data('value'));
                
                // Check if it's a valid number before adding
                if (!isNaN(value)) {
                    total_credit += value;
                }
            });

            $('#daybook_table tbody tr').each(function() {
                // Get the text from the cell, convert it to a float
                var value = parseFloat($(this).find('td').eq(9).data('value'));
                
                // Check if it's a valid number before adding
                if (!isNaN(value)) {
                    total_final += value;
                }
            });
            
            // Display the final result in the footer
            $('.total_purchase').text(total_purchase.toFixed(2)); 
            $('.total_vat').text(total_vat.toFixed(2));
            $('.total_cash').text(total_cash.toFixed(2));
            $('.total_credit').text(total_credit.toFixed(2));
            $('.total_final').text(total_final.toFixed(2));
        });
    </script>
@endsection