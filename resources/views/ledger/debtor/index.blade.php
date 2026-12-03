@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">CONTACT LEDGER</h2>
            @can('contact-ledger.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('DebitorLedgerController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('contact-ledger.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="product_table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Ledger Type</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>Status</th>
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
        var product_table = $('#product_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/contact-ledger',
            columnDefs: [{
                "targets": 6,
                "orderable": false,
                "searchable": false
            }]
        });

        $('table#product_table tbody').on('click', 'a.delete-general-leger', function (e) {
            e.preventDefault();
            swal({
                title: LANG.sure,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var href = $(this).attr('href');
                    $.ajax({
                        method: "DELETE",
                        url: href,
                        dataType: "json",
                        success: function (result) {
                            if (result.success == true) {
                                toastr.success(result.msg);
                                product_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
	    });
    });         
    </script>
@endsection