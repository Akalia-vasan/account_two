@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid"  style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2  style="color:skyblue;">Purchase Returns</h2>
            @can('purchase-return.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('PurchaseReturnController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('purchase-return.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ref No</th>
                            <th>Purchase No</th>
                            <th>Customer</th>
                            <th>Final Total</th>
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
            ajax: '/purchase-returns',
            columnDefs: [{
                "targets": [4],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'purchase_no', name: 'purchase_no' },
                { data: 'old_purchase_no', name: 'old_purchase_no' },
                { data: 'account_name', name: 'account_name' },
                { data: 'final_total', name: 'final_total' },
                { data: 'action', name: 'action' }
            ],
        });
    });         
    </script>
@endsection