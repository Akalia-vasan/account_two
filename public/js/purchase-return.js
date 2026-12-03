$(document).ready(function () {
    if ($("#search_ref").length > 0) {
        $("#search_ref").autocomplete({
            source: "/returns/get_purchase",
            minLength: 2,
            response: function (event, ui) {
                if (ui.content.length == 1) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                } else if (ui.content.length == 0) {
                    var term = $(this).data('ui-autocomplete').term;
                    swal({
                        title: 'No purchase Fount',
                        text: __translate('add_name_as_new_product', { 'term': term }),
                        buttons: [LANG.cancel, LANG.ok]
                    });
                }
            },
            select: function (event, ui) {
                $(this).val(null);
                get_purchase_entry_row(ui.item.product_id);
            }
        })
            .autocomplete("instance")._renderItem = function (ul, item) {
                return $("<li>").append("<div>" + item.text + "</div>").appendTo(ul);
            };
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
    $(document).on('keyup', '.purchase_quantity', function() {
        var min  = $(this).attr("min");
        var max  = $(this).attr("max");
        var value  = $(this).val();
        var tr = $(this).parents('tr');
        if(parseInt(value) < parseInt(min) || isNaN(parseInt(value))) 
        {
            tr.find('.error_1').show();
            tr.find('.error_2').hide();
            tr.find('#check-box').attr('checked', false);
            tr.find('#check-box').attr('disabled', true);
            searchIDs.splice(searchIDs.indexOf(tr.find('#check-box').val()), 1)
        }
    
        else if(parseInt(value) > parseInt(max)) 
        {
            tr.find('.error_1').hide();
            tr.find('.error_2').show();
            tr.find('#check-box').attr('checked', false);
            tr.find('#check-box').attr('disabled', true);
            searchIDs.splice(searchIDs.indexOf(tr.find('#check-box').val()), 1)
        }

        else if(parseInt(value) <= parseInt(max) && parseInt(value) >= parseInt(min)) 
        {
            tr.find('.error_1').hide();
            tr.find('.error_2').hide();
            tr.find('#check-box').attr('disabled', false);
        }
        $('#purchase_return').val(searchIDs);
    });

     $(document).on('keyup blur', '.purchase_quantity', function () {

        var row = $(this).closest('tr');
        var quantity = __read_number($(this), true);
        var purchase_before_tax = __read_number(row.find('input.purchase_cost'), true);
        var purchase_after_tax = __read_number(row.find('input.purchase_unit_cost_after_tax'), true);
        var sub_total_after_tax = quantity * purchase_before_tax;

        row.find('.row_subtotal').text(__currency_trans_from_en(sub_total_after_tax, false, true));
        __write_number(row.find('input.row_subtotal_hidden'), sub_total_after_tax, true);

        row.find('.row_subtotal_after_tax').text(__currency_trans_from_en(sub_total_after_tax, false, true));
        __write_number(row.find('input.row_subtotal_after_tax_hidden'), sub_total_after_tax, true);

        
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
    
    function calculate_total_amount(id)
    {
        var total = 0;
        $('table#purchase_entry_table tbody tr input[type="checkbox"]:checked').each(function() {
            // Get the value (or text) from a specific cell/input inside the row
            var rowValue = __read_number($(this).closest('tr').find('.row_subtotal_hidden'), true);
            total += parseFloat(rowValue) || 0;
        });
        var total_tax = __read_number($('input#total_tax'), true);
        var tax_amount = (total_tax/100) * total;
	    var grandtottal = total + tax_amount;

	    $('span#total_tax').text(__currency_trans_from_en(tax_amount, false, true));
	
         $('span#total_subtotal_return').text(__currency_trans_from_en(total, true, true));
        __write_number($('input#grand_total_hidden_return'), grandtottal, true);
        __write_number($('input#total_subtotal_input_return'), total, true);
        $('span#total_return').text(__currency_trans_from_en(grandtottal, true, true));
        
    }
});