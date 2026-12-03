@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2>Product Import</h2>
        </div>
        {!! Form::open(['url' => action('ItemImportController@store'), 'class' => '', 'method' => 'post', 'id' => 'add_item_import_form' , 'files' => true]) !!}
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            {!! Form::label('assignment_date', __( 'Data File' ) . ':') !!}
                            <input type="file" name="file" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-primary" style="width: 100px;font-weight: bold;font-size: 22px;">Import</button>
                    </div>
                    <div class="col-sm-3">
                        <a href="{{route('product-import.export')}}" class="btn btn-info" style="width: 100px;font-weight: bold;font-size: 22px;">Export</a>
                    </div>
                </div>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection