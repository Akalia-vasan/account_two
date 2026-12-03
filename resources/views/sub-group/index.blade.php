@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue">Sub Group</h2>
            @can('sub-group.create')
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('SubGroupController@create')}}" 
                    data-container=".group_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
            @endcan
        </div>
        @can('sub-group.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="group_table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Parent Group</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan  
    </div>
    <div class="modal fade group_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script>
    $(document).ready(function () {
        var group_table = $('#group_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/sub-groups',
            columnDefs: [{
                "targets": 3,
                "orderable": false,
                "searchable": false
            }]
        });

        $(document).on('submit', 'form#group_add_form', function (e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function (result) {
                    if (result.success == true) {
                        $('div.group_modal').modal('hide');
                        toastr.success(result.msg);
                        group_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'button.edit_group_button', function () {

            $("div.group_modal").load($(this).data('href'), function () {

                $(this).modal('show');

                $('form#group_edit_form').submit(function (e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function (result) {
                            if (result.success == true) {
                                $('div.group_modal').modal('hide');
                                toastr.success(result.msg);
                                group_table.ajax.reload();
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
            $('.group_modal').modal('hide');
        })            
    </script>
@endsection