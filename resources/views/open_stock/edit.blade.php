<tr>
    <td colspan="8">
		<div class="table-responsive">
            <button type="button" class="btn btn-primary" id="add-more-btn" style="width:100%">+</button>
            <table class="table" id="new_roll_product" width="100%">
                <thead>
                    <tr>
                        <th style="font-size:14px">Roll No</th>
                        <th  style="font-size:14px">Roll weight</th>
                        <th  style="font-size:14px">Loose weight</th>
                        <th  style="font-size:14px">Qty</th>
                        <th  style="font-size:14px">Qty</th>
                        <th  style="font-size:14px"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="new-row">
                        <td><input type="text" class="form-control" name="products[{{$product->id}}][0][roll_no]" value=""></td>
                        <td><input type="text" class="form-control" name="products[{{$product->id}}][0][net_weight]" value=""></td>
                        <td><input type="text" class="form-control" name="products[{{$product->id}}][0][loose_net_weight]" value=""></td>
                        <td><input type="text" class="form-control roll_quantity" name="products[{{$product->id}}][0][quantity]" value=""></td>
                        <td><input type="text" class="form-control loose_quantity" name="products[{{$product->id}}][0][loose_quantity]" value=""></td>
                        <td></td>
                    </tr>
                    
                </tbody>

            </table>
        </div>
    </td>
</tr>
<script>
    $(document).ready(function () {
        $(document).on('click', 'button#add-more-btn', function(){
            var $countkey = $('.new-row').length;
            var row = $(this).closest('tr')
            row.find('table#new_roll_product tbody tr:last').after(
                '<tr class="new-row">'+
                    '<td><input type="text" class="form-control" name="products[{{$product->id}}]['+$countkey+'][roll_no]" value=""></td>'+
                    '<td><input type="text" class="form-control" name="products[{{$product->id}}]['+$countkey+'][net_weight]" value=""></td>'+
                    '<td><input type="text" class="form-control" name="products[{{$product->id}}]['+$countkey+'][loose_net_weight]" value=""></td>'+
                    '<td><input type="text" class="form-control roll_quantity" name="products[{{$product->id}}]['+$countkey+'][quantity]" value=""></td>'+
                    '<td><input type="text" class="form-control loose_quantity" name="products[{{$product->id}}]['+$countkey+'][loose_quantity]" value=""></td>'+
                    '<td><button type="button" class="btn btn-danger remove-select-btn" style="width:100%">X</button></td>'+
                '</tr>'
            );
            $countkey ++;
        });


    });    
</script>