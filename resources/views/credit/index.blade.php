@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue">Sales Credit Type</h2>
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('CreditTypeController@create')}}" 
                    data-container=".credit_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="credit_table">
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
    {!! Form::close() !!}   
    </div>
    <div class="modal fade credit_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        var credit_table = $('#credit_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/credit-types',
            columnDefs: [{
                "targets": 2,
                "orderable": false,
                "searchable": false
            }]
        });

        $(document).on('submit', 'form#credit_add_form', function (e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: "POST",
                url: $(this).attr("action"),
                dataType: "json",
                data: data,
                success: function (result) {
                    if (result.success == true) {
                        $('div.credit_modal').modal('hide');
                        toastr.success(result.msg);
                        credit_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
	    });

        $(document).on('click', 'button.edit_credit_button', function () {

            $("div.credit_modal").load($(this).data('href'), function () {

                $(this).modal('show');

                $('form#credit_edit_form').submit(function (e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function (result) {
                            if (result.success == true) {
                                $('div.credit_modal').modal('hide');
                                toastr.success(result.msg);
                                credit_table.ajax.reload();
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