<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('SubGroupController@update', $group->id), 'method' => 'post', 'id' => 'group_edit_form' ]) !!}

    <div class="modal-header">
      <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
      <h4 class="modal-title">Edit Group</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="form-group">
        {!! Form::label('parent_id', __( 'Parent Group' ) . ':*') !!}
        <select class="form-control select2" name="parent_id" id="parent_id" style="width:100%;height:50px !important;">
              <option value="">Select</option>
              @foreach($groups as $row)
                  <option value="{{$row->id}}" {{$row->id == $group->parent_id ? 'selected' : ''}}>{{$row->description}}</option>
              @endforeach
          </select>
        </div>
      <div class="form-group">
        {!! Form::label('description', __( 'Description' ) . ':*') !!}
          {!! Form::text('description', $group->description, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
      </div>

      <div class="form-group">
        {!! Form::label('code', __( 'Code' ) . ':*') !!}
          {!! Form::text('code', $group->code, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
      </div>

      
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <button type="button" class="btn btn-default" data-dismiss="modal"  id="modalClose">CLOSE</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->