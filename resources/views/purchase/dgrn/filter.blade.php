<div class="modal-dialog"  role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="purchaseModalLabel">Purchase Location</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row">
            <div class="col-md-6">
                <a href="{{ action('DirGRNController@createStore', ['type' => 1])}}">Store</a>
            </div>
            <div class="col-md-6">
                <a href="{{ action('DirGRNController@create', ['type' => 2])}}">Factory</a>
            </div>
            </div>
        </div>
        <div class="modal-footer">
        </div>
    </div>
</div>