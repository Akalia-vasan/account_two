
<style> 

/* heading */
@media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 0.5mm;
    print-color-adjust: exact; 
    }

}

h1 { font: bold 100% sans-serif; letter-spacing: 0.2em; text-align: center; text-transform: uppercase; }

/* table */

table.receipt-table{ font-size: 75%;}
.receipt-table th, td { border-width: 1px; padding: 0.5em;text-align: left; }
.receipt-table th, td { border-style: solid; }
.receipt-table th { background: #EEE; border-color: black; }
.receipt-table td { border-color: black; }

      
/* header */

header { margin: 0 0 1em; }
header:after { clear: both; content: ""; display: table; }

header h1 { background: #000; border-radius: 0.5em; color: black; font-size: 16px; margin: 0 0 1em; padding: 0.5em 0; }
header h2 { text-align:center; background: #000; border-radius: 0.5em; color: black; font-size: 17px; margin: 0 0 1em; padding: 0.5em 0; }
header address { font-size: 75%; font-style: normal; line-height: 1.25; margin: 0.5em 1em 0; }
      
header address p { text-align: center; }
      


    </style>
            <header style="margin-top: 5px;">
                
                
                <address>
                    <h1 style="font-size:2rem">J T LANKA (PVT) LTD.</h1>
                    <p>Regd Office : No. 243, Main Street, Colombo 11, Sri Lanka</p>
                    <p>TEL : 011 232 8571 | 011 234 5826  , E- mail :Jtrade243@gmail.com</p>
                </address>
                <h2>SSCL Report</h2>
            </header>
			<address>
                <table style="font-size: 18px;" class="table table-striped table-bordered" border="1" id="sscl_report_table">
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
			</address>
		
  
		</article>
		<div>
        <span style="font-size: 11px; position: absolute;
    bottom: 0;
    left: 0;"></span>
    </div>  