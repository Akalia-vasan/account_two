<div class="modal-dialog">
      {!! Form::open(['url' => action('InventoryReportController@index'), 'method' => 'get', 'id' => 'movement_report_form' ]) !!}
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">STOCK MOVEMENT REPORT</h1>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <select name="location" class="form-control" id="select-department" style="height:40px;font-size:18px;">
                  <option value="">Select Store</option>
                  @foreach(App\Models\Store::all() as $location)
                  <option value="{{$location->id}}">{{$location->name}}</option>
                  @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <!-- <input type="date" class="form-control" id="endDate" name="endDate" placeholder="End Date"> -->
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">SEARCH</button>
        </div>
        {!! Form::close() !!}
      </div>
    </div>