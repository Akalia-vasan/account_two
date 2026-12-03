$(document).ready(function () {

    $(document).on('change', 'select#product_select', function() {

        var tr = $('.addProductBtn').parents('tr');
        var previousRow = $('.addProductBtn').closest('tr').prev('tr');
        var balanceQty = __read_number(previousRow.find('input.balance_qty'));
        
        $('table#production_stage1_table tbody tr:last').before(
            '<tr class="new-product-row">'+
            '<td style="border:1px solid black;font-size:15px;">' + $(this).find('option:selected').text() + '<button type="button" class="btn btn-sm btn-danger remove-product" style="width:20px !important;height:20px;font-size:14px;">X</button></td>' +
            '<input type="hidden" class="form-control" name="stock_one[' + $(this).find('option:selected').val() + '][product_id]" value="' + $(this).find('option:selected').val() + '"></input>'+
            '<td style="border:1px solid black;font-size:15px;text-align:right"><input type="hidden" name="stock_one[' + $(this).find('option:selected').val() + '][opening_balance]" value="0"></td>' +
            '<td style="border:1px solid black;font-size:15px;text-align:right"><input type="text" class="form-control rcd_qty" name="stock_one[' + $(this).find('option:selected').val() + '][rcd_quantity]" value="0"></td>' +
            '<td style="border:1px solid black;font-size:15px;text-align:right"><input type="text" class="form-control production_qty" name="stock_one[' + $(this).find('option:selected').val() + '][pro_quantity]" value="0"></td>' +
             '<td style="border:1px solid black;font-size:15px;text-align:right"><input type="text" class="form-control waste_qty" data-id="147" name="stock_one[' + $(this).find('option:selected').val() + '][waste]" value="0"></td>' +
            '<td style="border:1px solid black;font-size:15px;text-align:right"><input class="form-control balance_qty" name="stock_one[' + $(this).find('option:selected').val() + '][finished_balance]" value="' + balanceQty + '" readonly>'+
            '</td>' +
            '</tr>'
        );
        $('#addProductModal').modal('hide');

    });

    $(document).on('click', 'button.add_product_btn', function() {
        var data = $('form#manufature_product_add_form').serialize();
        var url = $('form#manufature_product_add_form').attr('action');
        $.ajax({
            method: "POST",
            url: url,
            data: data,
            dataType: "json",
            success: function (result) {
                if (result.success == 1) {
                    $('table#master_roll_table tbody tr:last').before(
                    '<tr>'+
                        '<td style="border:1px solid black;font-size:15px;">'+result.data.name+''+
                            '<input type="hidden" name="productions['+result.data.id+'][product_id]" value="'+result.data.id+'" class="form-control">'+
                        '</td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;">'+
                            '<input type="text" name="productions['+result.data.id+'][opening_balance]" value="0" class="form-control available_stock" readonly>'+
                        '</td>'+
                        '<td style="border:1px solid black;font-size:15px;"><input type="text" name="productions['+result.data.id+'][rcd_quantity]" value="" class="form-control receive-weight" ></td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;"><input type="text" name="productions['+result.data.id+'][pro_weight]" value="" class="form-control production-weight"></td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;"><input type="text" name="productions['+result.data.id+'][pro_quantity]" value="" class="form-control production-pices"></td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;"><input type="text" name="productions['+result.data.id+'][transfer_quantity]" value="" class="form-control transfer-quantity"></td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;"><input type="text" name="productions['+result.data.id+'][stock_transfer_quantity]" value="" class="form-control stock-transfer-quantity"></td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;"><input type="text" name="productions['+result.data.id+'][upk_quantity]" value="" class="form-control loose-quantity"></td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;"><input type="text" name="productions['+result.data.id+'][waste]" value="" class="form-control waste-weight"></td>'+
                        '<td style="border:1px solid black;font-size:15px;text-align:right;"><input type="text" name="productions['+result.data.id+'][finished_balance]" value="" class="form-control qty-available" readonly></td>'+
                    '</tr>'
                    );
                    $('#manufature_product_add_form')[0].reset();
                    $('#addNewProductModal').modal('hide');
                    toastr.success(result.msg);
                    
                   

                } else {
                    toastr.error(result.msg);
                }
            }
        });
    });    

    $(document).on('click', '.remove-product', function() {
        $(this).closest('tr').remove();
    });

    $(document).on('keyup blur', 'input.production_qty', function () {
        var tr = $(this).closest('tr');
        var previousRow = $(this).closest('tr').prev('tr');
       
        
        var totalProduction = __read_number(previousRow.find('input.balance_qty')) || 0;
        var rcdQty = __read_number(tr.find('input.rcd_qty')) || 0;
        var currentProduction = __read_number($(this)) || 0;
        var wasteQty = __read_number(tr.find('input.waste_qty')) || 0;
        var balanceQty = (totalProduction + rcdQty) - currentProduction - wasteQty;
        __write_number(tr.find('input.balance_qty'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.waste_qty', function () {
        var tr = $(this).closest('tr');
        var previousRow = $(this).closest('tr').prev('tr');
        
        
        var totalProduction = __read_number(previousRow.find('input.balance_qty'));
        var rcdQty = __read_number(tr.find('input.rcd_qty')) || 0;
        var currentProduction = __read_number(tr.find('input.production_qty'));
        var wasteQty = __read_number($(this)) || 0;
        var balanceQty = (totalProduction + rcdQty) - currentProduction - wasteQty;
        __write_number(tr.find('input.balance_qty'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.issued_qty', function () {
        var tr = $(this).closest('tr');
       
        var totalProduction = __read_number(tr.find('input.opened_qty'));
        var rcdQty = __read_number(tr.find('input.rcd_qty')) || 0;
        var currentProduction = __read_number($(this));
        var wasteQty = __read_number(tr.find('input.wte_qty')) || 0;
        var balanceQty = (totalProduction + rcdQty) - currentProduction - wasteQty;
        __write_number(tr.find('input.avilable_qty'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.wte_qty', function () {
        var tr = $(this).closest('tr');
       
        var totalProduction = __read_number(tr.find('input.opened_qty'));
        var rcdQty = __read_number(tr.find('input.rcd_qty')) || 0;
        var currentProduction = __read_number(tr.find('input.issued_qty'));
        var wasteQty = __read_number($(this)) || 0;
        var balanceQty = (totalProduction + rcdQty) - currentProduction - wasteQty;
        __write_number(tr.find('input.avilable_qty'), balanceQty, false, 2);

        var product = $(this).data('id');
        console.log(product, product === 147)
        if (product === 147)
        {
            __write_number($('input#waste_one_166'), wasteQty, false, 2);
            $('.pro_one_waste').trigger('change');
        }
        else if (product == 338)
        {
            __write_number($('input#waste_one_353'), wasteQty, false, 2);
            $('.pro_one_waste').trigger('change');
        }
        else if (product == 337)
        {
            __write_number($('input#waste_one_163'), wasteQty, false, 2);
            $('.pro_one_waste').trigger('change');
        }
        else 
        {
            __write_number($('input#waste_one_164'), wasteQty, false, 2);
            $('.pro_one_waste').trigger('change');
        }
        
    });

    $(document).on('keyup blur', 'input.rcd_qty', function () {
        var tr = $(this).closest('tr');
       
        var totalProduction = __read_number(tr.find('input.opened_qty'));
        var rcdQty = __read_number($(this)) || 0;
        var currentProduction = __read_number(tr.find('input.issued_qty'));
        var wasteQty = __read_number(tr.find('input.wte_qty')) || 0;
        var balanceQty = (totalProduction + rcdQty) - currentProduction - wasteQty;
        __write_number(tr.find('input.avilable_qty'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.balance_qty', function () {
        var tr = $(this).closest('tr').next('tr');
         var totalProduction = __read_number($(this));
         var rcdQty = __read_number(tr.find('input.rcd_qty')) || 0;
        var currentProduction = __read_number(tr.find('input.production_qty'));
        var wasteQty = __read_number(tr.find('input.waste_qty')) || 0;
        var balanceQty = (totalProduction + rcdQty) - currentProduction - wasteQty;
        __write_number(tr.find('input.balance_qty'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.production-weight', function () {
        var tr = $(this).closest('tr');
        var totalProduction = __read_number(tr.find('input.available_stock'));
        var wasteQty = __read_number(tr.find('input.waste-weight')) || 0;
        var receiveWeight = __read_number(tr.find('input.receive-weight')) || 0;
        var stockTransferWeight = __read_number(tr.find('input.stock-transfer-quantity')) || 0;
        var currentProduction = __read_number($(this));
        var balanceQty = (totalProduction + receiveWeight) - currentProduction - wasteQty - stockTransferWeight;
        __write_number(tr.find('input.qty-available'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.receive-weight', function () {
        var tr = $(this).closest('tr');
        var totalProduction = __read_number(tr.find('input.available_stock'));
        var wasteQty = __read_number(tr.find('input.waste-weight')) || 0;
         var productionQty = __read_number(tr.find('input.production-weight')) || 0;
          var stockTransferWeight = __read_number(tr.find('input.stock-transfer-quantity')) || 0;
        var received = __read_number($(this));
        var balanceQty = (totalProduction + received) - productionQty - wasteQty - stockTransferWeight;
        __write_number(tr.find('input.qty-available'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.waste-weight', function () {
        var tr = $(this).closest('tr');
        var totalProduction = __read_number(tr.find('input.available_stock'));
        var wasteQty = __read_number($(this)) || 0;
         var productionQty = __read_number(tr.find('input.production-weight')) || 0;
         var stockTransferWeight = __read_number(tr.find('input.stock-transfer-quantity')) || 0;
        var received = __read_number(tr.find('input.receive-weight')) || 0;
        var balanceQty = (totalProduction + received) - productionQty - wasteQty - stockTransferWeight;
        __write_number(tr.find('input.qty-available'), balanceQty, false, 2);
    });
    $(document).on('keyup blur', 'input.stock-transfer-quantity', function () {
        var tr = $(this).closest('tr');
        var totalProduction = __read_number(tr.find('input.available_stock'));
        var wasteQty = __read_number(tr.find('input.waste-weight')) || 0;
         var productionQty = __read_number(tr.find('input.production-weight')) || 0;
         var stockTransferWeight = __read_number($(this)) || 0;
        var received = __read_number(tr.find('input.receive-weight')) || 0;
        var balanceQty = (totalProduction + received) - productionQty - wasteQty - stockTransferWeight;
        __write_number(tr.find('input.qty-available'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.pack_rcd_quantity', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.pack_bf_quantity'))  || 0;
        var rcdQty = __read_number($(this)) || 0;
        var issueQty = __read_number(tr.find('input.pack_issued_quantity')) || 0;
        var balanceQty = bfQty + rcdQty - issueQty;

        __write_number(tr.find('input.pack_balance_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.pack_issued_quantity', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.pack_bf_quantity'))  || 0;
        var rcdQty = __read_number(tr.find('input.pack_rcd_quantity')) || 0;
        var issueQty = __read_number($(this)) || 0;
        var balanceQty = bfQty + rcdQty - issueQty;

        __write_number(tr.find('input.pack_balance_quantity'), balanceQty, false, 2);
    });


    $(document).on('keyup blur', 'input.loose_rcd_quantity', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.loose_bf_quantity'))  || 0;
        var rcdQty = __read_number($(this)) || 0;
        var issueQty = __read_number(tr.find('input.loose_transfer_quantity')) || 0;
        var balanceQty = bfQty + rcdQty - issueQty;

        __write_number(tr.find('input.loose_balance_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.loose_transfer_quantity', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.loose_bf_quantity'))  || 0;
        var rcdQty = __read_number(tr.find('input.loose_rcd_quantity')) || 0;
        var issueQty = __read_number($(this)) || 0;
        var balanceQty = bfQty + rcdQty - issueQty;

        __write_number(tr.find('input.loose_balance_quantity'), balanceQty, false, 2);
    });


    $(document).on('keyup change blur', 'input.pro_one_waste', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.waste_bf_quantity'))  || 0;
        var out_rc = __read_number(tr.find('input.out_recy'))  || 0;
        var in_rc = __read_number(tr.find('input.in_recy'))  || 0;
        var rcdQty = __read_number($(this)) || 0;
        var issueQty = __read_number(tr.find('input.pro_two_waste')) || 0;
        var balanceQty = (bfQty + rcdQty + issueQty + in_rc) - out_rc;

        __write_number(tr.find('input.waste_balance_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup change blur', 'input.pro_two_waste', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.waste_bf_quantity'))  || 0;
        var out_rc = __read_number(tr.find('input.out_recy'))  || 0;
        var in_rc = __read_number(tr.find('input.in_recy'))  || 0;
        var rcdQty = __read_number(tr.find('input.pro_one_waste')) || 0;
        var issueQty = __read_number($(this)) || 0;
        var balanceQty = (bfQty + rcdQty + issueQty + in_rc) - out_rc;

        __write_number(tr.find('input.waste_balance_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup change blur', 'input.out_recy', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.waste_bf_quantity'))  || 0;
        var out_rc = __read_number($(this)) || 0;
        var in_rc = __read_number(tr.find('input.in_recy'))  || 0;
        var rcdQty = __read_number(tr.find('input.pro_one_waste')) || 0;
        var issueQty = __read_number(tr.find('input.pro_two_waste'))  || 0;
        var balanceQty = (bfQty + rcdQty + issueQty + in_rc) - out_rc;

        __write_number(tr.find('input.waste_balance_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup change blur', 'input.in_recy', function () {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.waste_bf_quantity'))  || 0;
        var rcdQty = __read_number(tr.find('input.pro_one_waste')) || 0;
        var out_rc = __read_number(tr.find('input.out_recy'))  || 0;
        var in_rc = __read_number($(this)) || 0;
        var issueQty = __read_number(tr.find('input.pro_two_waste'))  || 0;
        var balanceQty = (bfQty + rcdQty + issueQty + in_rc) - out_rc;

        __write_number(tr.find('input.waste_balance_quantity'), balanceQty, false, 2);
    });

});