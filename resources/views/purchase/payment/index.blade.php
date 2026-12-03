@extends('layouts.app')

@section('content')
<style>
    .select2-results__option { 
  font-size: 20px;
}
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Local Purchase Payments</h2>
        </div>
        {!! Form::open(['url' => action('PurchasePaymentController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_purchase_form' , 'files' => true]) !!}
        
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row">
                <div class="col-md-5">
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('location_id', __('Date') . ':*') !!}
                            {!! Form::date('paid_on', date('Y-m-d'), ['class' => 'form-control', 'required', 'style' => 'height: 40px;font-size: 18px;margin-top:15px;']); !!}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('customer_id', __('Supplier') . ':') !!}
                            <select name="customer_id" class="form-control select2" id="contact-dd-select" required>
                                <option value="">Select</option>
                                @foreach($customers as $id => $customer)
                                <option value="{{$id}}" >{{$customer}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('transaction_id', __('Purchase') . ':') !!}
                            <select name="transaction_id" class="form-control select2" id="transaction-dd-select"  required style="height: 40px;font-size: 18px;">
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('transaction_id', __('Mode') . ':') !!}
                            <select name="mode" class="form-control" id="payment_method"  required style="height: 40px;font-size: 18px;">
                                <option value="">Select</option>
                                <option value="cheque">Cheque</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('transaction_id', __('Amount') . ':') !!}
                            <input type="text" name="amount" class="form-control payment-amount" id="amount"  required style="height: 40px;font-size: 18px;">
                        </div>
                    </div>
                    <div class="col-md-4 text-right">
                            <button type="submit" class="btn btn-primary mt-6" style="margin-top: 55px;">Confirm</button>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('transaction_id', __('Narration') . ':') !!}
                            <input type="text" name="note" class="form-control" id="note"  required style="height: 40px;font-size: 18px;">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h5 class="box-title"><span class="transaction-type"></span></h5>
                        <div class="well well-sm">
                            <strong>Total</strong>
                            <p class="text-muted">
                            <span class="display_currency total-amount" data-currency_symbol="true">0.00</span>
                            </p>
                            <strong>Return Amount</strong>
                            <p class="text-muted">
                            <span class="display_currency return-amount" data-currency_symbol="true">0.00</span>
                            </p>
                            <strong>Total Payment</strong>
                            <p class="text-muted">
                            <span class="display_currency total-paid" data-currency_symbol="true">0.00</span>
                            </p>
                            <strong>Total Due</strong>
                            <input type="hidden" name="final_total" id="final_total_input" value="">
                            <p class="text-muted">
                            <span class="display_currency total-due" data-currency_symbol="true">0.00</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                        <div class="row cheeque-details"  style="display:none;">
                            <div class="col-md-12">
                                <table width="80%"  class="table text-nowrap table-stripe" style="border:2px solid black;">
                                    <thead>
                                        <tr>
                                            <th width="35%" style="font-size:18px;">Cheque No</th>
                                            <th width="35%" style="font-size:18px;">Bank Name</th>
                                            <th width="15%" style="font-size:18px;">Post Date</th>
                                            <th width="15%" style="font-size:18px;">Amount</th>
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
                                    </tbody>    
                                </table>
                            </div>
                        </div>
                        <div class="cash-details" style="display:none;margin-top: 50px;">
                            <table width="100%" class="table table-bordered" id="cheque_table">
                                <thead>
                                    <tr>
                                        <th>AC No.</th>
                                        <th>Branch name</th>
                                        <th>Amount</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[0][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[0][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[0][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[0][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[1][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[1][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[1][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[1][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[2][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[2][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[2][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[2][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                <tr>
                                        <td>
                                                <input type="text" name="details[3][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[3][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[3][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[3][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[4][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[4][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[4][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[4][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[5][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[5][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[5][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[5][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[6][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[6][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[6][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[6][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[7][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[7][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[7][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[7][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[8][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[8][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[8][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[8][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                                <input type="text" name="details[9][bank_account_number]" class="form-control cash_note" value="" style="height:40px;font-size:18px;" 
                                                />
                                        </td>
                                        <td>
                                            <div style="display:flex;gap: 5px;">
                                            <input type="text" class="form-control bank_name" value="" name="details[9][bank_name]" style="height:40px;font-size:18px;"/>
                                            <input type="text" class="form-control branch_name" value="" name="details[9][branch_name]" style="height:40px;font-size:18px;"/>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input_number payment_amount" value="" name="details[9][amount]" style="height:40px;font-size:18px;"/>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    
                </div>    
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</section>
@endsection
@section('javascript')
    <script>
        $(document).ready(function(){
            $(document).on('change', '#contact-dd-select', function(){
                $.ajax({
                    method: "GET",
                    url: '/get-transactions',
                    dataType: "json",
                    data: {contact_id:$(this).val()},
                    success: function (data) {
                        $('#transaction-dd-select').find('option').remove();
                        $('#transaction-dd-select')
                        .append('<option value="" selected>' + "Select" + '</option>');
                
                        $.each(data, function(i, value) {
                            if(value.grn_no !== null)
                            {
                                $('#transaction-dd-select')
                                .append('<option value="' + i +'">' + value + '</option>');
                                $('#transaction-dd-select').trigger('change');  
                            }  
                        }); 
                    }
                });
            }); 
            
            $(document).on('change', '#transaction-dd-select', function(){
                $.ajax({
                    method: "GET",
                    url: '/account/get-detail',
                    dataType: "json",
                    data: {id:$(this).val()},
                    success: function (data) {
                        
                        __write_number($('input#final_total_input'), data['due_amount']);
                        __write_number($('input.payment-amount'), data['due_amount']);
                        $('span.total-amount').text(data['final_total']);
                        $('span.return-amount').text(data['return_amount'] ?? '0.00');
                        $('span.total-paid').text(data['total_paid'] ?? '0.00');
                        $('span.total-due').text(data['due_amount'].toFixed(2) ?? 0.00);
                        
                    }
                });
            }); 
        });
        
        $(document).on('change', '#payment_method', function(){
            if($(this).val() == 'cheque')
            {
                $('.cheeque-details').show();
                $('.cash-details').hide();
            }
            else if($(this).val() == 'bank_transfer')
            {
                $('.cheeque-details').hide();
                $('.cash-details').show();
            }
            else
            {
                $('.cheeque-details').hide();
                $('.cash-details').hide();
            }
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

    </script>
@endsection