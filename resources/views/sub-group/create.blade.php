<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('SubGroupController@store'), 'method' => 'post', 'id' => 'group_add_form' ]) !!}

    <div class="modal-header">
      <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
      <h4 class="modal-title">Add Sub Group</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('parent_id', __( 'Parent Group' ) . ':*') !!}
        
          {!! Form::select('parent_id', $groups, null, ['class' => 'form-control', 'style'=>"height: 50px;", 'placeholder' => __( 'Select' ), 'required' ]); !!}
      </div>
      <div class="form-group">
        {!! Form::label('description', __( 'Description' ) . ':*') !!}
          {!! Form::text('description', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
      </div>
      <div class="form-group">
        {!! Form::label('code', __( 'Code' ) . ':*') !!}
          {!! Form::text('code', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
      </div>
      
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">SAVE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal"  id="modalClose">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->