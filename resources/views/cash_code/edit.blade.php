<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('CashCodeController@update', $code->id), 'method' => 'post', 'id' => 'code_edit_form' ]) !!}

    <div class="modal-header">
      <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
      <h4 class="modal-title">Edit Cash Code</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('name', __( 'Name' ) . ':*') !!}
        {!! Form::text('name', $code->name, ['class' => 'form-control', 'style'=>'height: 50px;font-size: 18px;', 'required' => 'required']); !!}
      </div>
      <div class="form-group">
        {!! Form::label('name', __( 'Code' ) . ':*') !!}
        {!! Form::text('code', $code->code, ['class' => 'form-control', 'style'=>'height: 50px;font-size: 18px;', 'required' => 'required']); !!}
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal" id="modalClose">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->