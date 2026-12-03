<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('UnitController@update', $unit->id), 'method' => 'post', 'id' => 'units_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Edit Unit</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      

      <div class="form-group">
        {!! Form::label('code', __( 'Code' ) . ':*') !!}
          {!! Form::text('code', $unit->code, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
      </div>
      <div class="form-group">
        {!! Form::label('description', __( 'Description' ) . ':*') !!}
          {!! Form::text('description', $unit->description, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
      </div>
      <div class="form-group">
          {!! Form::label('name', __( 'Parent Unit' ) . ':*') !!}
          {!! Form::select('parent_id', $units, $unit->parent_id, ['class' => 'form-control', 'placeholder' => 'Select Parent Unit' , 'style'=>"height: 50px;"]); !!}
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->