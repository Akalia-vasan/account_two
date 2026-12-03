@extends('layouts.app')

@section('content')
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2 style="color: #ffff;">STOCK ADJUSTMENT</h2>
             @can('adjustment.create')   
            <div class="box-tools">
                <a class="btn btn-lg btn-primary"  style="width:100px;font-size:22px"
                    href="{{action('StockAdjustmentController@create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            @can('adjustment.view')
            <div class="category-table" style="position: relative;">
                <div class="table-responsive">
                    <table width="100%"  class="table table-bordered" id="stock_adjustment_table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Ref No.</th>
                                <th>Location</th>
                                <th>Adjustment type</th>
                                <th>Total amount recovered</th>
                                <th>Reason</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            @endcan
        </div> 
    </div>
    
</section>
@endsection
@section('javascript')
<link rel="stylesheet" href="{{ asset('AdminLTE/plugins/daterangepicker/daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('AdminLTE/plugins/datepicker/bootstrap-datepicker.min.css') }}">
<script src="{{asset('js/stock_adjustment.js')}}"></script>

</script>
@endsection