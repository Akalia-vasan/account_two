
<style> 

/* heading */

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
      
header span, header img { display: block;text-align: center;}
      
header span { margin: 0 0 0em 0em; max-height: 20%; max-width: 55%; position: relative; }
      
header img { max-height: 100%; max-width: 100%; }

      
/* article */

article, article address, table.meta, table.inventory { margin: 0 0 3em; }
article:after { clear: both; content: ""; display: table; }
article h1 { clip: rect(0 0 0 0); position: absolute; }

article address { float: right; font-size: 115%; font-weight: bold; margin: 0 1em 1em 0;}

/* table meta & balance */

table.meta, table.balance { float: right; width: 45%; position: relative;}
table.meta:after, table.balance:after { clear: both; content: ""; display: table; }

/* table meta */

table.meta th { width: 35%; }
table.meta td { width: 65%; }
            
/* table clie */
table.clie { border-collapse: collapse;float: left; width: 100%; table-layout:fixed; font-size: 80%; font-weight: normal; border-style: solid; border-width: 2px; padding: 0.5em;}
table.clie th { border-style: none;}
table.clie td { border-style: none;}    
            
            
/* table obs */
table.obs { float: left; width: 100%; table-layout:fixed; font-size: 65%; font-weight: normal;}            
            
/* table items */

table.inventory { clear: both; width: 100%;}
      
table.inventory th { border-radius: 0.1em; font-weight: bold; text-align: center; border-style: none;}
table.inventory td { border-radius: 0.1em; border-style: solid; word-wrap: break-word }
      
table.inventory td:nth-child(1) { text-align: center;}
table.inventory td:nth-child(2) { text-align: center; }
table.inventory td:nth-child(3) { text-align: left;  }
table.inventory td:nth-child(4) { text-align: left;  }
table.inventory td:nth-child(5) { text-align: center;}
table.inventory td:nth-child(6) { text-align: center; }
table.inventory td:nth-child(7) { text-align: left;}
table.inventory td:nth-child(8) { text-align: center;}

/* table balance */

table.balance th { width: 35%; }
table.balance td { width: 65%; }            
            
/* aside */

aside h1 { border: none; border-width: 0 0 1px; margin: 0 0 1em; }
aside h1 { border-color: #999; border-bottom-style: solid; }

    </style>
            <header>
                <h1>JAYA Trading Company</h1>
                <!-- <address>
                    <span><img src="https://img.icons8.com/?size=100&id=118466&format=png&color=000000" width="20px"/> computer zone</span>
                </address>      -->
                <address>
                    <p>{{isset($location_details) && isset($location_details->address) ? $location_details->address. ', ' :''}}
                        {{isset($location_details) && isset($location_details->phone) ? $location_details->phone. ', ':' '}}</p>
                </address>
                <h2>Advice Of Delivery</h2>
            </header>
			<address>
                <table class="receipt-table clie">
					<thead>
                    <tr>
                        <td colspan="2" style="border-right:2px black solid;font-size:16px;font-weight:bold;border-left:none !important;">
                        	<b>{{$transaction->customer->account_name ?? ''}}</b><br>
                            <b>{{$transaction->customer->account_no ?? ''}}</b>
                        </td>
                        <td  colspan="3" style="font-size:16px;font-weight:bold;">
							<span>Ref No : {{$transaction->entry_no ?? ''}}<span><br>
							<span>Issue Date : {{$transaction->transaction_date ?? ''}}<span><br>
                            <span>Invoice No : {{$old_invoice->entry_no ?? ''}}<span><br>
                            <span>Invoice Date : {{$old_invoice->transaction_date ?? ''}}<span><br>
                            <span>Pur Order : {{$transaction->purchase_order_no ?? ''}}<span><br>
                            <span>AOD No : {{$transaction->m_aod_no ?? ''}}<span>
                        </td>         
                    </tr>
					<tr style="border-top:2px black solid !important;font-size:16px;font-weight:bold;">
						<th>Item Code</th>
						<th>Description</th>
						<th>Invoiced Qty</th>
						<th>Issue Qty</th>
						<th>Balance Qty</th>
					</tr>	
					</thead>
					<tbody>
						@foreach($transaction->delivery_lines as $key => $line)
						<tr style="font-size:16px;">
							<td>{{ $line->product->code ?? '' }}</td>
							<td>{{$line->product->name ?? ''}}</td>
							<td >{{$line->invoice_quantity ?? 0}}</td>
							<td >{{$line->issue_quantity ?? 0}}</td>
                            <td >{{$line->balance_quantity ?? 0}}</td>
						</tr>
						@endforeach
					</tbody>   
				</table>
			</address>
		
  
		</article>
		<div>
        <span style="font-size: 11px; position: absolute;
    bottom: 0;
    left: 0;">Solution
            by  @
            +94 (077)2877178</span>
    </div>  