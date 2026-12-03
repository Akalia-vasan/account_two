<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('BranchController@update', $branch->id), 'method' => 'post', 'id' => 'bank_add_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">Edit Branch Directory</h4>
    </div>

    <div class="modal-body" style="font-size:20px">
      <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('bank_id', __( 'Bank Code' ) . ':*') !!}
              <select name="bank_id" class="form-control" data-show-subtext="true" data-live-search="true" required style="height: 50px;">
                  <option>Select Bank</option>
                  @foreach($banks as $bank)
                  <option value="{{$bank->id}}" {{$branch->bank_id == $bank->id ? 'selected' : ''}}>{{$bank->code}} - {{$bank->name}}</option>
                  @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('code', __( 'Branch Code' ) . ':*') !!}
                {!! Form::number('code', $branch->code, ['class' => 'form-control', 'required', 'placeholder' => __( 'Code' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('name', __( 'Name Of Branch' ) . ':*') !!}
                {!! Form::text('name', $branch->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'Name' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label('abbre', __( 'Abbre.' ) . ':') !!}
                {!! Form::text('abbre', $branch->abbre, ['class' => 'form-control', 'placeholder' => __( 'Abbre.' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              {!! Form::label('c_mode', __( 'C Mode' ) . ':') !!}
                {!! Form::text('c_mode', $branch->c_mode, ['class' => 'form-control', 'placeholder' => __( 'C Mode' ), 'style'=>"height: 50px;" ]); !!}
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              {!! Form::label('c_days', __( 'C DAy' ) . ':') !!}
              {!! Form::number('c_days', $branch->c_days, ['class' => 'form-control', 'placeholder' => __( 'C DAy' ), 'style'=>'height: 50px;']); !!}
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              {!! Form::label('rec', __( 'Y/N' ) . ':') !!}
              {!! Form::text('rec', $branch->rec, ['class' => 'form-control', 'style'=>'height: 50px;']); !!}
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