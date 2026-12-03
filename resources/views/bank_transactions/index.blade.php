@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">CHEQUE/CASH DEPOSIT</h2>
            @can('bank-transaction.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('BankTransactionController@create')}}" style="width:100px;font-size:22px">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('bank-transaction.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            
            <div class="category-table" style="position: relative;padding: 15px;">
                <div class="table-responsive">
                    <table width="100%"  class="table display nowrap table-bordered" id="stock_report_table">
                        <thead>
                            <tr>
                                <th width="10%">Ref No</th>
                                <th width="10%">Date</th>
                                <th width="20%">Bank</th>
                                <th width="10%">Mode</th>
                                <th width="10%">Source</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        @endcan
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        var ajax_url = "{{action('BankTransactionController@index')}}";
        facility_table = $('#stock_report_table').DataTable({
            processing: true,
            serverSide: true,
            aaSorting: [[0, 'desc']],
            "ajax": {
                "url": ajax_url,
                "data": function ( d ) {
                    d.location = $('select#select-department').val();
                }
            },
            columnDefs: [{
                "targets": [5],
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
                { data: 'ref_no', name: 'ref_no' },
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'bank_name', name: 'bank_name' },
                { data: 'mode', name: 'mode' },
                { data: 'source', name: 'source' },
                { data: 'action', name: 'action' },
            ],
            "fnDrawCallback": function (oSettings) {
                __currency_convert_recursively($('#stock_report_table'));
            },
            createdRow: function (row, data, dataIndex) {
                $(row).attr('class', 'clickable_td');
                $(row).attr('data-id', data.id);
            }
        });
        $('#select-department').change(function () {
            facility_table.ajax.reload();
        });
    });         
    </script>
@endsection