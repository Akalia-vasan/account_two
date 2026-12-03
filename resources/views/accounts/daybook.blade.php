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
                            <th colspan="7" style="text-align: center;font-weight: bold;font-size: 20px;">JT LANKA (PVT) LTD</th>
                        </tr>
                        <tr>
                            <th colspan="7" style="text-align: center;font-weight: bold;font-size: 20px;">Day Book - {{date('m/d/Y', strtotime(request()->get('start_date')))}}</th>
                        </tr>
                        <tr>
                            <th style="font-weight: bold;font-size: 14px;padding-left:5px;" width="10%">Type</th>
                            <th style="font-weight: bold;font-size: 14px;" width="10%">Ref No</th>
                            <th style="font-weight: bold;font-size: 14px;" width="10%">A/C NO</th>
                            <th style="font-weight: bold;font-size: 14px;" width="20%">Name</th>
                            <th style="font-weight: bold;font-size: 14px;" width="20%">Narration</th>
                            <th style="text-align: right;font-weight: bold;font-size: 14px;"  width="10%">Debit</th>
                            <th style="text-align: right;font-weight: bold;font-size: 14px;padding-right: 5px;"  width="10%">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($credit_purchases as $credit_purchase)
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">PUR</td>
                            <td style="text-align: left; font-size: 14px;">{{ $credit_purchase->id }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $credit_purchase->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ substr($credit_purchase->account_name, 0, 30) }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $credit_purchase->invoice_no }} Credit Purchase</td>
                            <td style="text-align: right; font-size: 14px;"  data-value="0" class="debit-amount"></td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="{{$credit_purchase->final_total}}">{{number_format($credit_purchase->final_total, 2)}}</td>
                        </tr>
                        @endforeach
                        @foreach($deposits as $deposit)
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">DEP</td>
                            <td style="text-align: left; font-size: 14px;">{{ $deposit->ref_no }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $deposit->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $deposit->account_name }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $deposit->source_name}}</td>
                            <td style="text-align: right; font-size: 14px;"  data-value="{{$deposit->amount}}" class="debit-amount">{{number_format($deposit->amount, 2)}}</td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="0"></td>
                        </tr>
                        @endforeach
                        @foreach($credit_sales as $credit_sale)
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">INV</td>
                            <td style="text-align: left; font-size: 14px;">{{ $credit_sale->entry_no }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $credit_sale->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $credit_sale->account_name }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $credit_sale->invoice_no }} Invoice</td>
                            <td style="text-align: right; font-size: 14px;"  data-value="{{$credit_sale->final_total}}" class="debit-amount">{{number_format($credit_sale->final_total, 2)}}</td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="0"></td>
                        </tr>
                        @endforeach
                        @foreach($bank_sales as $bank_sale)
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">INV</td>
                            <td style="text-align: left; font-size: 14px;">{{ $bank_sale->entry_no }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $bank_sale->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $bank_sale->account_name }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $bank_sale->invoice_no }} Invoice</td>
                            <td style="text-align: right; font-size: 14px;"  data-value="{{$bank_sale->final_total}}" class="debit-amount">{{number_format($bank_sale->final_total, 2)}}</td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="0"></td>
                        </tr>
                        @endforeach
                        @foreach($purchases as $purchase)
                        <tr style="line-height:3px">
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">PAY</td>
                            <td style="text-align: left; font-size: 14px;">{{ $purchase->payment_ref_no }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $purchase->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $purchase->account_name }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $purchase->invoice_no }} Invoice</td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount"  data-value="{{$purchase->amount}}">{{number_format($purchase->amount, 2)}}</td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="0"></td>
                        </tr>
                        @endforeach
                        @foreach($receipts as $receipt)
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">SELL</td>
                            <td style="text-align: left; font-size: 14px;">{{ $receipt->payment_ref_no }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $receipt->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $receipt->account_name }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $receipt->note }} (Cash & Cheque in Hand)</td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="0"></td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="{{$receipt->amount}}">{{number_format($receipt->amount, 2)}}</td>
                        </tr>
                        @endforeach 
                        @foreach($general_receipts as $general_receipt)
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">REC</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_receipt->entity_id }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_receipt->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $general_receipt->account_name }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_receipt->description }} (Cash & Cheque in Hand)</td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="0"></td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="{{$general_receipt->amount}}">{{number_format($general_receipt->amount, 2)}}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left;  font-size: 14px;">Vat Control A/C</td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="0"></td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="{{$vat_control}}">{{number_format($vat_control,2)}}</td>
                        </tr>
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left;  font-size: 14px;">VAT Sales</td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="0"></td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="{{$vat_sale}}">{{number_format($vat_sale,2)}}</td>
                        </tr>
                        @foreach($general_payments as $general_payment)
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">PAY</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_payment->entity_id }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_payment->account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $general_payment->account_name }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_payment->description }} ({{$general_payment->payment_account}})</td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="{{$general_payment->amount}}">{{number_format($general_payment->amount, 2)}}</td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="0"></td>
                        </tr>
                        @if($general_payment->type == 'B')
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;">PAY</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_payment->entity_id }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_payment->payment_account_no }}</td>
                            <td style="text-align: left;  font-size: 14px;">{{ $general_payment->payment_account }}</td>
                            <td style="text-align: left; font-size: 14px;">{{ $general_payment->description }} ({{$general_payment->account_name}})</td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="0"></td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="{{$general_payment->amount}}">{{number_format($general_payment->amount, 2)}}</td>
                        </tr>
                        @endif
                        @endforeach
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left;  font-size: 14px;">PURCHASE VAT</td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="{{$purchase_vat_control}}">{{number_format($purchase_vat_control,2)}}</td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="0"></td>
                        </tr>
                        <tr>
                            <td style="text-align: left; font-size: 14px;padding-left:5px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: left;  font-size: 14px;">Local Purchases VAT</td>
                            <td style="text-align: left; font-size: 14px;"></td>
                            <td style="text-align: right; font-size: 14px;" class="debit-amount" data-value="{{$vat_purchase}}">{{number_format($vat_purchase,2)}}</td>
                            <td style="text-align: right; font-size: 14px;padding-right: 5px;" class="credit-amount" data-value="0"></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr  style="line-height: 8px;">
                            <th colspan="5" style="text-align: center; font-size: 14px;"></br></th>
                            <th style="text-align: right; font-size: 14px;width: 20%;"></th>
                            <th style="text-align: right; font-size: 14px;width: 20%;padding-right: 5px;"></th>
                        </tr>
                        <tr >
                            <th colspan="5" style="text-align: center; font-size: 14px;"></th>
                            <th style="text-align: right; font-size: 14px;width: 20%;">______________</th>
                            <th style="text-align: right; font-size: 14px;width: 20%;padding-right: 5px;">______________</th>
                        </tr>
                        <tr  style="line-height: 10px;">
                            <th colspan="5" style="text-align: center; font-size: 18px;">Day Total</th>
                            <th style="text-align: right; font-size: 18px;"  class="debit-total">297,510.00</th>
                            <th style="text-align: right; font-size: 18px;padding-right: 5px;"  class="credit-total">7,384,295.08</th>
                        </tr>
                         <tr style="line-height: 5px;">
                            <th colspan="5" style="text-align: center; font-size: 14px;"></th>
                            <th style="text-align: right; font-size: 14px;width: 20%;">--------------</th>
                            <th style="text-align: right; font-size: 14px;width: 20%;padding-right: 5px;">--------------</th>
                        </tr>
                        <tr style="line-height: 3px;">
                            <th colspan="5" style="text-align: center; font-size: 14px;"></th>
                            <th style="text-align: right; font-size: 14px;width: 20%;">--------------</th>
                            <th style="text-align: right; font-size: 14px;width: 20%;padding-right: 5px;">--------------</th>
                        </tr>
                        <tr>
                            <th colspan="6" style="text-align: center; font-size: 18px;">Cash In Hand</th>
                            <th style="text-align: right; font-size: 18px;padding-right: 5px;" class="cash-in-hand"></th>
                    </tfoot>
            </div> 
        </div>
    </div>
    
</section>
@endsection

@section('javascript')
    <script>
        $(document).ready(function() {
            var total = 0;
            var credit_total = 0;
            // Target the second column (index 1) in each row of tbody
            $('#daybook_table tbody tr').each(function() {
                // Get the text from the cell, convert it to a float
                var value = parseFloat($(this).find('td').eq(5).data('value'));
                
                // Check if it's a valid number before adding
                if (!isNaN(value)) {
                    total += value;
                }
            });
            $('#daybook_table tbody tr').each(function() {
                // Get the text from the cell, convert it to a float
                var value = parseFloat($(this).find('td').eq(6).data('value'));
                
                // Check if it's a valid number before adding
                if (!isNaN(value)) {
                    credit_total += value;
                }
            });
            
            // Display the final result in the footer
            $('.debit-total').text(total.toFixed(2)); 
            $('.credit-total').text(credit_total.toFixed(2));
            var cash_in_hand = credit_total.toFixed(2) - total.toFixed(2);
            $('.cash-in-hand').text(cash_in_hand.toFixed(2));
        });
    </script>
@endsection