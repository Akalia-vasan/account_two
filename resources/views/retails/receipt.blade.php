<style>
        @page {
        margin: 0;
        }
        @media print {
            .no-screen{
                display: none !important;
            }  
        }
        .receipt {
            width: 78mm;
            font-size: 12px;
            padding: 10px;
            border: 1px solid #ccc;
        }

        .receipt h1 {
            font-size: 16px;
            font-weight: bold;
            margin-top: 0;
        }

        .receipt p {
            margin: 0;
        }

        .receipt table {
            width: 100%;
            border-collapse: collapse;
        }

        .receipt .header-table {
            width: 100%;
            border-collapse: collapse;
            line-height:4px;
        }

        .receipt th,
        .receipt td {
            padding: 5px;
            text-align: left;
        }

        .receipt th {
            background-color: #f2f2f2;
        }

        .receipt .total p,
        .receipt .price p {
            font-size: 12px;
            font-weight: bold;
        }

        .image {
            display: flex;
            justify-content: center;
        }

        .image img {
            width: 100px;
            object-fit: cover;
        }
    </style>
<div class="receipt">
    <h1 style="text-align: center;">JT LANKA PVT LTD</h1>
    <!--<p class="text-center">(Tourist Board Approved)</p>-->
    <p style="text-align: center;">No 243, Main Street, Colombo 11</p>
    <p style="text-align: center;">0112345826</p>
    <p style="text-align: center;">jtrade@jeyagroup.com</p>
    <br>
    <div class="grid grid-cols-1">
        <table class="header-table">
            <tr>
                <td>IN No.: {{$transaction->bill_no ?? ''}}</td>
                <td>Date : {{ date('Y-m-d', strtotime($transaction->created_at))}}</td>
            </tr>
            <tr>
                <td colspan="2">Time : {{ date('H:i A', strtotime($transaction->created_at))}}</td>
            </tr>    
            <tr>
                <td colspan="2">Sales Man: {{ $transaction->rep->name ?? ''}}</td>
            </tr>  
        </table>
    </div>
    <div class="grid grid-cols-1">
    <p class="text-end"></p>
    </div>
    <table style="margin: 10px 0;">
        <tbody style="border-top: 1px dotted black">
            @foreach($transaction->sell_lines as $line)
            <tr>
                <td style="width: 70%;">{{$line->product->name ?? ''}}
                    
                    <span>{{$line->quantity ?? 0}} x {{$line->unit_price ?? '0.00'}}</span>
                    @if($line->discount_amount > 0)
                    <br>
                    <span>Discount: {{number_format($line->discount_amount, 2)}}</span>
                    @endif
                </td>
                <td style="width: 30%; text-align: right;">{{$line->line_total ?? '0.00'}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="grid grid-cols-1">
        @php 
        $payments = App\Models\TransactionPayment::where('transaction_id', $transaction->id);
        $payment = $payments->first();
        $paid = $payments->sum('amount');
        $due = $transaction->final_total - $paid;
        $tax = $transaction->tax_amount > 0 ? ($transaction->tax_amount /100) * $transaction->lines_of_sell->sum('line_total') : 0;
        @endphp
        <table style="right: 2px;line-height:5px;">
            <tr  style="border-top: 1px dotted black;line-height:1;">
                <td style="text-align:left;font-size:14px;">Sub Total:</td>
                <td style="text-align:right">{{number_format($transaction->sell_lines->sum('line_total'), 2)}}</td>
            </tr>
            @if($transaction->tax_amount > 0)
            <tr>
                <td style="text-align:left">Tax : </td>
                <td style="text-align:right">{{$tax > 0 ? number_format($tax, 2) : '0.00'}}</td>
            </tr>
            @endif
            @if($transaction->discount > 0)
            <tr>
                <td style="text-align:left">Discount : </td>
                <td style="text-align:right">{{$transaction->discount > 0 ? number_format($transaction->discount, 2) : '0.00'}}</td>
            </tr>
            @endif
            <tr  style="border-top: 1px dotted black;line-height:1;">
                <td style="text-align:left;font-size:14px;"><strong>Total:</strong></td>
                <td style="text-align:right;font-size:14px;"><strong>{{$transaction->final_total > 0 ? number_format($transaction->final_total, 2) : '0.00'}}</strong></td>
            </tr>
            
             <tr   style="border-top: 1px dotted black;line-height:1;">
                <td style="text-align:left">Received:</td>
                <td style="text-align:right">{{ number_format($transaction->received_amount, 2)}}</td>
            </tr>
            <tr   style="border-top: 1px dotted black;line-height:1;">
                <td style="text-align:left">Balance:</td>
                <td style="text-align:right">{{ number_format($transaction->balance_amount, 2)}}</td>
            </tr>
            <tr  style="border-top: 1px dotted black;">
                <td style="text-align:left">Payment Met.:</td>
                <td style="text-align:right">{{$payment->method}}</td>
            </tr>
            <tr  style="border-top: 1px dotted black;">
                <td style="text-align:left">Total Items:</td>
                <td style="text-align:right">{{$transaction->sell_lines->count()}}</td>
            </tr>
        </table>  
    </div>
    <p  style="line-height: 12px; margin-top: 10px; font-size: 9px;text-align: center;">Thank you come again
    </p>
</div>
                