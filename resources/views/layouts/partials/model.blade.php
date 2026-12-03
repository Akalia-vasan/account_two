<div class="modal fade" id="dayBookModal" tabindex="-1" aria-labelledby="dayBookModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        {!! Form::open(['url' => action('AccountController@dayBook'), 'method' => 'get', 'id' => 'day_book_form' ]) !!}
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="dayBookModalLabel">Day Book</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
             <div class="col-md-6">
              <input type="date" class="form-control" id="startDate" name="start_date" placeholder="Start Date" value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">SEARCH</button>
        </div>
      </div>
      {!! Form::close() !!}
    </div>
  </div>

  <div class="modal fade" id="purJournalModal" tabindex="-1" aria-labelledby="purJournalModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        {!! Form::open(['url' => action('PurchaseJournalController@index'), 'method' => 'get', 'id' => 'purchase_journal_form' ]) !!}
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="purJournalModalLabel">Local Purchase Journal</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
             <div class="col-md-6">
              <input type="date" class="form-control" id="startDate" name="start_date" placeholder="Start Date" value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
            </div>
            <div class="col-md-6">
              <input type="date" class="form-control" id="endDate" name="end_date" placeholder="End Date" value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">SEARCH</button>
        </div>
      </div>
      {!! Form::close() !!}
    </div>
  </div>

  <div class="modal fade" id="saleJournalModal" tabindex="-1" aria-labelledby="saleJournalModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        {!! Form::open(['url' => action('PurchaseJournalController@salesJou'), 'method' => 'get', 'id' => 'purchase_journal_form' ]) !!}
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="saleJournalModalLabel">Invoice Journal</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
             <div class="col-md-6">
              <input type="date" class="form-control" id="startDate" name="start_date" placeholder="Start Date" value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
            </div>
            <div class="col-md-6">
              <input type="date" class="form-control" id="endDate" name="end_date" placeholder="End Date" value="{{date('Y-m-d')}}" style="height:40px;font-size:18px;">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">SEARCH</button>
        </div>
      </div>
      {!! Form::close() !!}
    </div>
  </div>