@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue">Bank & Branches Maintenance</h2>
            @can('branch.create')
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('BranchController@create')}}" 
                    data-container=".bank_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
            @endcan
        </div>
        @can('branch.view')
            <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                <div class="table-responsive">
                    <table width="100%"  class="table table-bordered" id="bank_table">
                        <thead>
                            <tr>
                                <th>Bank Code</th>
                                <th>Bank Name</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Abbre.</th>
                                <th>C Mode</th>
                                <th>C Day</th>
                                <th>Y/N</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        @endcan
    </div>
    <div class="modal fade bank_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
<script>
    $(document).ready(function () {
        var bank_table = $('#bank_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/branch-directory',
            columnDefs: [{
                "targets": 4,
                "orderable": false,
                "searchable": true
            }]
        });

        $(document).on('submit', 'form#bank_add_form', function (e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function (result) {
                    if (result.success == true) {
                        $('div.bank_modal').modal('hide');
                        toastr.success(result.msg);
                        bank_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'button.edit_bank_button', function () {

            $("div.bank_modal").load($(this).data('href'), function () {

                $(this).modal('show');

                $('form#bank_edit_form').submit(function (e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function (result) {
                            if (result.success == true) {
                                $('div.bank_modal').modal('hide');
                                toastr.success(result.msg);
                                bank_table.ajax.reload();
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