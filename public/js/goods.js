$(document).ready(function () {

    $(document).on('click', 'button#add-more-btn', function(){
        $countkey = $('.new-row').length;
        $('table#new_roll_product tbody tr:last').after(
            '<tr class="new-row">'+
                '<td><input type="text" class="form-control" name="products['+$countkey+'][roll_no]" value=""></td>'+
                '<td><input type="text" class="form-control" name="products['+$countkey+'][gross_weight]" value=""></td>'+
                '<td><input type="text" class="form-control" name="products['+$countkey+'][spool_weight]" value=""></td>'+
                '<td><input type="text" class="form-control" name="products['+$countkey+'][net_weight]" value=""></td>'+
                '<td><input type="text" class="form-control" name="products['+$countkey+'][quantity]" value=""></td>'+
                '<td><button type="button" class="btn btn-danger remove-select-btn" style="width:100%">X</button></td>'+
            '</tr>'
        );
        $countkey ++;
    });

    $(document).on('click', 'button.remove-select-btn', function() {
        $(this).closest('tr').remove();
    });


     
    $(document).on('change', 'select.select-roll-button', function() {

        var value = $(this).find('option:selected').val();
        console.log(value)
        if(value === '0')
        {
            $('.hidden-div-detail').hide();
        }
        else
        {
            $('.hidden-div-detail').show();
        }
    }); 


    $(document).on('click', 'button#confirm-goods-btn', function() {
        var data = $('form#manufature_product_add_form').serialize();
        var url = $('form#manufature_product_add_form').attr('action');
        $.ajax({
            method: "POST",
            url: url,
            data: data,
            dataType: "json",
            success: function (result) {
                if (result.success == 1) {
                    $('table#production_product_table tbody tr:last').before(
                        '<tr>'+
                            '<td style="border:1px solid black;font-size:18px;">'+result.data.name+''+
                                '<input type="hidden" name="goods['+result.data.id+'][product_id]" value="'+result.data.id+'">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;">'+
                                '<input type="hidden" class="bf_bag_quantity" name="goods['+result.data.id+'][bf_bag_quantity]" value="0">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;">0'+
                                '<input type="hidden" class="bf_unit_quantity" name="goods['+result.data.id+'][bf_unit_quantity]" value="0">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;">0'+
                                '<input type="hidden" class="bf_qty_available" name="goods['+result.data.id+'][bf_qty_available]" value="0">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control receive_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][receive_bag_quantity]" value="'+result.data.total_roll+'"></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control receive_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][receive_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control receive_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][receive_qty_available]" value="'+result.data.total_weight+'"></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control loose_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][loose_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control odd_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][odd_bag_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control odd_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][odd_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control odd_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][odd_qty_available]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control issued_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][issued_bag_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control issued_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][issued_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control issued_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][issued_qty_available]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control total_issued_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][total_issued]" value=""></td>'+
                                '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control balance_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][balance_bag_quantity]" value="'+result.data.total_roll+'"></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control balance_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][balance_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control balance_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][balance_qty_available]" value="'+result.data.total_weight+'"></td>'+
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
                    $('table#production_product_table tbody tr:last').before(
                        '<tr>'+
                            '<td style="border:1px solid black;font-size:18px;">'+result.data.name+''+
                                '<input type="hidden" name="goods[{{ $data->product_id }}][product_id]" value="{{ $data->product_id }}">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;">'+
                                '<input type="hidden" class="bf_bag_quantity" name="goods['+result.data.id+'][bf_bag_quantity]" value="0">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;">0'+
                                '<input type="hidden" class="bf_unit_quantity" name="goods['+result.data.id+'][bf_unit_quantity]" value="0">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;">0'+
                                '<input type="hidden" class="bf_qty_available" name="goods['+result.data.id+'][bf_qty_available]" value="0">'+
                            '</td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control receive_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][receive_bag_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control receive_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][receive_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control receive_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][receive_qty_available]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control loose_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][loose_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control odd_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][odd_bag_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control odd_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][odd_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control odd_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][odd_qty_available]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control issued_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][issued_bag_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control issued_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][issued_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" class="form-control issued_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][issued_qty_available]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control total_issued_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][total_issued]" value=""></td>'+
                                '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control balance_bag_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][balance_bag_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control balance_unit_quantity" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][balance_unit_quantity]" value=""></td>'+
                            '<td style="border:1px solid black;font-size:18px; text-align: right;"><input type="text" readonly class="form-control balance_qty_available" style="width: 100%; text-align: right;" name="goods['+result.data.id+'][balance_qty_available]" value=""></td>'+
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

    $(document).on('keyup blur', 'input.receive_bag_quantity', function() {
        var tr = $(this).closest('tr');
        var bfBag = __read_number(tr.find('input.bf_bag_quantity')) || 0;
        var receiveQty = __read_number($(this)) || 0;
        var issuedBag = __read_number(tr.find('input.issued_bag_quantity')) || 0;
        var balanceQty = (bfBag + receiveQty) - issuedBag ;
        __write_number(tr.find('input.balance_bag_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.receive_unit_quantity', function() {
        var tr = $(this).closest('tr');
        var bfUnit = __read_number(tr.find('input.bf_unit_quantity')) || 0;
        var receiveQty = __read_number($(this)) || 0;
        var issuedUnit = __read_number(tr.find('input.issued_unit_quantity')) || 0;
        var balanceQty = (bfUnit + receiveQty) - issuedUnit ;
        // __write_number(tr.find('input.balance_unit_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.receive_qty_available', function() {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.bf_qty_available')) || 0;
        var receiveQty = __read_number($(this)) || 0;
        var issuedQty = __read_number(tr.find('input.issued_qty_available')) || 0;
        var balanceQty = (bfQty + receiveQty) - issuedQty ;
        __write_number(tr.find('input.balance_qty_available'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.issued_bag_quantity', function() {
        var tr = $(this).closest('tr');
        var bfBag = __read_number(tr.find('input.bf_bag_quantity')) || 0;
        var receiveQty = __read_number(tr.find('input.receive_bag_quantity')) || 0;
        var issuedBag = __read_number($(this)) || 0;
        var balanceQty = (bfBag + receiveQty) - issuedBag ;
        __write_number(tr.find('input.balance_bag_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.issued_unit_quantity', function() {
        var tr = $(this).closest('tr');
        var bfUnit = __read_number(tr.find('input.bf_unit_quantity')) || 0;
        var receiveQty = __read_number(tr.find('input.receive_unit_quantity')) || 0;
        var issuedUnit = __read_number($(this)) || 0;
        var balanceQty = (bfUnit + receiveQty) - issuedUnit ;
        // __write_number(tr.find('input.balance_unit_quantity'), balanceQty, false, 2);
    });

    $(document).on('keyup blur', 'input.issued_qty_available', function() {
        var tr = $(this).closest('tr');
        var bfQty = __read_number(tr.find('input.bf_qty_available')) || 0;
        var receiveQty = __read_number(tr.find('input.receive_qty_available')) || 0;
        var issuedQty = __read_number($(this)) || 0;
        var oddQty = __read_number(tr.find('input.odd_qty_available')) || 0;
        var balanceQty = (bfQty + receiveQty) - issuedQty ;
        var totalIssued = issuedQty + oddQty ;
        __write_number(tr.find('input.balance_qty_available'), balanceQty, false, 2);
        __write_number(tr.find('input.total_issued_quantity'), totalIssued, false, 2);
    });

    $(document).on('keyup blur', 'input.odd_qty_available', function() {

        var tr = $(this).closest('tr');
        var issuedQty = __read_number(tr.find('input.issued_qty_available')) || 0;
        var oddQty = __read_number($(this)) || 0;
        var balanceQty = issuedQty + oddQty ;
        __write_number(tr.find('input.total_issued_quantity'), balanceQty, false, 2);
    });

});