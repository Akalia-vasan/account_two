@extends('layouts.app')

@section('content')
<style>
    .select2-results__option { 
  font-size: 20px;
}
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        {!! Form::open(['url' => action('PaymentController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_item_import_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;font-size:25px;">
            <div class="row">
                <div class="col-md-5">
                    <!-- <div class="col-sm-3">
                        <div class="form-group">
                            {!! Form::label('ref_no', __( 'Ref No.' ) . ':') !!}
                            <input type="text" name="ref_no" class="form-control" style="height:50px;font-size:18px;">
                        </div>
                    </div> -->
                    <div class="col-sm-3">
                        <div class="form-group">
                            {!! Form::label('date', __( 'Date' ) . ':') !!}
                            <input type="date" name="date" class="form-control" value="{{date('Y-m-d')}}" style="height:50px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            {!! Form::label('mode', __( 'Mode' ) . ':') !!}
                            <select name="mode" id="payment-mode" class="form-control" style="height:50px;font-size:18px;" required>
                                <option value="">Select</option>
                                <option value="cash">Cash</option>
                                <option value="cheque">Cheque</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="">
                            {!! Form::label('mode', __( 'Credit A/C' ) . ':') !!}
                            <select class="form-control select2" name="account_id" id="account_id" style="width:100%;height:50px !important;" required>
                                <option value="">Select</option>
                                @foreach($ledgers as $ledger)
                                    <option value="{{$ledger->id}}">{{$ledger->account_no}}- {{$ledger->account_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            {!! Form::label('amount', __( 'Amount' ) . ':') !!}
                            <input type="text" name="amount" class="form-control paid_amount input_number" style="height:50px;font-size:18px;" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            {!! Form::label('narration', __( 'Narration' ) . ':') !!}
                            <input type="text" name="narration" class="form-control" style="height:50px;font-size:18px;">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-lg btn-primary pull-right">CONFIRM</button>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="invoice-table" style="display:none;max-height: 500px;    /* Limits the height of your table body */
                          overflow-y: auto;">
                        <table width="80%"  class="table text-nowrap" style="border:2px solid black;" id="invoice-table">
                            <thead tyle="position: sticky; top: 0; z-index: 1;background: black">
                                <tr>
                                    <th style="width: 50%;top: 0;z-index: 1;position: sticky;background: black"></th>
                                    <th style="width: 50%;top: 0;z-index: 1;position: sticky;background: black">Inv. No</th>
                                    <th style="width: 50%;top: 0;z-index: 1;position: sticky;background: black">Date</th>
                                    <th style="width: 50%;top: 0;z-index: 1;position: sticky;background: black">Amount</th>
                                    <th style="width: 50%;top: 0;z-index: 1;position: sticky;background: black">Paid</th>
                                    <th style="width: 50%;top: 0;z-index: 1;position: sticky;background: black">Remaining</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>                          

                    </div>
                </div>   
            </div>    
            <div class="row cheeque-details"  style="display:none;">
                <div class="col-md-12">
                    <table width="80%"  class="table text-nowrap" style="border:2px solid black;">
                        <thead>
                            <tr>
                                <th>Cheque No</th>
                                <th>Bank Name</th>
                                <th>Post Date</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[0][cheque_no]" class="form-control" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
                                        maxlength="6" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[0][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:18px;width:15%;" pattern="\d{4}" 
                                        maxlength="4" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[0][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:18px;width:13%;" pattern="\d{3}" 
                                        maxlength="3" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cheques[0][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cheques[0][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="cheques[0][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cheques[0][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[1][cheque_no]" class="form-control" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
                                        maxlength="6" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[1][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:18px;width:15%;" pattern="\d{4}" 
                                        maxlength="4" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[1][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:18px;width:13%;" pattern="\d{3}" 
                                        maxlength="3" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cheques[1][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cheques[1][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="cheques[1][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cheques[1][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[2][cheque_no]" class="form-control" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
                                        maxlength="6" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[2][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:18px;width:15%;" pattern="\d{4}" 
                                        maxlength="4" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[2][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:18px;width:13%;" pattern="\d{3}" 
                                        maxlength="3" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cheques[2][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cheques[2][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="cheques[2][cheque_date]" style="height:40px;font-size:18px;" />
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cheques[2][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[3][cheque_no]" class="form-control" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
                                        maxlength="6" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[3][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:18px;width:15%;" pattern="\d{4}" 
                                        maxlength="4" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[3][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:18px;width:13%;" pattern="\d{3}" 
                                        maxlength="3" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cheques[3][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cheques[3][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="cheques[3][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cheques[3][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[4][cheque_no]" class="form-control" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
                                        maxlength="6" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[4][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:18px;width:15%;" pattern="\d{4}" 
                                        maxlength="4" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[4][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:18px;width:13%;" pattern="\d{3}" 
                                        maxlength="3" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cheques[4][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cheques[4][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="cheques[4][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cheques[4][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            

                        </tbody>    
                    </table>
                </div>
            </div>
        </div>
        {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
<script>
    $(document).on('change', 'select#account_id', function () {
        const url = "{{action('PaymentController@getDetails')}}";
        $.ajax({
            method: "POST",
            url: url,
            data: {
                'account_id':$(this).find('option:selected').val()
            },
            success: function (result) {
                $('.invoice-table').show();
                $('table#invoice-table tbody').empty().append();
                $.each(result['transactions'], function(index, value) {
                    $('table#invoice-table tbody').append(
                        '<tr>'+
                            '<td style="border:2px solid black;font-size:18px;"><input type="checkbox" id="check-box" class="form-checkbox" name="transaction_ids['+value['id']+']" value="'+value['id']+ '" style="width: 30px;height: 30px"/></td>'+
                            '<td style="border:2px solid black;font-size:18px;">' +value['invoice_no']+ '</td>'+
                            '<td style="border:2px solid black;font-size:18px;">' +value['transaction_date']+ '</td>'+
                            '<td style="border:2px solid black;font-size:18px;">' +Number(value['final_total']).toFixed(2)+ '</td>'+
                            '<td style="border:2px solid black;font-size:18px;">'+Number(value['paid']).toFixed(2)+'</td>'+
                            '<td style="border:2px solid black;font-size:18px;">'+Number(value['due']).toFixed(2)+'</td>'+
                        '<tr>'
                    );
                });
            }
        });
    });

    $(document).on('keyup blur', 'input.paid_amount', function () {
        var mode = $('select#payment-mode').find('option:selected').val();
        console.log(mode)
        if(mode == 'cheque')
        {
            $('.cheeque-details').show();
        }
        else
        {
            $('.cheeque-details').hide();
        }
        
    })

    $(document).on('keyup blur', '.bank-code', function () {
        var value = $(this).val();
        var tr = $(this).closest('tr');
        if(value.length == 4)
        {
            $.ajax({
                method: "POST",
                url: '/get_bank_code',
                data: {
                    'code':value
                },
                success: function (result) {
                    tr.find('.bank_name').val(result);
                }
            });
        }
    });
    $(document).on('keyup blur', '.branch-code', function () {
        var value = $(this).val();
        var tr = $(this).closest('tr');
        if(value.length == 3 || value.length == 2)
        {
            $.ajax({
                method: "POST",
                url: '/get_branch_add_code',
                data: {
                    'code':value
                },
                success: function (result) {
                    tr.find('.branch_name').val(result);
                }
            });
        }
    });

    $(document).on('change', 'select#payment-mode', function () {
        var mode = $(this).find('option:selected').val();
        if(mode == 'cheque' && $('input.paid_amount').val() > 0)
        {
            $('.cheeque-details').show();
        }
        else
        {
            $('.cheeque-details').hide();
        }
    });
</script>
@endsection