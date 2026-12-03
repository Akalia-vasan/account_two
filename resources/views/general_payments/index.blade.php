@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2>GENERAL PAYMENTS</h2>
            @can("general-payment.create")
            <div class="box-tools">
                <a class="btn btn-lg btn-primary"  style="width:100px;font-size:22px"
                    href="{{route('general-payment.create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can("general-payment.view")
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered" id="facility_table">
                    <thead>
                        <tr>
                            <th>Ref No</th>
                            <th>Date</th>
                            <th>Debit Total</th>
                            <th>Credit Total</th>
                            <th>
                                Action
                            </th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        @endcan
    {!! Form::close() !!}   
</section>
@endsection
@section('javascript')
<script type="text/javascript">
    $(document).ready(function () {
        $('.btn.buttons-collection.btn-info span').text('Export')
        facility_table = $('#facility_table').DataTable({
            processing: true,
            serverSide: true,
            aaSorting: [[0, 'desc']],
            ajax: '/general-payments',
            columnDefs: [{
                "targets": [4],
                "orderable": false,
                "searchable": false
            }],
            language: {
                    paginate: {
                        previous: '<i class="fa fa-chevron-left"></i>', // Icon for previous page
                        next: '<i class="fa fa-chevron-right"></i>' // Icon for next page
                    },
                }
        });

        
        $(document).on('click', 'a.delete_button', function(){
            swal({
            title: 'SURE',
            text: 'ARE YOU DELETE ITEM',
            icon: "warning",
            buttons: true,
            dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var href = $(this).data('href');

                    $.ajax({
                        method: "DELETE",
                        url: href,
                        dataType: "json",
                        data: {
                            'id':$(this).data('id')
                        },
                        success: function(result){
                            if(result.success == true){
                                toastr.success(result.msg);
                                facility_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
        });

    });
</script>
@endsection