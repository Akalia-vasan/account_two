@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Stock Transfer</h2>
            @can("transfer.create")
            <div class="box-tools">
                <a class="btn btn-lg btn-primary"   style="width:100px;font-size:22px"
                    href="{{action('StockTransferController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can("transfer.view")
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ref No.</th>
                            <th>Location From</th>
                            <th>Location To</th>
                            <th>Final Total.</th>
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
            ajax: '/stock-transfer',
            columnDefs: [{
                "targets": [4,5],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'location_from', name: 'l1.name' },
                { data: 'location_to', name: 'l2.name' },
                { data: 'final_total', name: 'final_total' },
                { data: 'action', name: 'action' },
            ],
        });
    });
    </script>
@endsection
