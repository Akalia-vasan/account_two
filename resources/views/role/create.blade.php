@extends('layouts.app')
@section('title', __('Add Role'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>Create Role</h1>
</section>

<!-- Main content -->
<section class="content">
  <div class="box" >
    <div class="box-body" style="color: #000000;">
      {!! Form::open(['url' => action('RoleController@store'), 'method' => 'post', 'id' => 'role_add_form' ]) !!}
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label('name', __( 'Role Name' ) . ':*') !!}
              {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'NAME' ) ]); !!}
          </div>
        </div>
      </div>
      
        <div class="row">
            <div class="col-md-3">
            <label>Permissions:</label> 
            </div>
        </div>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Role</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'role.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Role View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'role.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Role Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'role.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Role Update' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'role.delete', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Role Delete' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Product</h1>
            </div>
            <div class="col-md-2">
                <div class="checkbox">
                    <label>
                        <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                    </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'product.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'product.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'product.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'product.delete', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Delete' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product-image.delete', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Image Delete' ) }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.opening_stock', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Opening Stock' ) }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'lable-print.access', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Lable Print' ) }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'import.create', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Item Import' ) }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Group</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'group.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'group.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'group.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Sub Group</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'sub-group.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'sub-group.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'sub-group.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Size</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'size.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'size.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'size.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Size</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'size.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'size.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'size.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Unit</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'unit.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'unit.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'unit.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Contact Ledger</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'contact-ledger.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'contact-ledger.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'contact-ledger.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'contact-ledger.delete', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Delete' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Tax</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'tax.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'tax.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'tax.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Store</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'store.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'store.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'store.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Bank</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'bank.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'bank.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'bank.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Branch</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'branch.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'branch.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'branch.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
         <div class="row check_group">
            <div class="col-md-1">
            <h1>Representative Master</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'rep.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'rep.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'rep.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>GRN</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'grn.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'grn.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'grn.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Import Purchase</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'import-purchase.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'import-purchase.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'import-purchase.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-3">
            <h1>@lang( 'Location Access' )</h1>
            </div>
            <div class="col-md-9">
            <div class="col-md-3">
                <div class="checkbox">
                    <label>
                    {!! Form::checkbox('permissions[]', 'access_all_locations', true, 
                    [ 'class' => 'input-icheck']); !!} {{ __( 'Select All' ) }} 
                    </label>
                </div>
            </div>
            @foreach($locations as $location)
            <div class="col-md-4">
                <div class="checkbox">
                <label>
                    {!! Form::checkbox('location_permissions[]', 'locations.' . $location->id, false, 
                    [ 'class' => 'input-icheck']); !!} {{ $location->name }}
                </label>
                </div>
            </div>
            @endforeach
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Purchase Return</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'purchase-return.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'purchase-return.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Whole Sales</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'sale.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'sale.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'sale.print', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Print Rec.' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Retail</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'retail.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'retail.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'retail.print', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Print Rec.' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Quotation</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'quotation.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'quotation.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'quotation.print', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Print Rec.' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Delivery Note</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'delivery-note.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'delivery-note.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'delivery-note.print', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Print Rec.' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Bill Adjustment</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'bill-adjustment.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'bill-adjustment.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'bill-adjustment.print', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Print Rec.' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>CHEQUE/CASH Deposit</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'bank-transaction.view', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'bank-transaction.create', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>GENERAL JOURNAL</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'general-journal.view', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'general-journal.create', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'general-journal.update', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'general-journal.delete', false, 
                                [ 'class' => 'input-icheck']); !!} {{ __( 'Delete' ) }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Stock Adjustment</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'adjustment.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'adjustment.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Stock Transfer</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'transfer.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'transfer.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'transfer.print', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Print' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Manufacture</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'manufacture.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'manufacture.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Petty Cash Type</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-type.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-type.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-type.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Petty Cash</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-cash.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-cash.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-cash.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-cash.approval', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Approval View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-cash.approve', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Approve' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-cash.reject', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Reject' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'petty-cash.sent-mail', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Send Mail' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'approval.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Approval List' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
                <h1>Purchase Request</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'purchase-request.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'purchase-request.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row check_group">
            <div class="col-md-1">
            <h1>Cash Code</h1>
            </div>
            <div class="col-md-2">
            <div class="checkbox">
                <label>
                    <input type="checkbox" class="check_all input-icheck" > {{ __( 'Select All' ) }}
                </label>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'cash-code.view', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'View' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'cash-code.create', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Create' ) }}
                        </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'cash-code.update', false, 
                            [ 'class' => 'input-icheck']); !!} {{ __( 'Update' ) }}
                        </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
      {!! Form::close() !!}
    </div>
  </div>

</section>
<!-- /.content -->
@endsection