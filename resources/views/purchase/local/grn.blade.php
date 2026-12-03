@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">GRN</h2>
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('GRNController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Delivery Date</th>
                            <th>Status</th>
                            <th>Inv. No</th>
                            <th>PO No</th>
                            <th>Account</th>
                            <th>Tot Amount</th>
                            <th>Paid Amount</th>
                            <th>Due Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    {!! Form::close() !!}   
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
            ajax: '/purchases/grn',
            columnDefs: [{
                "targets": [6,7,8,9],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'delivery_date', name: 'delivery_date' },
                { data: 'main_status', name: 'main_status' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'purchase_no', name: 'purchase_no' },
                { data: 'account_name', name: 'account_name' },
                { data: 'final_total', name: 'final_total' },
                { data: 'total_paid', name: 'total_paid' },
                { data: 'due', name: 'due' },
                { data: 'action', name: 'action' },
            ],
        });
    });         
    </script>
@endsection