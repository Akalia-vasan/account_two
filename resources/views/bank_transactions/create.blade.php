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
    {!! Form::open(['url' => action('BankTransactionController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_bank_transaction_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table>
                <tbody>
                    <tr>
                        <td colspan="4">CHEQUE/CASH DEPOSIT</td>
                    </tr>
                </tbody>
            </table>
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="">
                        <p>Reference No:</p>
                        <input type="text" class="form-control" id="ref_no" name="ref_no" required value="{{isset($ref_no) ? $ref_no : ''}}" style="height:40px;font-size:18px;;font-size:18px;">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="">
                        <p>Date:</p>
                        <input type="date" class="form-control" id="transaction_date" name="transaction_date" required value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-lg btn-primary pull-right" style="margin-top:;font-size:25px;width:130px">CONFIRM</button>
                </div>
                <div class="col-md-8">
                    <div class="">
                        <p>Bank:</p>
                        <select class="form-control" id="bank_id" name="bank_id" required style="height:40px;font-size:18px;">
                            <option value="">Select Bank</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->account_no }} - {{ $bank->account_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="">
                        <p>Mode:</p>
                        <select class="form-control" id="mode" name="mode" required style="height:40px;font-size:18px;">
                            <option value="">Select Mode</option>
                            <option value="cheque">Cheque</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                </div>
            </div>
            <br>
            <div class="row" style="border-right: 1px solid black !important;border-top: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="cheque-details" style="display:none;">
                    <table width="100%" class="table table-bordered" id="cheque_table">
                        <thead>
                            <tr>
                                <th>Cheque No</th>
                                <th>Branch name</th>
                                <th>Post Date</th>
                                <th>Amount</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[0][cheque_no]" class="form-control cheque_no" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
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
                                    <input type="date" class="form-control cheque_date" value="{{date('Y-m-d')}}" name="cheques[0][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number cheque-amount" value="" name="cheques[0][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[1][cheque_no]" class="form-control cheque_no" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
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
                                    <input type="date" class="form-control cheque_date" value="{{date('Y-m-d')}}" name="cheques[1][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number cheque-amount" value="" name="cheques[1][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[2][cheque_no]" class="form-control cheque_no" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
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
                                    <input type="date" class="form-control cheque_date" value="{{date('Y-m-d')}}" name="cheques[2][cheque_date]" style="height:40px;font-size:18px;" />
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number cheque-amount" value="" name="cheques[2][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[3][cheque_no]" class="form-control cheque_no" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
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
                                    <input type="date" class="form-control cheque_date" value="{{date('Y-m-d')}}" name="cheques[3][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number cheque-amount" value="" name="cheques[3][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[4][cheque_no]" class="form-control cheque_no" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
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
                                    <input type="date" class="form-control cheque_date" value="{{date('Y-m-d')}}" name="cheques[4][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number  cheque-amount" value="" name="cheques[4][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[5][cheque_no]" class="form-control cheque_no" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
                                        maxlength="6" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[5][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:18px;width:15%;" pattern="\d{4}" 
                                        maxlength="4" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[5][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:18px;width:13%;" pattern="\d{3}" 
                                        maxlength="3" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cheques[5][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cheques[5][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="date" class="form-control cheque_date" value="{{date('Y-m-d')}}" name="cheques[5][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number cheque-amount" value="" name="cheques[5][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                        <input type="text" name="cheques[6][cheque_no]" class="form-control cheque_no" value="" style="height:40px;font-size:18px;width:25%;" pattern="\d{6}" 
                                        maxlength="6" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[6][bank_code]" class="form-control bank-code" value="" style="height:40px;font-size:18px;width:15%;" pattern="\d{4}" 
                                        maxlength="4" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                        <input type="text" name="cheques[6][branch_code]" class="form-control branch-code" value="" style="height:40px;font-size:18px;width:13%;" pattern="\d{3}" 
                                        maxlength="3" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cheques[6][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cheques[6][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="date" class="form-control cheque_date" value="{{date('Y-m-d')}}" name="cheques[6][cheque_date]" style="height:40px;font-size:18px;"/>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number cheque-amount" value="" name="cheques[6][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
                <div class="cash-details" style="display:none;max-height: 550px;    /* Limits the height of your table body */
                          overflow-y: auto;">
                    <table width="100%" class="table table-bordered" id="cheque_table">
                        <thead style="position: sticky; top: 0; z-index: 1;background: black">
                            <tr>
                                <th style="top: 0;z-index: 1;position: sticky;background: black">Note</th>
                                <th style="top: 0;z-index: 1;position: sticky;background: black">Branch name</th>
                                <th style="top: 0;z-index: 1;position: sticky;background: black">Amount</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                        <input type="text" name="cash[0][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[0][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[0][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[0][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[1][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[1][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[1][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[1][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[2][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[2][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[2][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[2][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                           <tr>
                                <td>
                                        <input type="text" name="cash[3][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[3][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[3][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[3][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[4][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[4][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[4][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[4][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[5][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[5][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[5][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[5][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[6][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[6][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[6][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[6][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[7][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[7][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[7][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[7][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[8][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[8][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[8][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[8][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[9][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[9][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[9][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[9][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[10][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[10][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[10][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[10][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                        <input type="text" name="cash[11][note]" class="form-control cash_note" value="" style="height:40px;font-size:18px;width:60%;" 
                                        />
                                </td>
                                <td>
                                    <div style="display:flex;gap: 5px;">
                                    <input type="text" class="form-control bank_name" value="" name="cash[11][bank_name]" style="height:40px;font-size:18px;"/>
                                    <input type="text" class="form-control branch_name" value="" name="cash[11][branch_name]" style="height:40px;font-size:18px;"/>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control input_number" value="" name="cash[11][amount]" style="height:40px;font-size:18px;"/>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>
           
            
        </div>
        
    {!! Form::close() !!}   
    <input type="hidden" id="row_count" value="0"> 
    </div>
</section>
@endsection
@section('javascript')
<script>
    $(document).ready(function(){
        
        $(document).on('change', 'select#mode', function(){
            if($(this).val() == 'cash'){
                $('.cash-details').show();
                $('.cheque-details').hide();
                $('.cash_note').each(function(){
                 $(this).val('CASH.DEP');
                });
            
            } else if($(this).val() == 'cheque') {
                $('.cheque-details').show();
                $('.cash-details').hide();
                 $('.cheque_no').each(function(){
                 $(this).val('');
                });
            }
            else
            {
                $('.cheque-details').hide();
                $('.cash-details').hide();
            }
           
        });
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

    $(document).on('keyup blur', '.cheque_no', function () {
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



    
</script>
@endsection
        
