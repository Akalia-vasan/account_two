@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">Transfer Approvals</h2>
            <div class="box-tools">
            </div>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ref No.</th>
                            <th>Location</th>
                            <th>Transfer from</th>
                            <th>Final Total.</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div> 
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
            ajax: '/transfer-approval',
            columnDefs: [{
                "targets": [4,5],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'location_to', name: 'l2.name' },
                { data: 'location_from', name: 'l1.name' },
                { data: 'final_total', name: 'final_total' },
                { data: 'action', name: 'action' },
            ],
        });
    });
    </script>
@endsection
