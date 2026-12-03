<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('TaxController@store'), 'method' => 'post', 'id' => 'tax_add_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Add Tax</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <!-- <div class="form-group">
        {!! Form::label('description', __( 'Description' ) . ':*') !!}
          {!! Form::text('description', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
      </div> -->

      
      <div class="form-group">
        {!! Form::label('name', __( 'Name' ) . ':*') !!}
          {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
      </div>
      <div class="form-group">
        {!! Form::label('tax_amount', __( 'Percentage' ) . ':*') !!}
          {!! Form::text('tax_amount', null, ['class' => 'form-control input_number mousetrap', 'required', 'placeholder' => __( 'Percentage' ), 'style'=>"height: 50px;" ]); !!}
      </div>
      <div class="form-group">
          {!! Form::label('type', __( 'Type' ) . ':*') !!}
          {!! Form::select('type', ['exclude' => 'Exclude', 'including' => 'Including'], null, ['class' => 'form-control', 'placeholder' => 'Select' , 'style'=>"height: 50px;", 'required']); !!}
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">SAVE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->