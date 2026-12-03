@extends('layouts.app')

@section('content')
<style>
</style>
<section class="content" style="background:blue">
    <div class="box box-solid">
        <div class="box-header">
        	<h2>Chart of Accounts Setup (Branch Directory) - {{date('Y-m-d')}}</h2>
        </div>
        <div class="box-body"  style="margin-left:20px;margin-right:20px;">
            <div class="table-responsive">
                <table width="100%"  class="table table-bordered table-striped" id="ledger_report_table">
                    <thead>
                        <tr>
                            <th colspan="4" style="text-align:center">JAYA Trading Company</th>
                        </tr>
                        <tr>
                            <th colspan="4"  style="text-align:center">Chart of Accounts Setup (Branch Directory) - {{date('Y-m-d')}}</th>
                        </tr>
                        <tr>
                            <th>Bank Code</th>
                            <th>Bran Code</th>
                            <th>Bran. Name</th>
                            <th>Bran. Abbr</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    {!! Form::close() !!}   
    </div>
</section>
@endsection
@section('javascript')
    <script>
    $(document).ready(function () {
        var ledger_report_table = $('#ledger_report_table').DataTable({
            processing: true,
            serverSide: true,
            
            "ajax": {
            "url": "/reports/branch-directory",
            "data": function ( d ) {
                d.from = $('input#from-input').val();
                d.to = $('input#to-input').val();
            }
        },
            columnDefs: [{
                "targets": 2,
                "orderable": false,
                "searchable": false
            }],
            buttons: [
          {
            extend: 'excelHtml5',
            title: 'JAYA Trading Company  Chart of Accounts Setup (Branch Directory) {{date('Y-m-d')}}',
            text: 'Excel',
            text:      '<i class="fa fa-file-excel-o"></i>',
            titleAttr: 'Excel'
          },
          {
            extend: 'pdfHtml5',
            title: 'JAYA Trading Company Chart of Accounts Setup (Branch Directory)  {{date('Y-m-d')}}',
            text: 'PDF',
            text:      '<i class="fa fa-file-o"></i>',
            titleAttr: 'Excel'
          },
          //'copyHtml5', 'pdfHtml5', 'csvHtml5', 'print'
        ],

        });
    });         
    </script>
@endsection