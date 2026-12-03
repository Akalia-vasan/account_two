<style>
    @media print {
body {-webkit-print-color-adjust: exact;}
}
    body{margin-top:20px;
    color: #2e323c;
    background: #f5f6fa;
    position: relative;
    height: 100%;
    
}
@page {
    margin: 0;
    size: A4;
}

.invoice-container .invoice-header .invoice-logo {
    margin: 0.8rem 0 0 0;
    display: inline-block;
    font-size: 4rem;
    font-weight: 700;
    color: #2d4edb;
}
.invoice-container .invoice-header .invoice-logo img {
    max-width: 200px;
}
.invoice-container .invoice-header address {
    font-size: 0.8rem;
    color: #9fa8b9;
    margin: 0;
}
.invoice-container .invoice-details {
    margin: 1rem 0 0 0;
    padding: 2mm;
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
<table style="width: 95%; margin-left: auto; margin-right: auto;">
    <tr>
    <td width="60%" style="text-align:center;font-size: 4.5rem;font-weight: 700;color: #2d4edb !important;border:1px black solid;" rowspan="2">J T LANKA PVT LTD</td>
    <td  width="40%" style="text-align:center;background: #1f4e78 !important;color: #ffffff !important;font-size: 3rem;font-weight: 700;">STOCK TRANSFER</td>
    </tr>
</table>
<table style="width: 95%; margin-left: auto; margin-right: auto;">
    <tr>
        <td>
            <p style="font-size:20px;">From : {{$transaction->store->name ?? ''}}</p>
            <p style="font-size:20px;">Phone  +942328571 , 2345826</p>	
            <p style="font-size:20px;">Email	Jtrade243@gmail.com</p>
            <p style="font-size:20px;">To : {{$to->store->name ?? ''}}</p>
        </td>
        <td>
            <p style="font-size:20px;">No. : {{$transaction->invoice_no}}</p>
            <p style="font-size:20px;">Date : {{$transaction->created_at}}</p>
        </td>
        
    </tr>
</table>
    <table class="table custom-table" style="width: 95%; margin-left: auto; margin-right: auto;font-size:14px;">
        <thead>
            <tr>
                <th  style="background: #1f4e78 !important;color: #ffffff !important;">Item</th>
                <th  style="background: #1f4e78 !important;color: #ffffff !important;">Des.</th>
                <th  style="background: #1f4e78 !important;color: #ffffff !important;">Qty.</th>
                <th  style="background: #1f4e78 !important;color: #ffffff !important;">Unit.</th>
            </tr>
        </thead>
        <tbody>
        @php 
            $total_before_tax = 0.00;
            $is_roll = [];
        @endphp
        @foreach($transaction->sell_lines as $purchase_line)
            @php 
                if(!empty($purchase_line->product->is_weight) && $purchase_line->product->is_weight == 'Y')
                {
                    $is_roll[] = true;
                }
            @endphp    
            <tr>
                <td>{{ $purchase_line->product->code }}</td>
                <td>
                    <strong>{{ $purchase_line->product->name }}</strong><br>
                    
                </td>
                <td>{{ $purchase_line->quantity }}</td>
                <td>{{ $purchase_line->unit->code ?? '' }}</td>
            </tr>
            @php 
            $total_before_tax += $purchase_line->line_total;
            @endphp
        @endforeach
        </tbody>
    </table>
    <table style="font-size:12px;" width="100%">
        <tr>
            <td style="padding-left:12px;"></td>
            <td>___________________</td>
            <td>Signature</td>
            <td>___________________</td>
        </tr><br>
        <tr>
            <td  style="padding-left:12px;">Mobile No</td>
            <td>____________________</td>
            <td>Date</td>
            <td>____________________</td>
        </tr>
    </table>
@if(in_array(true, $is_roll))
<div style="page-break-after: always;"></div>
<table style="width: 95%; margin-left: auto; margin-right: auto;">
    <tr>
        <td>
            <p style="font-size:20px;">{{$transaction->transfer_roll_data ? $transaction->transfer_roll_data->first()->product->name : ''}}</p>
            <p style="font-size:20px;">Total Weight: {{ number_format($transaction->transfer_roll_data->sum('net_weight'),2) }}</p>
            <p style="font-size:20px;">Qty: {{ $transaction->transfer_roll_data->count() }}</p>
        </td>
        <td>
            
        </td>
        
    </tr>
</table>
<table class="table custom-table m-0" style="font-size:14px">
    <thead>
        <tr>
            <th  style="background: #1f4e78 !important;color: #ffffff !important;">Item</th>
            <th  style="background: #1f4e78 !important;color: #ffffff !important;">Roll No</th>
            <th  style="background: #1f4e78 !important;color: #ffffff !important;">Weight</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaction->transfer_roll_data ?? [] as $purchase_line)
                    <tr>
                        <td>{{ $purchase_line->product->code }}</td>
                        <td>{{ $purchase_line->roll_no }}</td>
                        <td>{{ number_format($purchase_line->net_weight,2) }}</td>
                    </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="2" style="text-align:right;font-size:16px;">Total Weight</td>
            <td style="font-size:16px;">{{ number_format($transaction->transfer_roll_data->sum('net_weight'),2) }}</td>
        </tr>
    </tfoot>
</table>
@endif
