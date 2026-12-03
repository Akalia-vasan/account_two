@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2  style="color:skyblue !important;">STOCK LEDGER</h2>
            @can('product.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('ProductController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('product.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered nowrap whitespace" id="product_table">
                    <thead>
                        <tr>
                            <th>Group</th>
                            <th>Sub-Group</th>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Retail Price</th>
                            <th>Wholesale Price</th>
                            <th>Purchase Rate</th>
                            <th>Min Sales Price</th>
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
            ajax: '/products',
            columnDefs: [{
                "targets": 8,
                "orderable": false,
                "searchable": false
            }]
        });

        $('table#product_table tbody').on('click', 'a.delete-product', function (e) {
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