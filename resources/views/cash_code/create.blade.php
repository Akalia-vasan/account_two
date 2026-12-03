<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('CashCodeController@store'), 'method' => 'post', 'id' => 'code_add_form' ]) !!}

    <div class="modal-header">
      <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
      <h4 class="modal-title">Create Cash Code</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('name', __( 'Name' ) . ':*') !!}
        {!! Form::text('name', null, ['class' => 'form-control', 'style'=>'height: 50px;font-size: 18px;', 'required' => 'required']); !!}
      </div>
      <div class="form-group">
        {!! Form::label('code', __( 'Code' ) . ':*') !!}
        {!! Form::text('code', null, ['class' => 'form-control', 'style'=>'height: 50px;font-size: 18px;', 'required' => 'required']); !!}
      </div>

    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">SAVE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal" id="modalClose">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->