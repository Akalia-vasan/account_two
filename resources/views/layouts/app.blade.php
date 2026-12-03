@inject('request', 'Illuminate\Http\Request')

@if($request->segment(1) == 'pos' && ($request->segment(2) == 'create' || $request->segment(3) == 'edit'))
    @php
        $pos_layout = true;
    @endphp
@else
    @php
        $pos_layout = false;
    @endphp
@endif

<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>JT Lanka PVT LTD</title> 

        <script src="{{ asset('AdminLTE/plugins/pace/pace.min.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('AdminLTE/plugins/pace/pace.css') }}">

        @include('layouts.partials.css')

        @yield('css')
    </head>

    <body class="@if($pos_layout) hold-transition lockscreen @else hold-transition skin-@if(!empty(session('business.theme_color'))){{session('business.theme_color')}}@else{{'blue'}}@endif sidebar-mini @endif">
        <div class="wrapper">
            <script type="text/javascript">
                if(localStorage.getItem("upos_sidebar_collapse") == 'true'){
                    var body = document.getElementsByTagName("body")[0];
                    body.className += " sidebar-collapse";
                }
            </script>
                @include('layouts.partials.header')
                @include('layouts.partials.side_bar')

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper" style="font-size:2.5rem;">
                <input type="hidden" id="__code" value="LKR">
                <input type="hidden" id="__symbol" value="₨">
                <input type="hidden" id="__thousand" value=",">
                <input type="hidden" id="__decimal" value=".">
                <input type="hidden" id="__symbol_placement" value="before">
                <!-- End of currency related field-->
                @yield('content')

                <!-- This will be printed -->
                <section class="invoice print_section" id="receipt_section">
                </section>

</br>
                
            </div>


        </div>

        @include('layouts.partials.script')
        <div class="modal fade view_modal" tabindex="-1" role="dialog" 
        aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade purchaseModal in" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
        </div>
        <div class="modal fade saleTypeModal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
        </div>
        <div class="modal fade bankModal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade movementModal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade summaryReportModal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade reSSCLReportModal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade dailyReportModal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel"></div>
    </body>

</html>