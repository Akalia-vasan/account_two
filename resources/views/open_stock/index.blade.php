
@extends('layouts.app')

@section('content')
<style>
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('OpenStockController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_purchase_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table>
                <tbody>
                    <tr>
                        <td colspan="4">Inventry Opening</td>
                    </tr>
                </tbody>
            </table>
            <br>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                
                <!-- <div class="col-sm-3">
                    <div class="form-group" style="width:90%;">
                                        <select class="form-control  next-input" name="group_id" required  id="select-group-id" autofocus="autofocus">
                                            <option value="">Group</option>
                                            @foreach($groups as $group)
                                                <option value="{{$group->id}}" data-code="{{$group->code}}">{{$group->code}} - {{$group->description}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                </div> -->
                <div class="col-sm-8 col-sm-offset-2">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-search"></i>
							</span>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('SEARCH PRODUCT NAME / CODE'), 'autofocus']); !!}
						</div>
					</div>
				</div>
            </div>
            <br>
            <input type="hidden" id="stock_type" value="open">
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
            <input type="hidden" name="purchase_id" id="purchase_id" value="">
            <input type="hidden" name="return_id[]" value="" id="purchase_return">
                <div class="col-sm-12">
					<div class="table-responsive">
                    <table class="table table-condensed table-bordered table-th-green text-center" id="purchase_entry_table">
							<thead>
								<tr>
									<th>Des.</th>
                                    <!-- <th>UOM</th>
                                    <th>Width</th> -->
									<th>Qty</th>
                                    <th>Loose Qty</th>
                                    <th>Unit</th>
									<th>STR</th>
									<th>Rate</th>
                                    <!-- <th>Ex. Rate</th>
                                    <th>Size/Gage</th> -->
                                    <th>Amount</th>
                                    <th></th>
								</tr>
							</thead>
							<tbody>
							{!! Form::hidden('exit_serial', null, ['id' => 'exit_serial']); !!}
							{!! Form::hidden('exit_product_id', null, ['id' => 'exit_product_id']); !!}
							</tbody>
						</table>
					</div>
					<hr/>
					
				</div>
                
            </div>
            
        </div>
		<div class="box-body payment_row" style="background:black;color:skyblue;">
            <div class="row">
                <div class="col-md-12" style="float:right">
                    <button type="button" class="btn btn-lg btn-primary pull-right" id="submit_purchase_form">SAVE</button>
                </div>
            </div>
		</div>
	</div>
    {!! Form::close() !!}   
    <input type="hidden" id="row_count" value="0"> 
    </div>
    <div class="modal fade roll_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
<script src="{{asset('js/purchase.js')}}"></script>
<script>
    $(document).ready(function () {

    $('.next-input').on('keydown', function (e) {

        if (e.key === 'Enter') {
            e.preventDefault();

            let inputs = $('.next-input');
            let index = inputs.index(this);

            if (index + 1 < inputs.length) {
                inputs.eq(index + 1).focus();
            }
        }

    });
    var $selectedTr = null;
    $(document).on('click', 'i.edit_roll_button', function () {
        $selectedTr = $(this).closest('tr');
        $("div.roll_modal").load($(this).data('href'), function () {
            
            $(this).modal('show');

            
        });
    });

    var detailRows = [];

    $('#purchase_entry_table tbody').on( 'click', '.view_stock_adjustment', function () {
        var tr = $(this).closest('tr');
        var id = tr.data('product')
        $.ajax( {
            url: '/opening-stock/edit/' + id,
            dataType: 'html',
            success: function ( data ) {
                tr.after(data);
            }
        } );
    } );


    

        $(document).on('click', 'button.remove-select-btn', function() {
            $(this).closest('tr').remove();
        });

        $(document).on('input', '.roll_quantity', function() {
            var totalQty = 0;
            $('.roll_quantity').each(function() {
                var amount = parseFloat($(this).val());
                if (!isNaN(amount)) {
                    totalQty += amount;
                }
            });
            console.log($selectedTr,totalQty)
            $selectedTr.find('.purchase_quantity').val(totalQty);
        })

    

});
    </script>
@endsection
        
