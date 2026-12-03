@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Chart of Accounts (Inventory Ledger) {{date('Y-m-d')}}</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="stock_report_table">
                    <thead>
                        <tr>
                            <th colspan="4" style="text-align:center">JT (PVT) LTD</th>
                        </tr>
                        <tr>
                            <th>Store</th>
                            <th>Code</th>
                            <th>Product</th>
                            <th>Open Stock</th>
                            <th>Import Stock</th>
                            <th>Local Stock</th>
                            <th>Total Stock</th>
                            <th>Total Sold Stock</th>
                            <th>Balance Stock</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        var ajax_url = "{{action('StockReportController@report')}}";
        facility_table = $('#stock_report_table').DataTable({
            processing: true,
            serverSide: true,
            aaSorting: [[0, 'desc']],
            "ajax": {
                "url": ajax_url,
                "data": function ( d ) {
                }
            },
            columnDefs: [{
                "targets": [8],
                "orderable": false,
                "searchable": false
            }],
            language: {
                    paginate: {
                        previous: '<i class="fa fa-chevron-left"></i>', // Icon for previous page
                        next: '<i class="fa fa-chevron-right"></i>' // Icon for next page
                    },
                },

            columns: [
                { data: 'store', name: 'store' },
                { data: 'sku', name: 'sku' },
                { data: 'name', name: 'name' },
                { data: 'open_stock', name: 'open_stock' },
                { data: 'import_stock', name: 'import_stock' },
                { data: 'purchase_stock', name: 'purchase_stock' },
                { data: 'balance_stock', name: 'balance_stock' },
                { data: 'total_sold', name: 'total_sold' },
                { data: 'grant_total', name: 'grant_total' },
            ],
            "fnDrawCallback": function (oSettings) {
                __currency_convert_recursively($('#stock_report_table'));
            },
            createdRow: function (row, data, dataIndex) {
                $(row).attr('class', 'clickable_td');
                $(row).attr('data-id', data.id);
            }
        });
    });         
    </script>
@endsection