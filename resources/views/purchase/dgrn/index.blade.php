@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue;">GRN</h2>
            @can('grn.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary" 
                    href="{{action('DirGRNController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('grn.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>GRN No</th>
                            <th>PO No</th>
                            <th>Account</th>
                            <th>Tot Amount</th>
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
            ajax: '/direct-grn',
            columnDefs: [{
                "targets": [4],
                "orderable": false,
                "searchable": false
            }],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'purchase_no', name: 'purchase_no' },
                { data: 'account_name', name: 'account_name' },
                { data: 'final_total', name: 'final_total' },
                { data: 'action', name: 'action' },
            ],
        });
    });
    $(document).on('click', 'button.print-invoice', function (e) {
		e.preventDefault();
		var href = $(this).data('href');

		$.ajax({
			method: "GET",
			url: href,
			dataType: "json",
			success: function (result) {

				if (result.html_content != '') {
					$('#receipt_section').html(result.html_content);
					setTimeout(function () { window.print(); }, 1000);
				} else {
					toastr.error(result.msg);
				}
			}
		});
	});     
    </script>
@endsection