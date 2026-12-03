@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue">Representative Master</h2>
            @can('rep.create')
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('RepController@create')}}" 
                    data-container=".rep_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
            @endcan
        </div>
        @can('rep.view')
            <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                <div class="table-responsive">
                    <table width="100%"  class="table table-bordered" id="represent_table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        @endcan 
    </div>
    <div class="modal fade rep_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        var represent_table = $('#represent_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/representatives',
            columnDefs: [{
                "targets": 2,
                "orderable": false,
                "searchable": false
            }]
        });

        $(document).on('submit', 'form#rep_add_form', function (e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function (result) {
                    if (result.success == true) {
                        $('div.rep_modal').modal('hide');
                        toastr.success(result.msg);
                        represent_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'button.edit_rep_button', function () {

            $("div.rep_modal").load($(this).data('href'), function () {

                $(this).modal('show');

                $('form#rep_edit_form').submit(function (e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function (result) {
                            if (result.success == true) {
                                $('div.rep_modal').modal('hide');
                                toastr.success(result.msg);
                                represent_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                });
            });
        });
    });         
    </script>
@endsection