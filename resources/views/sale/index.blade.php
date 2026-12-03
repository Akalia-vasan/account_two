@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Invoices</h2>
            <!-- @can('sale.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" style="width:100px;font-size:22px"
                    href="{{action('SellController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan -->
        </div>
        @can('sale.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <div class="input-group">
                            <button type="button" class="btn btn-primary" id="sell_date_filter" style="width: 25%">
                            <span>
                                <i class="fa fa-calendar"></i> Date
                            </span>
                            <i class="fa fa-caret-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Invoice No</th>
                            <th>bill No</th>
                            <th>Customer</th>
                            <th>Total Qty</th>
                            <th>Total Amount</th>
                            <th>Total Paid</th>
                            <th>Total Credit</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan 
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        $('#sell_date_filter').daterangepicker(
            dateRangeSettings,
            function (start, end) {
                $('#sell_date_filter span').html(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                size_table.ajax.reload();
            }
        );
        $('#sell_date_filter').on('cancel.daterangepicker', function(ev, picker) {
            $('#sell_date_filter').html('<i class="fa fa-calendar"></i> {{ __("messages.filter_by_date") }}');
            size_table.ajax.reload();
        });
        var size_table = $('#size_table').DataTable({
            processing: true,
            serverSide: true,
            "ajax": {
            "url": "/invoices",
            "data": function ( d ) {
                var start = $('#sell_date_filter').data('daterangepicker').startDate.format('YYYY-MM-DD');
                var end = $('#sell_date_filter').data('daterangepicker').endDate.format('YYYY-MM-DD');
                d.start_date = start;
                d.end_date = end;
            }
            },
            columnDefs: [{
                "targets": [5,6,7,8],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'bill_no', name: 'bill_no' },
                { data: 'account_name', name: 'account_name' },
                { data: 'total_qty', name: 'total_qty' },
                { data: 'final_total', name: 'final_total' },
                { data: 'total_paid', name: 'total_paid' },
                { data: 'due', name: 'due' },
                { data: 'action', name: 'action' },
            ],
        });
    });         
    </script>
@endsection