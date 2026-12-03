@extends('layouts.app')

@section('content')
<style>
    .container .btn {
  position: absolute;
  top: 65%;
  left: 50%;
  transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  background-color: #9e0707ff;
  color: white;
  font-size: 16px;
  padding: 12px 24px;
  border: none;
  cursor: pointer;
  border-radius: 5px;
  text-align: center;
}
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
    {!! Form::open(['url' => action('ProductController@update', $product->id), 'class' => 'product_form', 'method' => 'put', 'id' => 'product_edit_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <table>
                <tbody>
                    <tr>
                        
                        <td colspan="4">STOCK LEDGER</td>
                    </tr>
                </tbody>
            </table>
            <br>
            <input type="hidden" value="{{$serial}}" id="serial_number">
            <input type="hidden" value="{{$group_code}}" id="group-code">
            <input type="hidden" value="{{$sub_code}}" id="sub-group-code">
            <input type="hidden" value="{{$net_code}}" id="net-group-code">
            <div class="row" style="border: 1px solid black !important;">
                <table>
                    <tbody>
                        <tr>
                            <td rowspan="3">
                                <div class="col-md-4 container">
                                    <img src="{{$image_url}}" alt="image" style="width:210px;height:210px;"
                                    class="mb-5 object-cover" id="previewImg"/>
                                    <input class="form-control" id="file-upload" type="file" name="image" accept="image/*" onchange="readURL(this)"/  style="width:210pX">
                                    <button class="btn btn-danger delete-image"  data-href="{{route('product-image.delete', $product->id)}}">DELETE</button>
                                    <span id="fileSizeMessage" style="color:rgb(237, 13, 13);"></span>
                                </div>
                            </td>
                            <td>
                                <div class="form-group"  style="width:90%;">
                                    <p>Product Type:</p>
                                    <select class="form-control" name="type" required style="height:40px;font-size:18px;">
                                        <option value="">Select one</option>
                                        <option value="1" {{$product->type == 1 ? 'selected' : '' }}>Local</option>
                                        <option value="2" {{$product->type == 2 ? 'selected' : '' }}>Import</option>
                                        <option value="3" {{$product->type == 3 ? 'selected' : '' }}>Row Material</option>
                                        <option value="4" {{$product->type == 4 ? 'selected' : '' }}>Material Mix</option>
                                        <option value="5" {{$product->type == 5 ? 'selected' : '' }}>Master Roll</option>
                                        <option value="6" {{$product->type == 6 ? 'selected' : '' }}>Finished Goods</option>
                                        <option value="7" {{$product->type == 7 ? 'selected' : '' }}>Waste</option>
                                        <option value="8" {{$product->type == 8 ? 'selected' : '' }}>Manufacture</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group"  style="width:90%;">
                                    <p>Group *:</p>
                                    <select class="form-control" name="group_id" required  id="select-group-id" style="height:40px;font-size:18px;">
                                        <option value="">Select one</option>
                                        @foreach($groups as $group)
                                            <option value="{{$group->id}}" data-code="{{$group->code}}" {{$product->group_id == $group->id ? 'selected' : '' }}>{{$group->code}} - {{$group->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group"  style="width:90%;">
                                    <p>Sub Group:</p>
                                    <select class="form-control" name="sub_group_id" id="select-sub-group-id" style="height:40px;font-size:18px;">
                                        <option value="">Select one</option>
                                        @foreach($sub_groups as $sub_group)
                                            <option value="{{$sub_group->id}}" data-code="{{$sub_group->code}}" {{$product->sub_group_id == $sub_group->id ? 'selected' : '' }}>{{$sub_group->code}} - {{$sub_group->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group"  style="width:90%;">
                                    <p>Nested Group:</p>
                                    <select class="form-control" name="nested_group_id"  id="select-nested-group-id" style="height:40px;font-size:18px;">
                                        <option value="">Select one</option>
                                        @foreach($net_groups as $net_group)
                                            <option value="{{$net_group->id}}" data-code="{{$net_group->code}}" {{$product->nested_group_id == $net_group->id ? 'selected' : '' }}>{{$net_group->code}} - {{$net_group->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group"  style="width:90%;">
                                    <p>Item code:</p>
                                    <input type="text" class="form-control" id="item-code" name="code" value="{{$product->code}}" required style="height:40px;font-size:18px;">
                                </div>
                            </td>
                            <td>
                                <div class="form-group"  style="width:90%;">
                                    <p>Description:</p>
                                    <input type="text" class="form-control" id="description" name="name" value="{{$product->name}}" required style="height:40px;font-size:18px;">
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Unit :</p>
                        <select class="form-control" name="unit_id" style="height:40px;font-size:18px;">
                            <option value=" ">Select one</option>
                            @foreach($units as $unit)
                                <option value="{{$unit->id}}" {{$unit->id == $product->unit_id ? 'selected' : '' }}>{{$unit->code}} - {{$unit->description}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Pack(Y/N) :</p>
                        {!! Form::select('is_pack', ['N' => 'N', 'Y' => 'Y'],$product->is_pack, ['class' => 'form-control',  'maxlength' => '1', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <!-- <div class="col-md-3">
                    <div class="form-group">
                        <p>Fraction :</p>
                        {!! Form::number('fraction', 0, ['class' => 'form-control', 'style' => 'width:80%;height:40px;font-size:18px;']); !!}
                    </div>
                </div> -->
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Weight(Y/N) :</p>
                        {!! Form::select('is_weight', ['N' => 'N', 'Y' => 'Y'], $product->is_weight, ['class' => 'form-control', 'maxlength' => '1', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div> 
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Retail Price : *</p>
                        {!! Form::text('retail_price', $product->retail_price, ['class' => 'form-control input-sm input_number', 'required', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Whole Sale Price : *</p>
                        {!! Form::text('wholesale_price', $product->wholesale_price, ['class' => 'form-control input-sm input_number', 'required', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Reorder Level :</p>
                        {!! Form::number('reorder_level', $product->reorder_level, ['class' => 'form-control', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;">
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Reorder Quantity :</p>
                        {!! Form::number('reorder_quantity', $product->reorder_quantity, ['class' => 'form-control', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Purchase Rate :</p>
                        {!! Form::text('purchase_rate', $product->purchase_rate, ['class' => 'form-control input-sm input_number', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <p>Avr.Cost : </p>
                        {!! Form::number('avr_cost', $product->avr_cost, ['class' => 'form-control', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
            </div>
            <div class="row" style="border-right: 1px solid black !important;border-left: 1px solid black !important;border-bottom: 1px solid black !important;">
                <!-- <div class="col-md-3">
                    <div class="form-group">
                        <p>VAT (Y/N) :</p>
                        {!! Form::select('is_vat', ['N' => 'N', 'Y' => 'Y'], $product->is_vat, ['class' => 'form-control', 'style'=>'width:20%',  'maxlength' => '1', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <p>Vat % :</p>
                        {!! Form::number('vat_percentage', $product->vat_percentage, ['class' => 'form-control', 'style'=>'width:80%', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div> -->
                <!-- <div class="col-md-3">
                    <div class="form-group">
                        <p>NBT (Y/N) :</p>
                        {!! Form::select('is_nbt', ['N' => 'N', 'Y' => 'Y'], $product->is_nbt, ['class' => 'form-control', 'style'=>'width:20%',  'maxlength' => '1', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div> -->
                <div class="col-md-3">
                    <div class="form-group">
                        <p>Size / Gage (Y/N) :</p>
                        {!! Form::select('is_size', ['N' => 'N', 'Y' => 'Y'], $product->is_size, ['class' => 'form-control', 'style'=>'width:20%',  'maxlength' => '1', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <p>Min Sales Price :</p>
                        {!! Form::number('min_rate', $product->min_rate, ['class' => 'form-control input_number mousetrap', 'style'=>'width:80%', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <!-- <div class="col-md-3">
                    <div class="form-group">
                        <p>Is Variant Product? :</p>
                        {!! Form::select('is_variant', ['0' => 'N', '1' => 'Y'], $product->is_variant, ['class' => 'form-control', 'style'=>'width:20%',  'maxlength' => '1', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div> -->
                <div class="col-md-3">
                    <div class="form-group">
                        <p>Per Quantity Value :(For Retail Purpose)</p>
                        {!! Form::number('per_quantity_value', $product->per_quantity_value, ['class' => 'form-control', 'style'=>'width:80%', 'style' => 'height:40px;font-size:18px;']); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <p>Qty Unit :</p>
                        <select class="form-control" name="quantity_unit_id" style="height:40px;font-size:18px;">
                            <option value=" ">Select one</option>
                            @foreach($units as $per_unit)
                                <option value="{{$per_unit->id}}" {{$per_unit->id == $product->quantity_unit_id ? 'selected' : '' }}>{{$per_unit->code}} - {{$per_unit->description}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12" style="float:right">
                    <button type="submit" class="btn btn-lg btn-primary pull-right">SAVE</button>
                </div>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
<script>
var allFields = document.querySelectorAll(".register_form");
    console.log(allFields)

    let count = 0;

    for (var i = 0; i < allFields.length; i++) {
        console.log(i)
        allFields[i].addEventListener("keyup", function(event) {

            if (event.keyCode === 13) {
                // event.preventDefault();
                var n = f.name.value;
                if (this.parentElement.nextElementSibling
                        .querySelector('input')
                        && n1) {
                    count = count + 1;
                    this.parentElement.nextElementSibling.querySelector(
                            'input').focus();
                }
            }
        });

    }

    
    function readURL(input) {
        if (input.files && input.files[0]) {
        
        var reader = new FileReader();
        reader.onload = function (e) { 
            document.querySelector("#previewImg").setAttribute("src",e.target.result);
        };

        reader.readAsDataURL(input.files[0]); 
        }
    }

    $(document).on('change', 'select#select-group-id', function () {
        var id = $(this).val();
        var code = $(this).find(':selected').data('code');
        $('input#group-code').val(code);
        genCode();
        getSubGroup(id);
        
    });

    function getSubGroup(val)
    {
        const url = "{{action('GroupController@getSubGroup')}}";
        $.ajax({
            method: "GET",
            url: url,
            dataType: "html",
            data: {
                'group_id':val
            },
            success: function (ordinary) {
                if (ordinary) {
                    $('select#select-sub-group-id').html(ordinary);
                }
            }
        });
    }

    $(document).on('change', 'select#select-sub-group-id', function () {

        var id = $(this).val();
        var code = $(this).find(':selected').data('code');
        $('input#sub-group-code').val(code);
        genCode();
        getNetGroup(id);
    });

    function getNetGroup(val)
    {
        const url = "{{action('GroupController@getSubGroup')}}";
        $.ajax({
            method: "GET",
            url: url,
            dataType: "html",
            data: {
                'group_id':val
            },
            success: function (ordinary) {
                if (ordinary) {
                    $('select#select-nested-group-id').html(ordinary);
                }
            }
        });
    }
    $(document).on('change', 'select#select-nested-group-id', function () {

        var id = $(this).val();
        var code = $(this).find(':selected').data('code');
        $('input#net-group-code').val(code);
        genCode();
    });

    function genCode()
    {
        var serial = $('input#serial_number').val();

        var code = $('input#group-code').val();
        var sub_code = $('input#sub-group-code').val();
        var net_code = $('input#net-group-code').val();
        var serial_code = code + sub_code + net_code + serial;

        $('input#item-code').val(serial_code);
    }

   
    $(document).on('click', '.delete-image', function(e) { 
        e.preventDefault();
         var image_url = "{{$product->image}}";
        if(image_url !== ' ')
        {
        
            swal({
            title: 'SURE',
            text: 'ARE YOU DELETE PRODUCT IMAGE?',
            icon: "warning",
            buttons: true,
            dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var href = $(this).data('href');
                    var data = $(this).serialize();

                    $.ajax({
                        method: "DELETE",
                        url: href,
                        dataType: "json",
                        data: data,
                        success: function(result){
                            if(result.success == true){
                                toastr.success(result.msg);
                                window.location.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
        }
        else{
            $('#previewImg').attr('src', "{{asset('img/default.png')}}");
            $('#file-upload').val('');
            $('#fileSizeMessage').text('');
        }
    });
    

    </script>
    @endsection