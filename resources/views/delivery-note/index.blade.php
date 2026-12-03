@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2>Delivery Note</h2>
            @can("delivery-note.create")
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" style="width:100px;font-size:22px"
                    href="{{action('DeliveryNoteController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can("delivery-note.view")
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Invoice No.</th>
                            <th>Bill No.</th>
                            
                            <th>M. AOD No.</th>
                            <th>Customer</th>
                            <th>Total Qty</th>
                            <th>Total Amount</th>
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
            ajax: '/delivery-notes',
            columnDefs: [{
                "targets": [4,5,6,7],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'ref', name: 'pt.invoice_no' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'm_aod_no', name: 'm_aod_no' },
                { data: 'account_name', name: 'account_name' },
                { data: 'total_qty', name: 'total_qty' },
                { data: 'final_total', name: 'final_total' },
                { data: 'action', name: 'action' },
            ],
        });
    });         
    </script>
@endsection