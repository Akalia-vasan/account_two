@extends('layouts.app')

@section('content')
<style>
.select2-results__option { 
  font-size: 20px;
}
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;font-size:2.75rem;">
    {!! Form::open(['url' => action('AODController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_sell_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-8">
                    <div class="col-md-3">
                        <div class="">
                            <p>Entry No:</p>
                            <input type="text" class="form-control" id="entry_no" name="entry_no" value="{{$entryNo ?? ''}}" style="height:40px;font-size:18px">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="">
                            <p>Date:</p>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}" style="height:40px;font-size:18px">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="">
                            <p>Customer :</p>
                            <select class="form-control select2" name="account_id" id="account_id" required>
                                <option value=""  style="font-size:18px;">Select</option>
                                @foreach($ledgers as $ledger)
                                    <option value="{{$ledger->id}}" {{$ledger->id == 1 ? 'selected' : ''}}>{{$ledger->account_no}}- {{$ledger->account_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="clearfix"></div>
                    <input type="hidden" name="credit_type" value="N">
                    <div class="col-md-10" style="display: none;">
                        <div class="">
                            <p>VAT Type :</p>
                            {!! Form::select('vat_type', ['E' => 'E', 'I' => 'I'], 'E', ['class' => 'form-control', 'style'=>'width:60%','placeholder' => 'Select Type' , 'required', 'id' => 'vat_account_type', 'style'=>'width:100%;height:40px;font-size:18px']); !!}
                        </div>
                    </div>
                    
               
                    
                    <div class="clearfix"></div>
                    <div class="col-sm-8 col-sm-offset-2" style="margin-top:20px;">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="fa fa-search"></i>
                                </span>
                                {!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('Search Product'), 'autofocus', 'style'=>"height:40px;font-size:18px;"]); !!}
                            </div>
                        </div>
				    </div>
                    <input type="hidden" id="row_count" value="0">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-th-green text-center" id="pos_table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th><i class="fa fa-trash" aria-hidden="true"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                {!! Form::hidden('exit_serial', null, ['id' => 'exit_serial']); !!}
                                {!! Form::hidden('exit_product_id', null, ['id' => 'exit_product_id']); !!}
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="col-md-12">
                        <div class="">
                            <p>PO No:</p>
                            {!! Form::text('po_no', null,  ['class' => 'form-control', 'placeholder'=>'PO NO']); !!}
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="">
                            <p>AOD No:</p>
                            {!! Form::text('aod_no', null,  ['class' => 'form-control', 'placeholder'=>'AOD NO']); !!}
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="">
                            <p>Vehicle No.:</p>
                            {!! Form::text('vehicle_no', null,  ['class' => 'form-control', 'placeholder'=>'VEHICLE NO']); !!}
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="">
                            <p>Deliver Date:</p>
                            <input type="date" class="form-control" id="delivery_date" name="delivery_date" required value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="">
                            <p>Place of Supply:</p>
                            {!! Form::select('deliver_store_id',$stores, 1,  ['class' => 'form-control', 'placeholder'=>'Select Store', 'required',  'style'=>"height:40px;font-size:18px;"]); !!}
                        </div>
                    </div>
                    <div class="col-md-2" style="float:right;margin-top:20px;">
                        <button type="button" class="btn btn-lg btn-primary pull-right" id="submit-sell">CONFIRM</button>
                    </div>
                </div>
            </div>
        </div>
    {!! Form::close() !!}   
    <input type="hidden" id="row_count" value="0"> 
    </div>
</section>
@endsection
@section('javascript')
<script src="{{asset('js/aod.js')}}"></script>
    <script>
        $(document).ready(function () {
            $(document).on('change', 'select#account_type', function () {
                const url = "{{action('PurchaseController@getAccount')}}";
                $.ajax({
					method: "POST",
					url: url,
					data: {
                        'type':$(this).val()
                    },
					dataType: "html",
                    success: function (result) {
                        if (result) {
                            $('#account_id').html(result);
                        }
                    }
				});
            });
            $(document).on('change', 'select#account_id', function () {
                const url = "{{action('VatController@getType')}}";
                $.ajax({
					method: "POST",
					url: url,
					data: {
                        'account_id':$(this).find('option:selected').val()
                    },
                    success: function (result) {
                            console.log(result)
                            $('#credit_type').val(result).change();
                            $('#credit_type').trigger('change');
                            if(result == 'N')
                            {
                                $('b#text_total').hide();
                                $('span.text_total').hide();
                            }
                    }
				});
            });
            $(document).on('change', 'select#credit_type', function () {
                const url = "{{action('VatController@getTax')}}";
                $.ajax({
					method: "POST",
					url: url,
					data: {
                        'type':$(this).find('option:selected').val()
                    },
                    success: function (result) {
                        if(result)
                        {
                            $('select#tax_rate_id').val(result.id).change();
                            $('#tax_calculation_amount').val(result.tax_amount);
                        }
                        else
                        {
                            $('select#tax_rate_id').val('').change();
                            $('#tax_calculation_amount').val(0);
                        }
                        
                    }
				});
            })
        });
        $(document).on('click', 'button#modalClose', function () {
            console.log('close button clicked');
            $('.edit_product_price_modal').removeClass('show');
            $('.edit_product_price_modal').modal('hide');
        })  
    </script>
@endsection