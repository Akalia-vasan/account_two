<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('CreditTypeController@update', $type->id), 'method' => 'post', 'id' => 'credit_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Edit Credit Type</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('name', __( 'TYPE NAME' ) . ':*') !!}
          {!! Form::text('name', $type->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
      </div>

      <div class="form-group">
        {!! Form::label('code', __( 'SALCRTYPE' ) . ':*') !!}
          {!! Form::text('code', $type->code, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->