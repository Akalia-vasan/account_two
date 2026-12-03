@extends('layouts.app')

@section('content')
<style>
    .toast-error {
    background-color: #d31313 !important;
    color: #ffffff !important;
    font-size:12px !important;
}

.toast-error .toast-message {
    color: #ffffff !important;
}

.toast-error .toast-title {
    color: #ffffff !important;
}
</style>
<input type="hidden" id="p_code" value="LKR">
        <input type="hidden" id="p_symbol" value="₨">
        <input type="hidden" id="p_thousand" value=",">
        <input type="hidden" id="p_decimal" value=".">
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        {!! Form::open(['url' => action('GeneralReceiptController@store'), 'method' => 'post', 'id' => 'general_payment_form', 'files' => true,  'onkeydown' => "return event.key !== 'Enter' || event.target.tagName === 'TEXTAREA';" ]) !!}
            <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                    <div class="col-md-5">
                        <div class="col-md-4">
                            <div class="">
                                <label for="gridCity">Ref No</label>
                                <input class="form-control" type="text" id="referenceNo" name="entity_id" value="{{ $entity_no }}"  style="height:40px;font-size:18px;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="">
                                <label for="gridCity">Date</label>
                                <input id="date" type="date" name="date"  class="form-control" value="{{date('Y-m-d')}}"  style="height:40px;font-size:18px;">
                            </div>   
                        </div>
                        <div class="col-md-4 payment-mode">
                            <div class="">
                                <label for="gridCity">Mode</label>
                                <select class="form-control mode-select" name="mode" id="mode"  style="height:40px;font-size:18px;">
                                    <option selected value="All">Select</option>
                                    <option value="cheque">Cheque</option>
                                    <option value="cash">Cash</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="">
                                <label for="gridCity">Amount</label>
                                <input class="form-control total_amount" type="text" id="amount" name="amount"  style="height:40px;font-size:18px;" readonly>
                                <input class="form-control mode_amount" type="hidden" id="mode_amount" name="mode_amount"  style="height:40px;font-size:18px;">
                            </div>
                        </div>
                        <div class="col-md-4">  
                            <div style="margin-top:45px;">
                            <button  type="button" class="btn btn-success btn-lg btn-flat confirm-button gap-2" style="display:none;">CONFIRM</button>
                            <button  type="button" class="btn btn-primary btn-lg btn-flat next-button gap-2" style="display:none;">Next</button>
                            <button  type="button" class="btn btn-dark btn-lg btn-flat back-button gap-2" style="display:none;">Back</button>
                            </div>
                        </div>
                        </br>
                        <div class="clearfix"></div>
                        
                    </div>

                    <div class="col-md-7" style="max-height: 650px;    /* Limits the height of your table body */
                          overflow-y: auto; ">
                        <table class="table table-bordered" id="general_payment_table">
                            <thead style="position: sticky; top: 0; z-index: 1;background: black">
                                <tr>
                                    <th width="15%" style="top: 0;z-index: 1;position: sticky;background: black">Type</th>
                                    <th width="30%" style="top: 0;z-index: 1;position: sticky;background: black">Code</th>
                                    <th width="25%" style="top: 0;z-index: 1;position: sticky;background: black">Narration</th>
                                    <th width="10%" style="top: 0;z-index: 1;position: sticky;background: black">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i = 0; $i < 25; $i++)
                                    <tr>
                                        <td>
                                            <select class="form-control account_type_select" name="payments[{{$i}}][type]" id="type_{{$i}}"  style="height:40px;font-size:18px;width:100%;">
                                                <option selected value="All">Select</option>
                                                <option value="4">G/L</option>
                                                <option value="3">Creditor/Debitor</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select class="form-control select2 account_id_select" name="payments[{{$i}}][account_id]" id="code_{{$i}}"  style="height:40px;font-size:18px;width:100%;">
                                                <option selected value="All">Select</option>
                                            </select>
                                        </td>
                                        
                                        <td><input class="form-control" type="text" name="payments[{{$i}}][narration]" id="narration_{{$i}}"  style="height:40px;font-size:18px;"></td>
                                        <td><input class="form-control paid_amount" type="number" name="payments[{{$i}}][amount]" id="amount_{{$i}}"  style="height:40px;font-size:18px;"></td>
                                    </tr>
                                @endfor    
                            </tbody>
                        </table>
                        <div class="row cheeque-details"  style="display:none;margin-top: 50px;">
                            <div class="col-md-12" style="max-height: 650px;    /* Limits the height of your table body */
                          overflow-y: auto; ">
                                <table width="80%"  class="table text-nowrap" style="border:2px solid black;">
                                    <thead tyle="position: sticky; top: 0; z-index: 1;background: black;">
                                        <tr style="background: black">
                                            <th width="35%" style="font-size:18px;top: 0;z-index: 1;position: sticky;background: black">Cheque No</th>
                                            <th width="35%" style="font-size:18px;top: 0;z-index: 1;position: sticky;background: black">Bank Name</th>
                                            <th width="15%" style="font-size:18px;top: 0;z-index: 1;position: sticky;background: black">Post Date</th>
                                            <th width="15%" style="font-size:18px;top: 0;z-index: 1;position: sticky;background: black">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[0][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[0][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[0][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name"  name="details[0][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name"  name="details[0][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[0][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number  payment_amount"  name="details[0][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[1][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[1][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[1][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[1][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[1][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[1][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[1][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[2][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[2][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[2][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[2][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[2][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[2][cheque_date]" style="height:40px;font-size:18px;" />
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[2][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[3][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[3][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[3][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[3][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[3][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[3][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[3][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[4][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[4][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[4][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[4][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[4][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[4][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[4][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[5][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[5][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[5][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[5][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[5][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[5][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[5][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[6][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[6][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[6][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[6][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[6][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[6][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[6][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[7][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[7][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[7][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[7][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[7][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[7][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[7][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[8][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[8][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[8][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[8][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[8][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[8][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[8][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[9][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[9][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[9][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[9][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[9][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[9][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[9][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[10][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[10][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[10][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[10][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[10][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[10][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[10][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[11][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[11][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[11][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[11][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[11][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[11][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[11][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[12][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[12][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[12][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[12][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[12][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[12][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[12][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[13][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[13][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[13][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[13][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[13][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[13][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[13][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[14][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[14][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[14][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[14][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[14][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[14][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[14][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                    <input type="text" name="details[15][cheque_number]" class="form-control" value="" style="height:40px;font-size:16px;width:80%;" pattern="\d{6}" 
                                                    maxlength="6" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[15][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{4}" 
                                                    maxlength="4" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                    <input type="text" name="details[15][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:16px;width:45%;" pattern="\d{3}" 
                                                    maxlength="3" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap: 5px;">
                                                <input type="text" class="form-control bank_name" value="" name="details[15][bank_name]" style="height:40px;font-size:18px;"/>
                                                <input type="text" class="form-control branch_name" value="" name="details[15][branch_name]" style="height:40px;font-size:18px;"/>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" value="{{date('Y-m-d')}}" name="details[15][cheque_date]" style="height:40px;font-size:18px;"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input_number payment_amount" value="" name="details[15][amount]" style="height:40px;font-size:18px;"/>
                                            </td>
                                        </tr>
                                    </tbody>    
                                </table>
                            </div>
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
<script type="text/javascript">
    $(document).on('change', '#mode', function() {
        var selectedType = $(this).val();
        if (selectedType === 'cheque') {
            $('.cheeque-details').hide();
           
            $('.confirm-button').hide();
            $('.next-button').show();
        } else {
            $('.cheeque-details').hide();
            $('.confirm-button').show();
            $('.next-button').hide();
        }
    });



    $(document).on('click', '.next-button', function() {
        var selectedMode = $('#mode').val();

        if($('.total_amount').val() == '') 
        {
            toastr.error('Please enter the payment delails', 'Error');
            return false;
        }
        if (selectedMode === 'cheque') {
            $('.cheeque-details').show();
            $('#general_payment_table').hide();;
        } else {
            $('.cheeque-details').hide();
            $('#general_payment_table').hide();;
        }
        $('.confirm-button').show();
        $('.back-button').show();
        $('.mode-select').attr('readonly', true);
        $('.total_amount').attr('readonly', true);
        $(this).hide();
        
    });

    $(document).on('click', '.back-button', function() {
        $('.cheeque-details').hide();
        $('#general_payment_table').show();;
        $('.confirm-button').hide();
        $('.back-button').hide();
        $('.mode-select').attr('disabled', false);
        $('.total_amount').attr('readonly', false);
        $('.next-button').show();
    });


    $(document).on('change', '.account_type_select', function() {
        var selectedType = $(this).val();
        var rowIndex = $(this).closest('tr');

        $.ajax({
            url: '/get-accounts',
            type: 'GET',
            data: { type: selectedType },
            success: function(response) {
                var codeSelect = rowIndex.find('.account_id_select');
                codeSelect.empty();
                codeSelect.append('<option selected value="All">Select</option>');
                $.each(response, function(index, account) {
                    codeSelect.append('<option value="' + account.id + '">' + account.account_no +'-' + account.account_name + '</option>');
                });
            }
        });
    });

    $(document).on('input', '.paid_amount', function() {
        var totalAmount = 0;
        $('.paid_amount').each(function() {
            var amount = parseFloat($(this).val());
            if (!isNaN(amount)) {
                totalAmount += amount;
            }
        });
        $('.total_amount').val(totalAmount.toFixed(2));
    });

    $(document).on('input', '.payment_amount', function() {
        var totalAmount = 0;
        $('.payment_amount').each(function() {
            var amount = parseFloat($(this).val());
            if (!isNaN(amount)) {
                totalAmount += amount;
            }
        });
        $('.mode_amount').val(totalAmount.toFixed(2));
    });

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

    $(document).on('keyup blur', '.cheque_number', function () {
         var value = $(this).val();
        var tr = $(this).closest('tr');
        if(value.length == 6)
        {
            $.ajax({
                method: "POST",
                url: '/get_cheque_details',
                data: {
                    'chequ_no':value
                },
                success: function (result) {
                    tr.find('.bank-code').val(result.bank_code);
                    tr.find('.branch-code').val(result.branch_code);
                    tr.find('.bank_name').val(result.bank_name);
                    tr.find('.branch_name').val(result.branch_name);
                    tr.find('.cheque_date').val(result.paid_on);
                    tr.find('.cheque-amount').val(result.amount);
                }
            });
        }

    });

    $(document).on('click', '.confirm-button', function() {
        var totalAmount = parseFloat($('.total_amount').val());
        var modeAmount = parseFloat($('.mode_amount').val());

        if($('.mode-select').val() == 'cheque'  && totalAmount !== modeAmount) {
            toastr.error('Total amount and payment amount do not match.', 'Error');
            return false;
        }

        if($('.mode-select').val() == 'cash' && isNaN(totalAmount)) {
            toastr.error('Please enter a payment details.', 'Error');
            return false;
        }
       
        $('#general_payment_form').submit();
    });

</script>
@endsection
