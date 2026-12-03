<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('ManageUserController@store'), 'method' => 'post', 'id' => 'size_add_form' ]) !!}

    <div class="modal-header">
      <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
      <h4 class="modal-title">Create User</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('first_name', __( 'First Name' ) . ':*') !!}
        {!! Form::text('first_name', null, ['class' => 'form-control', 'style'=>'height: 50px;', 'required' => 'required']); !!}
      </div>
      <div class="form-group">
        {!! Form::label('email', __( 'Email' ) . ':*') !!}
        {!! Form::email('email', null, ['class' => 'form-control', 'style'=>'height: 50px;', 'required' => 'required']); !!}
      </div>
      <div class="form-group">
        {!! Form::label('mobile', __( 'Contact' ) . ':*') !!}
        {!! Form::number('mobile', null, ['class' => 'form-control', 'style'=>'height: 50px;', 'required' => 'required']); !!}
      </div>
      <div class="form-group">
        {!! Form::label('last_name', __( 'User Name' ) . ':') !!}
        {!! Form::text('username', null, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
    </div>
      <div class="form-group">
        {!! Form::label('password', __( 'Password' ) . ':*') !!}
        {!! Form::password('password', ['class' => 'form-control', 'style'=>'height: 50px;', 'required' => 'required']); !!}
    </div>

      <div class="form-group">
        {!! Form::label('role', __( 'Role' ) . ':*') !!}
        {!! Form::select('role', $roles, null, ['class' => 'form-control', 'style'=>'height: 50px;', 'required' => 'required', 'placeholder' => 'Select Role']); !!}
      </div>

    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">SAVE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal" id="modalClose">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->