
<style> 

/* heading */
@media print {
    @page {
    /* Sets a 1-inch margin on all sides of the page */
    margin: 2mm;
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

header h1 { background: #000; border-radius: 0.5em; color: black; font-size: 26px;; margin: 0 0 1em; padding: 0.5em 0; }
header h2 { text-align:center; background: #000; border-radius: 0.5em; color: black; font-size: 17px; margin: 0 0 1em; padding: 0.5em 0; }
header address { font-size: 75%; font-style: normal; line-height: 1.25; margin: 0.5em 1em 0; }
      
header address p { text-align: center; }
      


    </style>
            <header style="margin-top: 5px;">
                
                
                <address>
                    <!--<p style="font-size:2rem">J T LANKA (PVT) LTD.</p>-->
                    <!--<p>Regd Office : No. 243, Main Street, Colombo 11, Sri Lanka</p>-->
                    <!--<p>TEL : 011 232 8571 | 011 234 5826  , E- mail :Jtrade243@gmail.com</p>-->
                    <p>STOCK ASSET</p>
                </address>
                
            </header>
			<address>
                <table style="font-size: 18px;" width="100%"  class="table" id="stock_report_table">
                        <thead>
                            <tr>
                                <th width="15%" rowspan="2" style="border:1px solid black;text-align:center;font-size:26px;">Product</th>
                                <th width="5%" rowspan="2"  style="border:1px solid black;text-align:center;font-size:26px;">Unit</th>
                                <th width="5%" rowspan="2"  style="border:1px solid black;text-align:center;font-size:26px;">Open <br>Stock</th>
                                <th width="5%" rowspan="2"  style="border:1px solid black;text-align:center;font-size:26px;" >Purchase</th>
                                <th width="5%" rowspan="2" style="border:1px solid black;text-align:center;font-size:26px;">Total  <br>Stock</th>
                                <th colspan="2" width="8%" style="border:1px solid black;text-align:center;font-size:26px;">Stock Transfer</th>
                                <th width="5%" rowspan="2" style="border:1px solid black;text-align:center;font-size:26px;">Total  <br> Sales</th>
                                <th width="5%" rowspan="2" style="border:1px solid black;text-align:center;font-size:26px;">Total  <br>Issued</th>
                                <th width="4%" rowspan="2" style="border:1px solid black;text-align:center;font-size:26px;">Pending  <br>Stock</th>
                                <th width="5%" rowspan="2" style="border:1px solid black;text-align:center;font-size:26px;">Balance</th>
                            </tr>
                            <tr>
                                <th width="4%" style="border:1px solid black;text-align:center;font-size:26px;">IN</th>
                                <th width="4%" style="border:1px solid black;text-align:center;font-size:26px;">OUT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $store => $product)
                                <tr>
                                        <td colspan="12" style="background: #423030;font-weight: bold;-webkit-print-color-adjust: exact;border:1px solid black;font-size:26px;
                                        print-color-adjust: exact;">{{ $store }}</td>
                                    </tr>
                                    @foreach($product as $group => $items)
                                    <tr>
                                        <td colspan="12" style="background: #b29696;font-weight: bold;border:1px solid black;font-size:26px;">Group : {{ $group }}</td>
                                    </tr>
                                    @foreach($items as $item)
                                    @php
                                    $image_url = isset($product->image) ? asset('storage/product_img/'.$item->image) : asset('img/default.png');
                                    @endphp
                                    <tr>
                                        <td style="border:1px solid black;font-size:24px;;">
                                            <div style="display:flex;gap:5px">
                                                <img src="{{$image_url}}" alt="image" style="width:100px;height:100px;">
                                                <p>
                                                <strong>{{ $item->product }}</strong><br>
                                                {{ $item->code }}
                                                </p>
                                            </div>
                                        </td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->unit }}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->open_stock > 0 ? number_format($item->open_stock, 0) : '' }}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->import_stock + $item->total_purchase_stock > 0 ? number_format($item->import_stock + $item->total_purchase_stock, 0) : ''}}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->total_balance_stock > 0 ? number_format($item->total_balance_stock, 0) : '' }}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->stock_in > 0 ? number_format($item->stock_in, 0) : ''}}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->stock_out > 0 ? number_format($item->stock_out, 0) : '' }}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->issue_stock > 0 ? number_format($item->issue_stock, 0) : '' }}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->deliver_stock  > 0 ? number_format($item->deliver_stock, 0) : ''}}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;">{{ $item->pending_delivery_stock  > 0 ? number_format($item->pending_delivery_stock, 0) : ''}}</td>
                                        <td style="border:1px solid black;text-align:center;font-size:26px;"><strong>{{ $item->qty_available > 0 ? number_format($item->qty_available, 0) : '' }}</strong></td>
                                    </tr>
                                    @endforeach
                                @endforeach
                            @endforeach
                        </tbody>    
                    </table>
               
			</address>
		
  
		</article>
		<div>
        <span style="font-size: 11px; position: absolute;
    bottom: 0;
    left: 0;"></span>
    </div>  