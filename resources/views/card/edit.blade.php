<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('CreditCardController@update', $card->id), 'method' => 'post', 'id' => 'card_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Edit Credit Card</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('code', __( 'Code' ) . ':*') !!}
                {!! Form::text('code', $card->code, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('name', __( 'Name Of Crdit Card' ) . ':*') !!}
                {!! Form::text('name', $card->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('commission', __( 'Commission' ) . ':') !!}
              {!! Form::number('commission', $card->commission, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('account', __( 'Cre. A/C' ) . ':') !!}
                {!! Form::text('account', $card->account, ['class' => 'form-control', 'placeholder' => __( 'Cre. A/C' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('rec', __( 'Rec' ) . ':') !!}
              {!! Form::text('rec', $card->rec, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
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