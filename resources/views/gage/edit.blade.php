<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('GageController@update', $gage->id), 'method' => 'post', 'id' => 'gage_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Edit Gage</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('gage', __( 'Gage' ) . ':*') !!}
        {!! Form::number('gage', $gage->gage, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
      </div>

    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->