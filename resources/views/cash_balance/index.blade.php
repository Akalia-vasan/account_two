@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:black;color:skyblue;">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color:skyblue !important;">Cash Balance</h2>
            @can('cash-balance.create')
            <div class="box-tools">
                <a class="btn btn-lg btn-primary"  style="width:100px;font-size:22px"
                    href="{{action('CashBalanceController@create')}}" 
                    >
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can('cash-balance.view')
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="size_table">
                    <thead>
                        <tr>
                            <th>Reference No</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan
    </div>
    <div class="modal fade cash_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script>
    $(document).ready(function () {
        var size_table = $('#size_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/cash-balance',
            columnDefs: [{
                "targets": 2,
                "orderable": false,
                "searchable": false
            }]
        });
    });
    
    $(document).on('click', 'button#modalClose', function () {
        console.log('close button clicked');
        $('.cash_modal').modal('hide');
    });
    </script>
@endsection