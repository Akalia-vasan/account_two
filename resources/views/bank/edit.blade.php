<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('BankController@update', $bank->id), 'method' => 'post', 'id' => 'bank_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Edit Bank Directory</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('code', __( 'Bank Code' ) . ':*') !!}
                {!! Form::text('code', $bank->code, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('name', __( 'Name Of Bank' ) . ':*') !!}
                {!! Form::text('name', $bank->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('abbre', __( 'Abbre.' ) . ':') !!}
                {!! Form::text('abbre', $bank->abbre, ['class' => 'form-control', 'placeholder' => __( 'Abbre.' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('no_of_branch', __( 'No. of branch' ) . ':') !!}
              {!! Form::number('no_of_branch', $bank->no_of_branch, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('rec', __( 'Rec' ) . ':') !!}
              {!! Form::text('rec', $bank->rec, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
            </div>
          </div>
      </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->