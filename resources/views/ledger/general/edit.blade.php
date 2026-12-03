@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('GeneralLedgerController@update', $ledger->id), 'class' => 'register_form', 'method' => 'post', 'id' => 'source_add_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table style="width:100%;border-style: double !important;">
                <tbody>
                    <tr>
                        
                        <td width="30%" style="text-align:left;">GENERAL LEDGER</td>
                        <td  width="20%" style="text-align:left;width:20%;">Account No . :</td>
                        <td width="30%" style="text-align:center;margin-left:5px;margin-right:5px;">{!! Form::text('account_no', $ledger->account_no, ['class' => 'form-control', 'required', 'autofocus']); !!}</td>
                        <td width="30%" style="text-align:right;"><span class="bg-aqua">MAINTENACE<span></td>
                    </tr>
                </tbody>
            </table>
            <br>
            <table style="width:100%;border: 1px solid black !important;">
                <tbody>
                    <tr style="border-bottom: 1px solid;line-height:2">
                       <td width="30%" style="padding-left:20px !important;border-right: double;">Name Of Account :</td>
                       <td style="margin-left:5px;margin-right:5px;">{!! Form::text('account_name', $ledger->account_name, ['class' => 'form-control', 'style'=>'margin-left:20px;width: 80% !important',  'required']); !!}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid;line-height:2">
                       <td width="30%" style="padding-left:20px !important;border-right: double;">Account Type :</td>
                       <td style="margin-left:5px;margin-right:5px;">{!! Form::select('account_type_id', ['M' => 'Main', 'G' => 'General', 'D' => 'Detail'], $ledger->account_type_id, ['class' => 'form-control', 'style'=>'margin-left:20px;width: 80% !important', 'placeholder' => 'Select Type', 'required']); !!}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid;line-height:2">
                       <td width="30%" style="padding-left:20px !important;border-right: double;">Transaction Type :</td>
                       <td>{!! Form::select('transaction_type', ['C' => 'Credit', 'D' => 'Debit'], $ledger->transaction_type, ['class' => 'form-control', 'style'=>'margin-left:20px;width: 80% !important', 'placeholder' => 'Select Type']); !!}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid;line-height:2">
                       <td width="30%" style="padding-left:20px !important;border-right: double;">Opening Balance :</td>
                       <td>{!! Form::number('opening_balance', $ledger->opening_balance, ['class' => 'form-control', 'style'=>'margin-left:20px;width: 80% !important']); !!}</td>
                       <td width="30%" style="padding-left:20px !important;border-right: double;">Current Balance :</td>
                       <td>{!! Form::number('closing_balance', $ledger->closing_balance, ['class' => 'form-control', 'style'=>'margin-left:20px;width: 80% !important']); !!}</td>
                    </tr>

                    <tr style="border-bottom: 1px solid;line-height:2">
                       <td width="30%" style="padding-left:20px !important;border-right: double;">Status :</td>
                       <td>{!! Form::select('status',['1' => 'Active', '0' => 'Inactive'], $ledger->status, ['class' => 'form-control', 'style'=>'margin-left:20px;width: 80% !important']); !!}</td>
                       <td width="30%" style="padding-left:20px !important;border-right: double;">Remarks :</td>
                       <td>{!! Form::textarea('remark', $ledger->remark, ['class' => 'form-control', 'style'=>'margin-left:20px;width: 80% !important']); !!}</td>
                    </tr>

                </tbody>
            </table>
            <br>
            <div class="row">
                <div class="col-md-12" style="float:right">
                    <button type="submit" class="btn btn-lg btn-primary" style="float:right">UPDATE</button>
                </div>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
<script>
    </script>
    @endsection