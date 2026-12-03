@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue !important;">Taxes</h2>
            @can('tax.create')
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('TaxController@create')}}" 
                    data-container=".tax_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
            @endcan
        </div>
        @can('tax.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="tax_table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Percentage</th>
                            <th>Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan 
    </div>
    <div class="modal fade tax_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        var tax_table = $('#tax_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/taxes',
            columnDefs: [{
                "targets": 3,
                "orderable": false,
                "searchable": false
            }]
        });

        $(document).on('submit', 'form#tax_add_form', function (e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function (result) {
                    if (result.success == true) {
                        $('div.tax_modal').modal('hide');
                        toastr.success(result.msg);
                        tax_table.ajax.reload();
                        location.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'button.edit_tax_button', function () {

            $("div.tax_modal").load($(this).data('href'), function () {

                $(this).modal('show');

                $('form#tax_edit_form').submit(function (e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function (result) {
                            if (result.success == true) {
                                $('div.tax_modal').modal('hide');
                                toastr.success(result.msg);
                                tax_table.ajax.reload();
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