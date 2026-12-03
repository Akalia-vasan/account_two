@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue !important;">SIZE</h2>
            @can('size.create')
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('ManageUserController@create')}}" 
                    data-container=".users_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
            @endcan
        </div>
        @can('size.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan
    </div>
    <div class="modal fade users_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script>
    $(document).ready(function () {
        var size_table = $('#size_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/users',
            columnDefs: [{
                "targets": [3, 4],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'first_name', name: 'first_name' },
                { data: 'email', name: 'email' },
                { data: 'mobile', name: 'mobile' },
                { data: 'role', name: 'role' },
                { data: 'action', name: 'action' },
            ],
            "fnDrawCallback": function (oSettings) {
                __currency_convert_recursively($('#size_table'));
            },
            createdRow: function (row, data, dataIndex) {
                $(row).attr('class', 'clickable_td');
                $(row).attr('data-id', data.id);
            }
        });

        $(document).on('submit', 'form#size_add_form', function (e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function (result) {
                    if (result.success == true) {
                        $('div.users_modal').modal('hide');
                        toastr.success(result.msg);
                        size_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'button.edit_size_button', function () {

            $("div.users_modal").load($(this).data('href'), function () {

                $(this).modal('show');

                $('form#size_edit_form').submit(function (e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function (result) {
                            if (result.success == true) {
                                $('div.users_modal').modal('hide');
                                toastr.success(result.msg);
                                size_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                });
            });
        });
    });

    $(document).on( 'click', '.btn-modal', function(e){
            e.preventDefault();
            var container = $(this).data("container");

            $.ajax({
                url: $(this).data("href"),
                dataType: "html",
                success: function(result){
                    $(container).html(result).modal('show');
                }
            });
        });

        $(document).on('submit', 'form#user_add_form', function(e){
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function(result){
                    if(result.success == true){
                        $('div.users_modal').modal('hide');
                        toastr.success(result.msg);
                        size_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'a.edit_user_button', function(){

            $( "div.users_modal" ).load( $(this).data('href'), function(){

                $(this).modal('show');

                $('form#user_edit_form').submit(function(e){
                    e.preventDefault();
                    var data = $(this).serialize();

                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function(result){
                            if(result.success == true){
                                $('div.users_modal').modal('hide');
                                toastr.success(result.msg);
                                size_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                });
            });
        });

        $(document).on('click', 'a.delete_user_button', function(){
            swal({
            title: 'SURE',
            text: 'ARE YOU DELETE USER',
            icon: "warning",
            buttons: true,
            dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var href = $(this).data('href');
                    var data = $(this).serialize();

                    $.ajax({
                        method: "DELETE",
                        url: href,
                        dataType: "json",
                        data: data,
                        success: function(result){
                            if(result.success == true){
                                toastr.success(result.msg);
                                size_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
        });
  
    
    $(document).on('click', 'button#modalClose', function () {
        console.log('close button clicked');
        $('.users_modal').modal('hide');
    });
    </script>
@endsection