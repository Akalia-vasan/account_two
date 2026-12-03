$(document).ready(function () {
	$(document).on('change', 'select#product_select', function() {

        var tr = $('.addProductBtn').parents('tr');
        var previousRow = $('.addProductBtn').closest('tr').prev('tr');
        var balanceQty = __read_number(previousRow.find('input.balance_qty'));
        
        $('table#manufacture_table tbody tr:last').before(
            '<tr class="new-product-row">'+
            '<td style="font-size:22px;">' + $(this).find('option:selected').text() + '<button type="button" class="btn btn-sm btn-danger remove-product" style="width:20px !important;height:20px;font-size:14px;">X</button></td>' +
            '<input type="hidden" class="form-control" name="material_stocks[' + $(this).find('option:selected').val() + '][product_id]" value="' + $(this).find('option:selected').val() + '"></input>'+
            '<td style="font-size:22px;text-align:right"><input type="text" name="material_stocks[' + $(this).find('option:selected').val() + '][bf_qty]" value="0" readonly class="form-control bf_qty" style="height:50px;font-size: 22px;"></td>' +
            '<td style="font-size:22px;text-align:right"><input type="text" name="material_stocks[' + $(this).find('option:selected').val() + '][received_stock]" value="" class="form-control rcd_qty" style="height:50px;font-size: 22px;"></td>' +
			'<td style="font-size:22px;text-align:right"><input type="text" class="form-control lending_rcd" name="material_stocks[' + $(this).find('option:selected').val() + '][lending_rcd]" value=" " style="height:50px;font-size: 22px;"></td>' +
            '<td style="font-size:22px;text-align:right"><input type="text" class="form-control lending_qty" name="material_stocks[' + $(this).find('option:selected').val() + '][lending_stock]" value=" " style="height:50px;font-size: 22px;"></td>' +
             '<td style="font-size:22px;text-align:right"><input type="text" class="form-control issued_qty" name="material_stocks[' + $(this).find('option:selected').val() + '][issued_qty]" value="0" style="height:50px;font-size: 22px;"></td>' +
            '<td style="font-size:22px;text-align:right"><input class="form-control balance_qty" name="material_stocks[' + $(this).find('option:selected').val() + '][balance_qty]" value="0" readonly style="height:50px;font-size: 22px;">'+
            '</td>' +
            '</tr>'
        );
        $('#addProductModal').modal('hide');

    });


	$('table#manufacture_table tbody').on('keyup blur', 'input.issued_qty', function () {
		var tr = $(this).parents('tr');

		var bf_qty = __read_number(tr.find('input.bf_qty'));
		var rcd_qty = __read_number(tr.find('input.rcd_qty')) || 0;
		var ldg_qty = __read_number(tr.find('input.lending_qty')) || 0;
		var issued_qty = $(this).val() ? __read_number($(this)) : 0;
		var ldg_rcd = __read_number(tr.find('input.lending_rcd')) || 0;
		var balance_qty = (bf_qty + rcd_qty + ldg_rcd) - issued_qty - ldg_qty;

		__write_number(tr.find('input.balance_qty'), balance_qty, false, 2);
	});

	$('table#manufacture_table tbody').on('keyup blur', 'input.rcd_qty', function () {
		var tr = $(this).parents('tr');

		var bf_qty = __read_number(tr.find('input.bf_qty'));
		var rcd_qty = __read_number($(this)) || 0;
		var ldg_qty = __read_number(tr.find('input.lending_qty')) || 0;
		var issued_qty = __read_number(tr.find('input.issued_qty')) || 0;
		var ldg_rcd = __read_number(tr.find('input.lending_rcd')) || 0;
		var balance_qty = (bf_qty + rcd_qty + ldg_rcd) - issued_qty - ldg_qty;

		__write_number(tr.find('input.balance_qty'), balance_qty, false, 2);
	});

	$('table#manufacture_table tbody').on('keyup blur', 'input.lending_qty', function () {
		var tr = $(this).parents('tr');

		var bf_qty = __read_number(tr.find('input.bf_qty'));
		var rcd_qty = __read_number(tr.find('input.rcd_qty')) || 0;
		var ldg_qty = __read_number($(this)) || 0;
		var issued_qty = __read_number(tr.find('input.issued_qty')) || 0;
		var ldg_rcd = __read_number(tr.find('input.lending_rcd')) || 0;
		var balance_qty = (bf_qty + rcd_qty + ldg_rcd) - issued_qty - ldg_qty;

		__write_number(tr.find('input.balance_qty'), balance_qty, false, 2);
	});

	$('table#manufacture_table tbody').on('keyup blur', 'input.lending_rcd', function () {
		var tr = $(this).parents('tr');

		var bf_qty = __read_number(tr.find('input.bf_qty'));
		var rcd_qty = __read_number(tr.find('input.rcd_qty')) || 0;
		var ldg_qty = __read_number(tr.find('input.lending_qty')) || 0;
		var issued_qty = __read_number(tr.find('input.issued_qty')) || 0;
		var ldg_rcd = __read_number($(this)) || 0;
		var balance_qty = (bf_qty + rcd_qty + ldg_rcd) - issued_qty - ldg_qty;

		__write_number(tr.find('input.balance_qty'), balance_qty, false, 2);
	});

});