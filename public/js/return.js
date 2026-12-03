$(document).ready( function(){

	//For edit pos form
	if($('form#sell_return_form').length > 0){
		pos_total_row();
		pos_form_obj = $('form#sell_return_form');
	} else {
		pos_form_obj = $('form#add_pos_sell_form');
	}
	if($('form#sell_return_form').length > 0 || $('form#add_pos_sell_form').length > 0){
		initialize_printer();
	}

});
	if ($("#search_invoice").length > 0) {
		$( "#search_invoice" ).autocomplete({
			source: function(request, response) {
				$.getJSON("/invoice/list", { location_id: $('input#location_id').val(), term: request.term }, response);
				},
			minLength: 2,
			response: function(event,ui) {
				if (ui.content.length == 1)
				{
					ui.item = ui.content[0];
					if(ui.item.qty_available > 0){
						$(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
						$(this).autocomplete('close');
					}
				} else if (ui.content.length == 0) {
					swal(LANG.no_products_found)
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
			var string =  "<div style='font-size:22px;'>" + item.invoice_no;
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
				url: "/sell-returns/return-details/" + transaction_id,
				data: { 
						type: 'sell-return'},
				dataType: "json",
				success: function(result){
					console.log(result.html_content)
					if(result.success){

						var tax = result.invoice.final_total - result.invoice.tax_before_total;
						$('table#purchase_entry_table tbody').append(result.html_content);
						$('span#customer_name').text(result.invoice.customer.account_name);
						$('input#referenceNo').val(result.invoice.invoice_no);
						
						$("#tra_id").val(result.invoice.id);
						$('span#total_subtotal_return').text(__currency_trans_from_en(result.invoice.tax_before_total, false, true));
						$('input#total_subtotal_input_return').val(result.invoice.tax_before_total);
						$('span#total_tax').text(__currency_trans_from_en(tax, false, true));
						if(result.invoice.credit_type == 'Y')
						{
							$('input#total_tax').val(result.invoice.tax_amount);
						}
						else
						{
							$('input#total_tax').val(0);
						}
						
						$('#grand_total_hidden_return').val(result.invoice.final_total);
						$('span#total_return').text(__currency_trans_from_en(result.invoice.final_total, false, true));
						
						
					} else {
						swal(result.msg).then((value) => {
							$('input#search_invoice').focus().select();
						});
					}
				}
			});

	}
