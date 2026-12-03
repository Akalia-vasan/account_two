@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue !important;">Store Maintenance</h2>
            @can('store.create')
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('StoreController@create')}}" 
                    data-container=".store_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
            @endcan
        </div>
        @can('store.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="store_table">
                    <thead>
                        <tr>
                            <th>Store No</th>
                            <th>Store Name</th>
                            <th>Address</th>
                            <th>Contact Person</th>
                            <th>Department</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan
    </div>
    <div class="modal fade store_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script>
    $(document).ready(function () {
        var store_table = $('#store_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/stores',
            columnDefs: [{
                "targets": 5,
                "orderable": false,
                "searchable": true
            }]
        });

        $(document).on('submit', 'form#store_add_form', function (e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function (result) {
                    if (result.success == true) {
                        $('div.store_modal').modal('hide');
                        toastr.success(result.msg);
                        store_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'button.edit_store_button', function () {

            $("div.store_modal").load($(this).data('href'), function () {

                $(this).modal('show');

                $('form#store_edit_form').submit(function (e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function (result) {
                            if (result.success == true) {
                                $('div.store_modal').modal('hide');
                                toastr.success(result.msg);
                                store_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                });
            });
        });
    });
     $(document).on('click', 'button#modalClose', function () {
        console.log('close button clicked');
        $('.store_modal').modal('hide');
    });       
    </script>
@endsection