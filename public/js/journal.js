$(document).ready(function () {
 if ($("#search_product").length > 0) {
        console.log(11)
        $("#search_product").autocomplete({
            source: base_path+"/general-journals/get_ledger",
            minLength: 2,
            response: function (event, ui) {
                if (ui.content.length == 0) {
                    var term = $(this).data('ui-autocomplete').term;
                    swal({
                        title: 'No Ledger Fount',
                        text: __translate('Add new Ledger', { 'term': term }),
                        buttons: [LANG.cancel, LANG.ok]
                    });
                }
            },
            select: function (event, ui) {
                $(this).val(null);
                get_journal_entry_row(ui.item.id);
            }
        })
            .autocomplete("instance")._renderItem = function (ul, item) {
                return $("<li  style='font-size:18px;'>").append("<div>" + item.text + "</div>").appendTo(ul);
            };
    }

    $(document).on('click', 'button#submit_journal_form', function (e) {

        e.preventDefault();
        
        if ($('table#journal_entry_table tbody tr').length <= 0) {
            toastr.warning('no entry added');
            $('input#search_product').select();
            return false;
        }

        if ($('form#add_journal_form').valid()) {
            var data = $('form#add_journal_form').serialize();
            var url = $('form#add_journal_form').attr('action');
            $.ajax({
                method: "POST",
                url: url,
                data: data,
                dataType: "json",
                success: function (result) {
                    if (result.success == 1) {
                        toastr.success(result.msg);

                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
        }
    });


    function get_journal_entry_row(ledger_id) {

        if (ledger_id) {
            var row_count = $('#row_count').val();
            $.ajax({
                method: "POST",
                url: base_path+'/general-journals/get_journal_entry_row',
                dataType: "html",
                data: { 'ledger_id': ledger_id, 'row_count': row_count },
                success: function (result) {
                    $(result).find('.purchase_quantity').each(function () {

                        row = $(this).closest('tr');
                        $('table#journal_entry_table tbody').append(row);
                        row.find('input.purchase_quantity').focus();
                        
                    
                    });
                    if ($(result).find('.purchase_quantity').length) {
                        $('#row_count').val($(result).find('.purchase_quantity').length + parseInt(row_count));
                    }
                    
                }
            });
        }
    }

    $(document).on('change', '.ledger_debit', function () {

        var row = $(this).closest('tr');
        var debit = __read_number($(this), true);
        update_debit_total();

    });

    function update_debit_total()
    {
        var total_debit = 0;

        $('#journal_entry_table tbody').find('tr').each(function () {
            total_debit += __read_number($(this).find('.ledger_debit'), true);
        });

        $('span.debit_total_text').text(__currency_trans_from_en(total_debit, true, true));
        __write_number($('input#debit_total_input'), total_debit, true);
    }

    $(document).on('change', '.ledger_credit', function () {

        var row = $(this).closest('tr');
        var credit = __read_number($(this), true);
        update_credit_total();

    });

    function update_credit_total()
    {
        var total_credit = 0;

        $('#journal_entry_table tbody').find('tr').each(function () {
            total_credit += __read_number($(this).find('.ledger_credit'), true);
        });

        $('span.credit_total_text').text(__currency_trans_from_en(total_credit, true, true));
        __write_number($('input#credit_total_input'), total_credit, true);
    }

});