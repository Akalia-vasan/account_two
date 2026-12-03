<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('SizeController@store'), 'method' => 'post', 'id' => 'size_add_form' ]) !!}

    <div class="modal-header">
      <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
      <h4 class="modal-title">Create Size</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('size', __( 'Size' ) . ':*') !!}
        {!! Form::number('size', null, ['class' => 'form-control', 'style'=>'height: 50px;', 'required' => 'required']); !!}
      </div>

    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">SAVE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal" id="modalClose">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->