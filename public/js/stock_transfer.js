$(document).ready( function () {
	//Add products
    if($( "#search_product_for_srock_adjustment" ).length > 0){
        //Add Product
		$( "#search_product_for_srock_adjustment" ).autocomplete({
			source: function(request, response) {
	    		$.getJSON(base_path+"/stock-transfer/products/list", { location_id: $('#location_id').val(), term: request.term }, response);
	  			},
			minLength: 2,
			response: function(event,ui) {
				console.log(ui.content.length)
				if (ui.content.length == 1) 
				{
					ui.item = ui.content[0];
					if(ui.item.qty_available > 0){
						$(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
						$(this).autocomplete('close');
					}
				} else if (ui.content.length == 0)
		            {
		                swal(LANG.no_products_found)
		            }
			},
			focus: function( event, ui ) {
				if(ui.item.qty_available <= 0){
					return false;
				}
			},
			select: function( event, ui ) {
				// if(ui.item.qty_available > 0){
				// 	console.log(52526)
					$(this).val(null);
	    			stock_transfer_product_row(ui.item.product_id);
				// } else{
				// 	alert(LANG.out_of_stock);
				// }
			}
		})
		.autocomplete( "instance" )._renderItem = function( ul, item ) {
			if(item.qty_available <= 0){
				
				var string = '<li class="ui-state-disabled"  style="font-size:18px">'+ item.name;
				if(item.type == 'variable'){
	        		string += '-' + item.variation;
	        	}
	        	string += ' (' + item.sub_sku + ') (Out of stock) </li>';
	            return $(string).appendTo(ul);
			} 
	        else {
	        	var string =  "<div  style='font-size:18px'>" + item.name;
	        	if(item.type == 'variable'){
	        		string += '-' + item.variation;
	        	}
	        	string += ' (' + item.sub_sku + ') </div>';
	    		return $( "<li>" )
	        		.append(string)
	        		.appendTo( ul );
	        }
	    }
    }

    $('select#location_id').change(function(){
		if($(this).val()){
			$( "#search_product_for_srock_adjustment" ).removeAttr('disabled')
		} else {
			$( "#search_product_for_srock_adjustment" ).attr('disabled', 'disabled')
		}
		$('table#stock_adjustment_product_table tbody').html('');
		$('#product_row_index').val(0);
	});

	$(document).on( 'change', 'input.product_quantity', function(){
		update_table_row( $(this).closest('tr') );
	});
	$(document).on( 'change', 'input.product_unit_price', function(){
		update_table_row( $(this).closest('tr') );
	});

	$(document).on( 'click', '.remove_product_row', function(){
		swal({
          title: LANG.sure,
          icon: "warning",
          buttons: true,
          dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
            	$(this).closest('tr').remove();
				update_table_total();
            }
        });
	});
    jQuery.validator.addMethod("notEqual", function(value, element, param) {
	  return this.optional(element) || value != param;
	}, "Please select different location");

    $('form#stock_transfer_form').validate({
    	rules: {
		    transfer_location_id: { 
		    	notEqual: function(){
		    		return $('select#location_id').val();
		    	} 
		    }
		  }
    });
    $('#save_stock_transfer').click( function(e){
    	e.preventDefault();

    	if($('table#stock_adjustment_product_table tbody').find('.product_row').length <= 0){
			toastr.warning(LANG.no_products_added);
			return false;
		}
    	if($('form#stock_transfer_form').valid()){
    		$('form#stock_transfer_form').submit();
    	} else {
    		return false;
    	}
    });

    $('#product_sr_date_filter').daterangepicker(
		dateRangeSettings,
		function (start, end) {
			$('#product_sr_date_filter span').html(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
			facility_table.ajax.reload();
		}
	);
	$('#product_sr_date_filter').on('cancel.daterangepicker', function(ev, picker) {
		$('#product_sr_date_filter').html('<i class="fa fa-calendar"></i> {{ __("messages.filter_by_date") }}');
		facility_table.ajax.reload();
	});
	var ajax_url = "{{action('StockTransferController@index')}}";
	facility_table = $('#facility_table').DataTable({
		processing: true,
		serverSide: true,
		aaSorting: [[0, 'desc']],
		"ajax": {
			"url": '/stock-transfer',
			"data": function ( d ) {
				var start = $('#product_sr_date_filter').data('daterangepicker').startDate.format('YYYY-MM-DD');
				var end = $('#product_sr_date_filter').data('daterangepicker').endDate.format('YYYY-MM-DD');
				d.start_date = start;
				d.end_date = end;
			}
		},
		columnDefs: [{
			"targets": [0,5,6],
			"orderable": false,
			"searchable": false
		}],
		language: {
				paginate: {
					previous: '<i class="fa fa-chevron-left"></i>', // Icon for previous page
					next: '<i class="fa fa-chevron-right"></i>' // Icon for next page
				},
			},

		columns: [
			{ data: 'action', name: 'action' },
			{ data: 'transaction_date', name: 'transaction_date' },
			{ data: 'ref_no', name: 'ref_no' },
			{ data: 'location_from', name: 'l1.name' },
			{ data: 'location_to', name: 'l2.name' },
			{ data: 'final_total', name: 'final_total' },
			{ data: 'view', name: 'view' }
		],
		"fnDrawCallback": function (oSettings) {
			__currency_convert_recursively($('#facility_table'));
		},
		createdRow: function (row, data, dataIndex) {
			$(row).attr('class', 'clickable_td');
			$(row).attr('data-id', data.id);
			$(row).attr('data-status', data.status);
		}
	});
	$('#product_sr_date_filter').change(function () {
		facility_table.ajax.reload();
	});
    var detailRows = [];

    $('#facility_table tbody').on( 'click', '.view_stock_transfer', function () {
        var tr = $(this).closest('tr');
        var row = facility_table.row( tr );
        var idx = $.inArray( tr.attr('id'), detailRows );
 
        if ( row.child.isShown() ) {
            $(this).find('i').removeClass( 'fa-eye' ).addClass('fa-eye-slash');
            row.child.hide();
 
            // Remove from the 'open' array
            detailRows.splice( idx, 1 );
        }
        else {
            $(this).find('i').removeClass( 'fa-eye-slash' ).addClass('fa-eye');

            row.child( get_stock_transfer_details( row.data() ) ).show();
 
            // Add to the 'open' array
            if ( idx === -1 ) {
                detailRows.push( tr.attr('id') );
            }
        }
    } );

    // On each draw, loop over the `detailRows` array and show any child rows
    facility_table.on( 'draw', function () {
        $.each( detailRows, function ( i, id ) {
            $('#'+id+' .view_stock_transfer').trigger( 'click' );
        } );
    } );

    //Delete Stock Transfer
    $(document).on('click', 'button.delete_stock_transfer', function(){
    	swal({
          title: LANG.sure,
          icon: "warning",
          buttons: true,
          dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
            	var href = $(this).data('href');
            	$.ajax({
					method: "DELETE",
					url: href,
					dataType: "json",
					success: function(result){
						if(result.success){
							toastr.success(result.msg);
							stock_transfer_table.ajax.reload();
						} else {
							toastr.error(result.msg);
						}
					}
				});
            }
        });
    });
});

function stock_transfer_product_row(variation_id){
	var row_index = parseInt($('#product_row_index').val());
	var location_id = $('select#location_id').val();
	$.ajax({
		method: "POST",
		url: base_path+"/stock-transfer/get_product_row",
		data: {row_index: row_index, variation_id: variation_id, location_id: location_id},
		dataType: "html",
		success: function(result){
			$('table#stock_adjustment_product_table tbody').append(result);
			update_table_total();
			$('#product_row_index').val( row_index + 1);
		}
	});
}

function update_table_total(){
	var table_total = 0;
	$('table#stock_adjustment_product_table tbody tr').each( function(){
		var this_total = parseFloat(__read_number($(this).find('input.product_line_total')));
		if(this_total){
			table_total += this_total;
		}
	});
	$('input#total_amount').val(table_total);
	$('span#total_adjustment').text(__number_f(table_total));
}

function update_table_row( tr ){
	var quantity = parseFloat( __read_number(tr.find('input.product_quantity')));
	var unit_price = parseFloat( __read_number(tr.find('input.product_unit_price')));
	var row_total = 0;
	if( quantity && unit_price){
		row_total = quantity * unit_price;
	}
	tr.find('input.product_line_total').val(__number_f(row_total));
	$('span.product_line_total').text(__number_f(row_total));
	
	update_table_total();
}

function get_stock_transfer_details(rowData){
	var div = $('<div/>')
        .addClass( 'loading' )
        .text( 'Loading...' );
    $.ajax( {
        url: '/stock-transfer/' + rowData.DT_RowId,
        dataType: 'html',
        success: function ( data ) {
			console.log(data)
            div
                .html( data )
                .removeClass( 'loading' );
        }
    } );
 
    return div;
}