@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        {!! Form::open(['url' => action('CashBalanceController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:10px;margin-right:10px;font-size:25px;">
            <div class="row">
                <div class="col-md-7">
                    <div class="col-sm-4">
                        <div class="form-group">
                            {!! Form::label('ref_no', __( 'Ref No.' ) . ':') !!}
                            <input type="text" name="ref_no" class="form-control" style="height:40px;font-size:18px;" value="{{$ref_no ?? ''}}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            {!! Form::label('date', __( 'Date' ) . ':') !!}
                            <input type="date" name="date" class="form-control" value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <button type="submit" class="btn btn-lg btn-primary" style="width:100px;font-size:22px">Confirm</button>
                        </div>
                    </div>    
                </div>
            </div>
            <div class="row">         
                <div class="col-sm-12">
                    <table  class="table table-bordered" style="table-layout: fixed">
                        <thead>
                            <tr>
                                <th  width="10%" style="overflow: hidden;text-overflow: ellipsis;white-space: nowrap;">Description</th>
                                <th  width="7%" style="overflow: hidden;text-overflow: ellipsis;white-space: nowrap;">B/F</th>
                                <th  width="7%" style="overflow: hidden;text-overflow: ellipsis;white-space: nowrap;">Add Amount</th>
                                <th  width="7%" style="overflow: hidden;text-overflow: ellipsis;white-space: nowrap;">Deduct Amount</th>
                                <th  width="7%" style="overflow: hidden;text-overflow: ellipsis;white-space: nowrap;">Balance</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($cash))
                                @foreach($cash->lines as $key => $line)
                                @php 
                                    $code = App\Models\CashCode::find($line->cash_code_id);
                                @endphp
                                <tr style="line-height:2;font-size:16px;">
                                    <td style="padding-left: 4px;">
                                        {{$code->name}} 
                                        <input type="hidden" class="form-control" name="cash[{{$code->id}}][code_id]" value="{{$code->id}}" style="height:40px;font-size:18px;">
                                    </td>
                                    <td><input type="text" class="form-control input_number bf_amount" value="{{$line->balance_amount}}" name="cash[{{$code->id}}][bf_amount]" style="height:40px;font-size:18px;"></td>
                                    <td><input type="text" class="form-control input_number add_amount"  value="" name="cash[{{$code->id}}][add_amount]" style="height:40px;font-size:18px;"></td>
                                    <td><input type="text" class="form-control input_number deduct_amount"  value="" name="cash[{{$code->id}}][deduct_amount]" style="height:40px;font-size:18px;"></td>
                                
                                    <td><input type="text" class="form-control input_number balance_amount"  value="{{$line->balance_amount}}" name="cash[{{$code->id}}][balance_amount]" style="height:40px;font-size:18px;" readonly></td>
                                <tr>    
                                @endforeach
                            @else
                            @foreach(App\Models\CashCode::all() ?? [] as $type)
                            <tr>
                                <td>
                                    {{$type->name}} 
                                    <input type="hidden" class="form-control" name="cash[{{$type->id}}][code_id]" value="{{$type->id}}" style="height:40px;font-size:18px;">
                                </td>
                                <td><input type="text" class="form-control input_number bf_amount" value="" name="cash[{{$type->id}}][bf_amount]" style="height:40px;font-size:18px;"></td>
                                <td><input type="text" class="form-control input_number add_amount"  value="" name="cash[{{$type->id}}][add_amount]" style="height:40px;font-size:18px;"></td>
                                <td><input type="text" class="form-control input_number deduct_amount"  value="" name="cash[{{$type->id}}][deduct_amount]" style="height:40px;font-size:18px;"></td>
                              
                                <td><input type="text" class="form-control input_number balance_amount"  value="" name="cash[{{$type->id}}][balance_amount]" style="height:40px;font-size:18px;" readonly></td>
                            </tr>
                            @endforeach
                            @endif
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
    $(document).ready(function () {

        $(document).on('keyup blur', 'input.bf_amount', function () {
            var tr = $(this).closest('tr');
            var bf_value = __read_number($(this));
            var add_value  = __read_number(tr.find('input.add_amount')) || 0;
            var deduct_value = __read_number(tr.find('input.deduct_amount')) || 0;
            
            var balanceAmount = (bf_value + add_value) - deduct_value;
            __write_number(tr.find('input.balance_amount'), balanceAmount, false, 2);
        });
        $(document).on('keyup blur', 'input.add_amount', function () {
            var tr = $(this).closest('tr');
            var bf_value = __read_number(tr.find('input.bf_amount')) || 0;
            var add_value  = __read_number($(this));
            var deduct_value = __read_number(tr.find('input.deduct_amount')) || 0;
            
            var balanceAmount = (bf_value + add_value) - deduct_value;
            __write_number(tr.find('input.balance_amount'), balanceAmount, false, 2);
        });

        $(document).on('keyup blur', 'input.deduct_amount', function () {
            var tr = $(this).closest('tr');
            var bf_value = __read_number(tr.find('input.bf_amount')) || 0;
            var add_value  = __read_number(tr.find('input.add_amount')) || 0;
            var deduct_value = __read_number($(this));
            
            var balanceAmount = (bf_value + add_value) - deduct_value;
            __write_number(tr.find('input.balance_amount'), balanceAmount, false, 2);
        });
        
    });
   
</script>
@endsection