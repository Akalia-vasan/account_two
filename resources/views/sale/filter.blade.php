<div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="saleTypeModalLabel">Select Sales Type</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <a href="{{ action('SellController@create', ['type' => 1])}}">Sales Vat</a>
            </div>
            <div class="col-md-6">
              <a href="{{ action('SellController@createNoneVat', ['type' => 2])}}">Sales Vat Non. Clearance</a>
            </div>
          </div>
        </div>
        <div class="modal-footer">
        </div>
      </div>
    </div>