$(document).ready(function () {

	$('form').on('keyup keypress', function (e) {
		var keyCode = e.keyCode || e.which;
		if (keyCode === 13) {
			e.preventDefault();
			return false;
		}
	});

	//For edit pos form
	if ($('form#edit_pos_sell_form').length > 0) {
		pos_total_row();
		pos_form_obj = $('form#edit_pos_sell_form');
	} else {
		pos_form_obj = $('form#add_pos_sell_form');
	}
	$("#search_product").autocomplete({
		source: function (request, response) {
			$.getJSON("/invoices/products/list", { location_id: $('select#location_id').val(), term: request.term }, response);
		},
		minLength: 2,
		response: function (event, ui) {
			if (ui.content.length == 1) {
				ui.item = ui.content[0];
				if (ui.item.qty_available > 0) {
					$(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
					$(this).autocomplete('close');
				}
			} else if (ui.content.length == 0) {
				swal(LANG.no_products_found)
					.then((value) => {
						$('input#search_product').select();
					});
			}
		},
		focus: function (event, ui) {
			if (ui.item.qty_available <= 0) {
				return false;
			}
		},
		select: function (event, ui) {
			// if (ui.item.enable_stock != 1 || ui.item.qty_available > 0) {
				$(this).val(null);
				var location_id = $('select#location_id').val();
				// pos_product_row(ui.item.variation_id, 1);
				$.ajax({
					method: "POST",
					url: '/getPromotionRow',
					data: { product_id: ui.item.product_id, location_id: location_id },
					dataType: "json",
					success: function (result) {
						if (result.showModel == true) {
							swal({
								title: 'Promotion Alert',
								text: 'If customer buy ' + result.buy_product_quantity + ' of this product, They can get ' + result.get_promotion_quantity + ' of ' + result.get_product_name + ', is customer agree with this promotion?',
								icon: "info",
								buttons: true,
								dangerMode: false,
							}).then((ifAgree) => {
								if (ifAgree) {
									pos_product_row(result.product_id, result.buy_product_quantity);
									setTimeout(
										function () {
											pos_product_row(result.get_promotion_id, result.get_promotion_quantity);
										}, 500);
								}
								else {
									pos_product_row(result.product_id, 1);
								}
							});
						} else {
							if (result.success == true) {
								pos_product_row(result.product_id, 1);
								setTimeout(
									function () {
										pos_product_row(result.get_promotion_id, result.get_promotion_quantity);
									}, 500);
							} else {
								pos_product_row(result.product_id, 1);
							}
						}

					}
				});
			// } else {
			// 	alert(LANG.out_of_stock);
			// }
		}
	})
		.autocomplete("instance")._renderItem = function (ul, item) {
			if (item.enable_stock == 1 && item.qty_available <= 0) {

				var string = '<li class="ui-state-disabled" style="font-size:18px;">' + item.name;
				if (item.type == 'variable') {
					string += '-' + item.variation;
				}
				string += ' (' + item.sub_sku + ')' + "<br> Price: " + item.selling_price + ' (Out of stock) </li>';
				return $(string).appendTo(ul);
			} else {

				var string = "<div  style='font-size:18px;'>" + item.name;
				if (item.type == 'variable') {
					string += '-' + item.variation;
				}
				string += ' (' + item.sub_sku + ')' + "<br> Price: " + item.selling_price + "</div>";
				return $("<li>")
					.append(string)
					.appendTo(ul);
			}
		};





	//Remove row on click on remove row
	$('table#pos_table tbody').on('click', 'i.pos_remove_row', function () {
		swal({
			title: LANG.sure,
			icon: "warning",
			buttons: true,
			dangerMode: true,
		}).then((willDelete) => {
			if (willDelete) {
				var id = $(this).attr('id');

				$(this).parents('#tr' + id).remove();

				

				pos_total_row();
			}
		});
	});


	//Direct sell submit
	sell_form = $('form#add_sell_form');
	if ($('form#edit_sell_form').length) {
		sell_form = $('form#edit_sell_form');
		pos_total_row();
	}
	sell_form_validator = sell_form.validate({
		
	});

	$('button#submit-sell').click(function () {
		//Check if product is present or not.
		if ($('table#pos_table tbody').find('.product_row').length <= 0) {
			toastr.warning(LANG.no_products_added);
			return false;
		}
		$(this).attr('disabled', true);
		if (sell_form.valid()) {
			sell_form.submit();
		}
	});


	//Press enter on search product to jump into last quantty and vice-versa
	$('#search_product').keydown(function (e) {
		var key = e.which;
		if (key == 9)  // the tab key code
		{
			e.preventDefault();
			if ($('#pos_table tbody tr').length > 0) {
				$('#pos_table tbody tr:last').find('input.pos_quantity').focus().select();
			};
		}
	});
	$('#pos_table').on('keypress', 'input.pos_quantity', function (e) {
		var key = e.which;
		var row = $(this).closest('tr');
		
		if (key == 13)  // the enter key code
		{

			row.find('#unit_id').focus().select();
			// $('#select-store').trigger('click');
		}
	});
	$('#pos_table').on('keypress', 'input#unit_id', function (e) {
		var key = e.which;
		var row = $(this).closest('tr');
		
		if (key == 13)  // the enter key code
		{

			$('input#search_product').focus().select();
			// $('#select-store').trigger('click');
		}
	});
});



var cells = new Array();
var cellSerial = new Array();
var exitSerial = new Array()
function pos_product_row(variation_id, quantity) {

	//Get item addition method
	var item_addtn_method = 0;
	var add_via_ajax = true;

	if ($('#item_addition_method').length) {
		item_addtn_method = $('#item_addition_method').val();
	}

	if (item_addtn_method == 0) {
		add_via_ajax = true;
	} else {

		//Search for variation id in each row of pos table
		$('#pos_table tbody').find('tr').each(function () {

			var row_v_id = $(this).find('.row_variation_id').val();
			var enable_sr_no = $(this).find('.enable_sr_no').val();
			var modifiers_exist = false;
			if ($(this).find('input.modifiers_exist').length > 0) {
				modifiers_exist = true;
			}

			if (row_v_id == variation_id && enable_sr_no !== '1' && !modifiers_exist) {
				add_via_ajax = false;

				//Increment product quantity
				qty_element = $(this).find('.pos_quantity');
				var qty = __read_number(qty_element);
				__write_number(qty_element, qty + 1);
				qty_element.change();

				round_row_to_iraqi_dinnar($(this));

				// $('input#search_product').focus().select();
			}
		});
	}

	if (add_via_ajax) {

		var product_row = $('input#row_count').val();
		var location_id = $('select#location_id').val();
		var type = $('select#vat_account_type').val();
		var is_direct_sell = false;
		if ($('input[name="is_direct_sale"]').length > 0 && $('input[name="is_direct_sale"]').val() == 1) {
			is_direct_sell = true;
		}

		$.ajax({
			method: "GET",
			url: "/aod_product_row/" + variation_id,
			data: { type:type,product_row: product_row, is_direct_sell: is_direct_sell, quantity: quantity },
			dataType: "json",
			success: function (result) {
				if (result.success) {
					console.log(result);
					var exit_product_id = $('input#exit_product_id').val();
					var this_row = $('table#pos_table tbody').find("tr").last();
					var productArray = exit_product_id.split(',').map(function(item) {
						return parseInt(item, 10);
					});
				// 	if(!productArray.includes(result.product.product_id))
				// 	{
						$('table#pos_table tbody').append(result.html_content).find('input.pos_quantity');
						cells.push(result.product.product_id);
				// 	}
				// 	else
				// 	{
				// 		var quanty = parseInt($('input.row_pos_quantity_'+result.product.product_id).val()) + 1;
				// 		var subTotal = result.product.distribution_price * quanty;
				// 		$('input.row_pos_quantity_'+result.product.product_id).val(quanty);
				// 		this_row.find('#pos_quantity').trigger('change');
				// 		$('input.pos_line_total_'+result.product.product_id).val(subTotal);
				// 		$('span.pos_line_total_text_'+ result.product.product_id).text(__currency_trans_from_en(subTotal, true));
				// 	}
					
					getID();
					//increment row count
					// $('table#pos_table tbody').append(result.html_content).find('input.pos_quantity');
					//increment row count
					$('input#row_count').val(parseInt(product_row) + 1);
					
					pos_each_row(this_row);
					pos_total_row();
					// if (result.enable_sr_no == '1') {
					// 	var new_row = $('table#pos_table tbody').find("tr").last();
					// 	new_row.find('.add-pos-row-description').trigger('click');
					// }
					round_row_to_iraqi_dinnar(this_row);
					__currency_convert_recursively(this_row)

					$('#pos_table tbody tr:last').find('input.pos_quantity').focus().select();

					//Used in restaurant module
					if (result.html_modifier) {
						$('table#pos_table tbody').find("tr").last().find("td:first").append(result.html_modifier);
					}

				} else {
					swal(result.msg).then((value) => {
						$('input#search_product').focus().select();
					});
				}
			}
		});
	}
}

function getID(){
	var str='';
	var ser='';
	var exSe='';
	for (i=0;i<cells.length;i++) 
	{ 
		str += cells[i] + ",";  // adding each element with key number to variable
	} 
	for (i=0;i<cellSerial.length;i++) 
	{ 
		ser += cellSerial[i] + ",";  // adding each element with key number to variable
	} 
	for (i=0;i<exitSerial.length;i++) 
	{ 
		exSe += exitSerial[i] + ",";  // adding each element with key number to variable
	} 
	document.getElementById('exit_product_id').value = str;
	document.getElementById('exit_serial').value = exSe;
}



function pos_total_row() {
	var total_quantity = 0;
	var price_total = 0;

	$('table#pos_table tbody tr').each(function () {
		total_quantity = total_quantity + __read_number($(this).find('input.pos_quantity'));
		price_total = price_total + __read_number($(this).find('input.pos_line_total'));
	});

	//Go through the modifier prices.
	$('input.modifiers_price').each(function () {
		price_total = price_total + __read_number($(this));
	});

	//updating shipping charges
	$('span#shipping_charges_amount').text(__currency_trans_from_en(__read_number($('input#shipping_charges_modal')), false));


	$('span.total_quantity').each(function () {
		$(this).html(__number_f(total_quantity));
	});

	//$('span.unit_price_total').html(unit_price_total);
	$('span.price_total').html(__currency_trans_from_en(price_total, false));

	calculate_billing_details(price_total);
}




function isValidPosForm() {
	flag = true;
	$('span.error').remove();

	if ($('select#customer_id').val() == null) {
		flag = false;
		error = '<span class="error">' + LANG.required + '</span>';
		$(error).insertAfter($('select#customer_id').parent('div'));
	}

	if ($('tr.product_row').length == 0) {
		flag = false;
		error = '<span class="error">' + LANG.no_products + '</span>';
		$(error).insertAfter($('input#search_product').parent('div'));
	}

	return flag;
}





