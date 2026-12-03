@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"  style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2  style="color:skyblue;">Import L/C</h2>
            @can('import-purchase.update')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('ImportPurchaseController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('import-purchase.view')
            <div class="box-body"  style="margin-left:20px;margin-right:20px;">
                <div class="table-responsive">
                    <table width="100%"  class="table table-bordered" id="size_table">
                        <thead>
                            <tr>
                                <th>DOC No.</th>
                                <th>L/C No. Type</th>
                                <th>L/C No.</th>
                                <th>L/C Date</th>
                                <th>Currency</th>
                                <th>L/C Value</th>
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
        var size_table = $('#size_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/purchases/import',
            columnDefs: [{
                "targets": [5,6],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'doc_no', name: 'doc_no' },
                { data: 'lc_no_type', name: 'lc_no_type' },
                { data: 'lc_no', name: 'lc_no' },
                { data: 'lc_date', name: 'lc_date' },
                { data: 'code', name: 'code' },
                { data: 'lc_value', name: 'lc_value' },
                { data: 'action', name: 'action' },
            ],
        });
    });         
    </script>
@endsection