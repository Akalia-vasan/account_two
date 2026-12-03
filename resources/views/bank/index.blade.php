@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2>Bank Directory Maintenance</h2>
            @can('bank.create')
            <div class="box-tools">
                <button type="button" class="btn btn-lg btn-primary btn-modal" 
                    data-href="{{action('BankController@create')}}" 
                    data-container=".bank_modal">
                    <i class="fa fa-plus"></i>NEW</button>
            </div>
            @endcan
        </div>
        @can('bank.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="bank_table">
                    <thead>
                        <tr>
                            <th>Bank Code</th>
                            <th>Name Of Bank</th>
                            <th>Abbre.</th>
                            <th>No. Of Branch</th>
                            <th>Rec</th>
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
            ajax: '/bank-directory',
            columnDefs: [{
                "targets": 5,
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