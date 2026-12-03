@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content no-print" style="background:black">
    <div class="box box-solid" style="background:black;color:skyblue;">
        <div class="box-header">
        	<h2>GENERAL JOURNAL</h2>
            @can("general-journal.create")
            <div class="box-tools">
                <a class="btn btn-lg btn-primary"  style="width:100px;font-size:22px"
                    href="{{route('general-journal.create')}}">
                    <i class="fa fa-plus"></i>NEW</a>
            </div>
            @endcan
        </div>
        @can("general-journal.view")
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
            ajax: '/general-journals',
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
                },

            columns: [
                { data: 'ref_no', name: 'ref_no' },
                { data: 'date', name: 'date' },
                { data: 'debit_total', name: 'debit_total' },
                { data: 'credit_total', name: 'credit_total' },
                { data: 'action', name: 'action' }
            ],
            "fnDrawCallback": function (oSettings) {
                __currency_convert_recursively($('#facility_table'));
            },
            createdRow: function (row, data, dataIndex) {
                $(row).attr('class', 'clickable_td');
                $(row).attr('data-id', data.id);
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