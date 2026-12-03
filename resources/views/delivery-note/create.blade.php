@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('DeliveryNoteController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_delivery_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table>
                <tbody>
                    <tr>
                        <td colspan="4">Issue File Entry</td>
                    </tr>
                </tbody>
            </table>
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="">
                        <p>Reference No:</p>
                        <input type="text" class="form-control" id="entry_no" name="entry_no" required value="{{isset($invoice) ? $invoice->entry_no + 1 : 1}}"   style="height:50px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="">
                        <p>Date:</p>
                        <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}"   style="height:50px;font-size:18px;">
                    </div>
                </div>
            </div>
            <br>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
            <br>
                <div class="col-sm-8 col-sm-offset-2">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-search"></i>
							</span>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_invoice', 'placeholder' => __('Search Invoice'), 'autofocus',   'style'=>"height:50px;font-size:18px;"]); !!}
						</div>
					</div>
				</div>
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">   
                <div class="col-md-4">
                    <div class="">
                        <p>Customer: <span class="lable customer-code"></span></p>
                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="">
                        <p><span class="lable customer-name"></span></p>
                    </div>
                </div>
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="">
                        <p>Cust. Pur OrNo.:</p>
                        <input type="text" class="form-control" id="purchase_order_no" name="purchase_order_no"   style="height:50px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="">
                        <p>M. Inv. No.:</p>
                        <input type="text" class="form-control" id="invoice_no" name="invoice_no"   style="height:50px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="">
                        <p>M. AOD. No.:</p>
                        <input type="text" class="form-control" id="m_aod_no" name="m_aod_no"   style="height:50px;font-size:18px;">
                    </div>
                </div>
            </div>
            <br>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
            <input type="hidden" name="invoice_id" id="invoice_id" value="">
            <input type="hidden" name="return_id[]" value="" id="purchase_return">
                <div class="col-sm-12">
					<div class="table-responsive">
						<table class="table table-condensed table-bordered table-th-green text-center table-striped" id="deliver_entry_table">
							<thead>
								<tr>
                                    <th>##</th>
									<th>Item Code</th>
									<th>Description</th>
									<th>ST</th>
                                    <th>Invoice QTY</th>
									<th>Balance Qty</th>
                                    <th>Issue Qty</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
					<hr/>
					
				</div>
                
            </div>
            
        </div>
        <div class="box box-solid" id="payment_rows_div"><!--box start-->
		<div class="box-body payment_row" style="background:black;color:skyblue;">
            <div class="row">
                <div class="col-md-12" style="float:right">
                    <button type="button" class="btn btn-lg btn-primary pull-right" id="delivery-button">SAVE</button>
                </div>
            </div>
		</div>
	</div>
    {!! Form::close() !!}   
    <input type="hidden" id="row_count" value="0"> 
    </div>
</section>
@endsection
@section('javascript')
<script>
    if ($("#search_invoice").length > 0) {
        $( "#search_invoice" ).autocomplete({
            source: function(request, response) {
                $.getJSON("/invoice/list", { location_id: $('input#location_id').val(), term: request.term }, response);
                },
            response: function(event,ui) {
                if (ui.content.length == 1)
                {
                    ui.item = ui.content[0];
                    if(ui.item.qty_available > 0){
                        $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                        $(this).autocomplete('close');
                    }
                } else if (ui.content.length == 0) {
                    swal('No invoice found')
                    .then((value) => {
                        $('input#search_invoice').select();
                    });
                }
            },
            select: function( event, ui ) {
                $(this).val(null);
                fill_invoice_details(ui.item.transaction_id);
            }
        })
        .autocomplete( "instance" )._renderItem = function( ul, item ) {
            var string =  "<div   style='font-size:18px;'>" + item.invoice_no;
            string += ' (' + item.payment_status + ')' + "<br> Total: " + item.total + "</div>";
            return $( "<li>" )
                .append(string)
                .appendTo( ul );
        };
    }
    function fill_invoice_details(transaction_id)
    {

		$.ajax({
			method: "GET",
			url: "/delivery-note/get-details/" + transaction_id,
			data: { 
					type: 'sell-return'},
			dataType: "json",
			success: function(result){
				if(result.success){
					$('table#deliver_entry_table tbody').empty().append(result.html_content);
					$('#invoice_id').val(result.invoice.id);
                    $('span.customer-code').text(result.account.account_no);
                    $('span.customer-name').text(result.account.account_name);
					$('input#search_invoice').focus().select();
					
				} else {
					swal(result.msg).then((value) => {
  						$('input#search_invoice').focus().select();
					});
				}
			}
		});
    }
    $('table#deliver_entry_table tbody').on('change', '.issue-quantity', function(){

        var tr = $(this).parents('tr');
        var qty = __read_number(tr.find('input.delivery-quantity'));
        var issue_qty = __read_number($(this));
        var balance_qty = qty - issue_qty;

        tr.find('span.balance_quantity').text(balance_qty);
        __write_number(tr.find('input.balance-quantity'), balance_qty);
    });
    $(document).on('keyup', '.issue-quantity', function() {
        var max  = $(this).attr("max");
        var value  = $(this).val();
    
        if(parseInt(value) > parseInt(max)) 
        {
            $('.error_1').show();
        }

        else if(parseInt(value) <= parseInt(max)) 
        {
            $('.error_1').hide();
        }
    });
    
    $('button#delivery-button').click(function () {
		//Check if product is present or not.
		if ($('table#deliver_entry_table tbody').find('.product_row').length <= 0) {
			toastr.warning('No invoice added');
			return false;
		}
		if ($('form#add_delivery_form').valid()) {
			var data = $('#add_delivery_form').serialize();
			var url = $('#add_delivery_form').attr('action');
			$.ajax({
				method: "POST",
				url: url,
				data: data,
				dataType: "json",
				success: function (result) {
					if (result.success == 1) {
						toastr.success(result.msg);

						reset_pos_form();

						//Check if enabled or not
						if (result.receipt.is_enabled) {
							pos_print(result.receipt);
						}

					} else {
						toastr.error(result.msg);
					}
				}
			});
		}
	});
    function reset_pos_form() {
        var id = __read_number($('#entry_no')) + 1;
        $('tr.product_row').remove();
        $('span.customer-code', 'span.customer-name').text('');
        $('input#entry_no').val(id);
        $('input#purchase_order_no').val('');
        $('input#invoice_no').val('');
        $('input#m_aod_no').val('');
    }

    function pos_print(receipt) {
        console.log(receipt)
        //If printer type then connect with websocket
        if (receipt.html_content != '') {
            //If printer type browser then print content
            $('#receipt_section').html(receipt.html_content);
            __currency_convert_recursively($('#receipt_section'));
            setTimeout(function () { window.print(); }, 1000);
        }
    }
    var searchIDs = [];
    $(document).on('click', 'tr.product_row', function(){
        var tr = $(this);
        tr.find('#check-box').attr('checked', true);
        if(tr.find('#check-box').is(":checked")) 
        {
            searchIDs.push(tr.find('#check-box').val());
        }
        else
        {
            searchIDs.splice(searchIDs.indexOf(tr.find('#check-box').val()), 1)
        }
        $('#purchase_return').val(searchIDs);
    });
    
    $(document).on('change', '#check-box', function(){
        if($(this).is(":checked")) 
        {
            searchIDs.push($(this).val());
        }
        else
        {
            searchIDs.splice(searchIDs.indexOf($(this).val()), 1)
        }
        $('#purchase_return').val(searchIDs);
    });
</script>
@endsection
        
