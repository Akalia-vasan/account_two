<div id="preview_body" style="background: #fff ;color: #000;">
@php
	$loop_count = 0;
@endphp
@foreach($product_details as $details)
	@while($details['qty'] > 0)
		@php
			$loop_count += 1;
			$is_new_row = (!$barcode_details->is_continuous) && (($loop_count == 1) || ($loop_count % $barcode_details->stickers_in_one_row) == 1) ? true : false;
		@endphp

		@if(($barcode_details->is_continuous && $loop_count == 1) || (!$barcode_details->is_continuous && ($loop_count % $barcode_details->stickers_in_one_sheet) == 1))
			{{-- Actual Paper --}}
			<div style="@if(!$barcode_details->is_continuous) height:{{$barcode_details->paper_height}}in !important; @else height:100% !important; @endif width:{{$barcode_details->paper_width}}in !important; line-height: 16px !important;" class="label-border-outer">

			{{-- Paper Internal --}}
			<div style="margin-top:{{$barcode_details->top_margin}}in !important; margin-bottom:{{$barcode_details->top_margin}}in !important; margin-left:{{$barcode_details->left_margin}}in !important;margin-right:{{$barcode_details->left_margin}}in !important;" class="label-border-internal">
		@endif

		@if((!$barcode_details->is_continuous) && ($loop_count % $barcode_details->stickers_in_one_sheet) <= $barcode_details->stickers_in_one_row)
			@php $first_row = true @endphp
		@elseif($barcode_details->is_continuous && ($loop_count <= $barcode_details->stickers_in_one_row) )
			@php $first_row = true @endphp
		@else
			@php $first_row = false @endphp
		@endif

		<div style="height:{{$barcode_details->height}}in !important; line-height: {{$barcode_details->height}}in; width:{{$barcode_details->width*0.97}}in !important; display: inline-block; @if(!$is_new_row) margin-left:{{$barcode_details->col_distance}}in !important; @endif @if(!$first_row)margin-top:{{$barcode_details->row_distance}}in !important; @endif" class="sticker-border text-center">
		<div style="display:inline-block;vertical-align:middle;line-height:16px !important;">
			{{-- Business Name --}}
				<b style="display: block !important;font-size:14px;" class="text-uppercase">JT Lanka</b>

			{{-- Product Name --}}
			@if(!empty($print['name']))
				<span style="display: block !important;font-size:12px;">
					{{$details['details']->product_actual_name}}
				</span>
			@endif

			{{-- Price --}}
			@if(!empty($print['price']))
				<span style="font-size:12px;">Price:</span>
				<span class="display_currency" data-currency_symbol = true style="font-size:12px;">
					{{$details['details']->retail_price}}
				</span>
			@endif
            @php

    $generatorPNG = new Picqer\Barcode\BarcodeGeneratorPNG();

@endphp

  

  
			{{-- Barcode --}}
			<img class="center-block" style="max-width:90% !important;max-height: {{$barcode_details->height/4}}in !important; opacity: 0.9" src="data:image/png;base64,{{base64_encode($generatorPNG->getBarcode($details['details']->code, $generatorPNG::TYPE_CODE_128))}}">

		</div>
		</div>

		@if(!$barcode_details->is_continuous && ($loop_count % $barcode_details->stickers_in_one_sheet) == 0)
			{{-- Actual Paper --}}
			</div>

			{{-- Paper Internal --}}
			</div>
		@endif

		@php
			$details['qty'] = $details['qty'] - 1;
		@endphp
	@endwhile
@endforeach

@if($barcode_details->is_continuous || ($loop_count % $barcode_details->stickers_in_one_sheet) != 0)
	{{-- Actual Paper --}}
	</div>

	{{-- Paper Internal --}}
	</div>
@endif

</div>

<style type="text/css">

	@media print{
		#preview_body{
			display: block !important;
		}
	}
	@page {
		size: {{$barcode_details->paper_width}}in @if($barcode_details->paper_height != 0){{$barcode_details->paper_height}}in @endif;

		/*width: {{$barcode_details->paper_width}}in !important;*/
		/*height:@if($barcode_details->paper_height != 0){{$barcode_details->paper_height}}in !important @else auto @endif;*/
		margin-top: 0in;
		margin-bottom: 0in;
		margin-left: 0in;
		margin-right: 0in;
		
		@if($barcode_details->is_continuous)
			page-break-inside : avoid !important;
		@endif
	}
</style>