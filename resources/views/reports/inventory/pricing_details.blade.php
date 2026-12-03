@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"   style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Price & Cost Information  Report</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div style=" display:flex;position: absolute;margin-left: 195px;margin-top: 28px;z-index:9;">
                        <select name="location" class="form-input" width="25%" id="select-department">
                           <option value="">Select Group</option>
                            @foreach($groups as $group)
                            <option value="{{$group->id}}">{{$group->description}}</option>
                            @endforeach
                        </select>    
                    </div>
            <div class="category-table" style="position: relative;padding: 15px;">
                <div class="table-responsive">
                    <table width="100%"  class="table display nowrap table-bordered" id="stock_report_table">
                        <thead>
                            <tr>
                                <th width="10%">Group</th>
                                <th width="10%">Code</th>
                                <th width="20%">Product</th>
                                <th width="10%">Retail Price</th>
                                <th width="10%">Wholesale Price</th>
                                <th width="10%">Purchase Rate</th>
                                <th width="10%">Minimum Rate</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        var ajax_url = "{{action('InventoryReportController@pricing')}}";
        facility_table = $('#stock_report_table').DataTable({
            processing: true,
            serverSide: true,
            aaSorting: [[0, 'desc']],
            "ajax": {
                "url": ajax_url,
                "data": function ( d ) {
                    d.group = $('select#select-department').val();
                }
            },
            columnDefs: [{
                "targets": [0],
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
                { data: 'group_name', name: 'group_name' },
                { data: 'code', name: 'code' },
                { data: 'product', name: 'product' },
                { data: 'retail_price', name: 'retail_price' },
                { data: 'wholesale_price', name: 'wholesale_price' },
                { data: 'purchase_rate', name: 'purchase_rate' },
                { data: 'min_rate', name: 'min_rate' },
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