@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2  style="color:skyblue !important;">CREADIT NOTE</h2>
            @can('sale-return.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('SaleReturnController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('sale-return.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="product_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ref No</th>
                            <th>Customer</th>
                            <th>Store</th>
                            <th>Total</th> 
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
        var purchase_table = $('#product_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/sale-returns',
            columnDefs: [{
                "targets": [4,5],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'account_name', name: 'account_name' },
                { data: 'name', name: 'name' },
                { data: 'grand_total', name: 'grand_total' },
                { data: 'action', name: 'action' },
            ],
        });
    });         
    </script>
@endsection