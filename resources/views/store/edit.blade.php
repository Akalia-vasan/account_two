<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('StoreController@update', $store->id), 'method' => 'post', 'id' => 'store_edit_form' ]) !!}

    <div class="modal-header">
      <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
      <h4 class="modal-title">Edit Store</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('store_no', __( 'Store No' ) . ':*') !!}
                {!! Form::text('store_no', $store->store_no, ['class' => 'form-control', 'required', 'placeholder' => __( 'Store No' ), 'style'=>"height: 50px;" , 'maxlength'=> '2']); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('name', __( 'Store Name' ) . ':*') !!}
                {!! Form::text('name', $store->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'Store Name' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('address', __( 'Address' ) . ':') !!}
              {!! Form::textarea('address', $store->address, ['class' => 'form-control', 'style'=>'height: 50px;', 'raws' => '3']); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('contact_person', __( 'Contact Person' ) . ':') !!}
                {!! Form::text('contact_person', $store->contact_person, ['class' => 'form-control', 'placeholder' => __( 'Contact Person' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('phone', __( 'Telephone' ) . ':') !!}
                {!! Form::text('phone', $store->phone, ['class' => 'form-control', 'placeholder' => __( 'Telephone' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('department', __( 'Department' ) . ':') !!}
              {!! Form::text('department', $store->department, ['class' => 'form-control', 'style'=>'height: 50px;', 'maxlength'=> '2']); !!}
            </div>
          </div>
      </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal" id="modalClose">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->