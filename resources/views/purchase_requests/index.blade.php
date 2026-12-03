@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Purchase Requests</h2>
            @can("purchase-request.create")
            <div class="box-tools">
                <a class="btn btn-lg btn-primary"  style="width:100px;font-size:22px"
                    href="{{action('PurchaseRequestController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can("purchase-request.view")
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ref No</th>
                            <th>Staff</th>
                            <th>Store</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan
    </div>
    <div class="modal fade payment_modal" tabindex="-1" role="dialog" 
        aria-labelledby="gridSystemModalLabel">
        
    </div>
</section>
@endsection
@section('javascript')
<script src="{{ asset('js/payment.js') }}"></script>
    <script>
    $(document).ready(function () {
        var purchase_table = $('#size_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/purchase-request',
            columnDefs: [{
                "targets": [0,4,5],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'staff_name', name: 'staff_name' },
                { data: 'store_name', name: 'store_name' },
                { data: 'approval_status', name: 'approval_status' },
                { data: 'action', name: 'action' },
            ],
        });
    });  
    </script>
@endsection