$(document).ready(function () {

    function get_purchase_entry_row(product_id, variation_id) {

        if (product_id) {
            var row_count = $('#row_count').val();
            var account_type = $('#vat_type_input').val();
            var exchange = $('select#type-dd').val();
            var type = $('#stock_type').val();
            $.ajax({
                method: "POST",
                url: '/product-setting/get-entry-row',
                dataType: "html",
                data: { 'product_id': product_id, 'row_count': row_count, 'variation_id': variation_id, 'account_type' : account_type, 'type':type},
                success: function (result) {
                    $(result).find('.purchase_quantity').each(function () {

                        row = $(this).closest('tr');
                        $('#purchase_entry_table tbody').append(update_purchase_entry_row_values(row));
                        
                        
                    });
                    if ($(result).find('.purchase_quantity').length) {
                        $('#row_count').val($(result).find('.purchase_quantity').length + parseInt(row_count));
                    }
                }
            });
        }
    }

    if ($("#search_product").length > 0) {
        $("#search_product").autocomplete({
            source: "/product-setting/get-products?type="+$('#type-dd').val(),
            minLength: 2,
            response: function (event, ui) {
                if (ui.content.length == 1) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                } else if (ui.content.length == 0) {
                    var term = $(this).data('ui-autocomplete').term;
                    swal({
                        title: LANG.no_products_found,
                        text: __translate('add_name_as_new_product', { 'term': term }),
                        buttons: [LANG.cancel, LANG.ok]
                    }).then((value) => {
                        if (value) {
                            var container = $(".quick_add_product_modal");
                            $.ajax({
                                url: '/products/quick_add?product_name=' + term,
                                dataType: "html",
                                success: function (result) {
                                    $(container).html(result).modal('show');
                                }
                            });
                        }
                    });
                }
            },
            select: function (event, ui) {
                $(this).val(null);
                get_purchase_entry_row(ui.item.product_id, ui.item.variation_id);
            }
        })
            .autocomplete("instance")._renderItem = function (ul, item) {
                return $("<li>").append("<div>" + item.text + "</div>").appendTo(ul);
            };
    }

    function update_purchase_entry_row_values(row) {
        if (typeof row != 'undefined') {
            return row;
        }
    }

     $(document).on('click', '.remove_purchase_entry_row', function () {
        swal({
            title: LANG.sure,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((value) => {
            if (value) {
                $(this).closest('tr').remove();
            }
        });
    });

    $(document).on('click', 'button#submit_purchase_form', function (e) {

        e.preventDefault();
        
        if ($('table#purchase_entry_table tbody tr').length <= 0) {
            toastr.warning(LANG.no_products_added);
            $('input#search_product').select();
            return false;
        }

    

        if ($('form#add_purchase_form').valid()) {
            $('form#add_purchase_form').submit();
        }
    });
});