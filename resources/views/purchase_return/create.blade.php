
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
    {!! Form::open(['url' => action('PurchaseReturnController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_purchase_return_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table>
                <tbody>
                    <tr>
                        <td colspan="4">CREATE PURCHASE RETURN</td>
                    </tr>
                </tbody>
            </table>
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="">
                        <p>Reference No:</p>
                        <input type="text" class="form-control" id="purchase_no" name="purchase_no" required value="{{isset($ref_no) ? $ref_no : ''}}" style="font-size:16px;height:50px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="">
                        <p>Date:</p>
                        <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}" style="font-size:16px;height:50px;">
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
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_invoice', 'placeholder' => __('SEARCH GRN'), 'autofocus', 'style' => 'font-size:16px;height:50px;']); !!}
						</div>
					</div>
				</div>
            </div>
            <br>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
            <input type="hidden" name="purchase_id" id="purchase_id" value="">
            <input type="hidden" name="return_id[]" value="" id="purchase_return">
                <div class="col-sm-12">
					<div class="table-responsive">
						<table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
							<thead>
                                <tr>
                                    <th></th>
									<th>Des.</th>
									<th>Qty</th>
                                    <th>RTN qty </th>
                                    <!-- <th>Unit</th> -->
									<!-- <th>STR</th> -->
									<th>Rate</th>
                                    <th>Amount</th>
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
        <div class="row" style="display:flex;margin-top: 20px;">
            <div class="col-md-6" style="padding: 20px;">
                <div>
                    <label style="width: 40%;" for="returnType">Note</label>
                    <textarea class="form-control" placeholder="Note..." name="details" id="" cols="30"
                        rows="6"></textarea>
                </div>
            </div>
            <div class="col-md-6" style="background-color: #f9f9f9; border-radius: 5px; padding: 20px;">
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 10px;">
                    <label style="width: 30%;" for="returnType">Sub Total</label>
                    <span id="total_subtotal_return" class="display_currency"></span>
                    <!-- This is total before purchase tax-->
                    {!! Form::hidden('final_total', 0 , ['id' => 'grand_total_hidden_return']); !!}
                    <input type="hidden" id="total_subtotal_input_return" value=0  name="total_before_tax">
                    <!-- <input type="text" class="form-input" > -->
                </div>
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 10px;">
                    <label style="width: 30%;" for="returnType">Tax (18%)</label>
                    <span id="total_tax" class="display_currency"></span>
                    
                    <input type="hidden" class="form-control" id="total_tax" name="tax_amount">
                </div>
                
                <div style="display: flex; align-items: center; gap: 20px;">
                    <label style="width: 30%;" for="returnType">Grand Total</label>
                    <span id="grand_total_text_return" class="display_currency">0</span>
                </div>
            </div>
        </div>
		<div class="box-body payment_row" style="background:black;color:skyblue;">
            <div class="row">
                <div class="col-md-12" style="float:right">
                    <button type="button" class="btn btn-lg btn-primary pull-right" id="submit_purchase_return">SAVE</button>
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
<script src="{{asset('js/purchase-return.js')}}"></script>
<script>
    if ($("#search_invoice").length > 0) {
        $( "#search_invoice" ).autocomplete({
            source: function(request, response) {
                $.getJSON("/get-purchase-entry", { location_id: $('input#location_id').val(), term: request.term }, response);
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
            var string =  "<div style='font-size: 18px;'>" + item.text;
            string += ' (' + item.payment_status + ')' +"</div>";
            return $( "<li>" )
                .append(string)
                .appendTo( ul );
        };
    }
    function fill_invoice_details(transaction_id)
    {

		$.ajax({
			method: "POST",
			url: "/purchase-entry-row",
			data: { 
                transaction_id: transaction_id},
            dataType: "html",
			success: function(result){
                $('#purchase_id').val(transaction_id);
            $(result).find('.purchase_quantity').each(function () {
                console.log(111)
                row = $(this).closest('tr');
                
                $('table#purchase_entry_table tbody').append(update_purchase_entry_row_values(row));
            });
			}
		});
    }
    function update_purchase_entry_row_values(row) {
        console.log(row)
        if (typeof row != 'undefined') {
    
            var quantity = __read_number(row.find('.purchase_quantity'), true);
            var unit_cost_price = __read_number(row.find('.purchase_cost'), true);
            var row_subtotal_before_tax = quantity * (unit_cost_price);
            
            row.find('span.row_subtotal').text(__currency_trans_from_en(row_subtotal_before_tax, false, true));
            __write_number(row.find('input.row_subtotal_hidden'), row_subtotal_before_tax, true);
    
            return row;
        }
    }
    var searchIDs = [];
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

        calculate_total_amount($(this).val());
    });
    

    $(document).on('click', 'button#submit_purchase_return', function (e) {  
        e.preventDefault();
        //Check if product attr is present or not.
        
        if (searchIDs.length == 0) {
            toastr.warning('select return product');
            return false;
        }

        $('form#add_purchase_return_form').submit();
    });
    var total = 0;
    function calculate_total_amount(id)
    {
        console.log(searchIDs.indexOf(id));
        var row = $("tr[data-id='" + id + "']:first");
        var line_total = __read_number(row.find('.row_subtotal_hidden'), true);
        if(searchIDs.indexOf(id) != -1)
        {
            
    
            total += line_total;
            $('span#total_subtotal_return').text(__currency_trans_from_en(total, true, true));
            __write_number($('input#grand_total_hidden_return'), total, true);
            __write_number($('input#total_subtotal_input_return'), total, true);
            $('span#grand_total_text_return').text(__currency_trans_from_en(total, true, true));
        }
        else
        {
            total = total - line_total;
            $('span#total_subtotal_return').text(__currency_trans_from_en(total, true, true));
            __write_number($('input#grand_total_hidden_return'), total, true);
            __write_number($('input#total_subtotal_input_return'), total, true);
            $('span#grand_total_text_return').text(__currency_trans_from_en(total, true, true));
        }
    }
   
</script>
@endsection
        
