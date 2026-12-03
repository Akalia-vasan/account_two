<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('CreditCardController@store'), 'method' => 'post', 'id' => 'card_add_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Add Credit Card</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('code', __( 'Code' ) . ':*') !!}
                {!! Form::text('code', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('name', __( 'Name Of Crdit Card' ) . ':*') !!}
                {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('commission', __( 'Commission' ) . ':') !!}
              {!! Form::number('commission', null, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('account', __( 'Cre. A/C' ) . ':') !!}
                {!! Form::text('account', null, ['class' => 'form-control', 'placeholder' => __( 'Cre. A/C' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('rec', __( 'Rec' ) . ':') !!}
              {!! Form::text('rec', null, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
            </div>
          </div>
      </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">SAVE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->