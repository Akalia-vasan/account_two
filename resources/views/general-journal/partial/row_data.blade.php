<tr data-id="{{$row_count}}">
        <td>
        <strong>{{ $ledger->account_no}}</strong>
        </td>
        <td>
            {!! Form::hidden('data[' . $row_count . '][ledger_id]', $ledger->id ); !!}

           
           <strong>{{ $ledger->account_name}}</strong>
        </td>
        {!! Form::hidden('data[' . $row_count . '][quantity]', 1, ['class' => 'form-control input-sm purchase_quantity input_number mousetra']); !!}
        
        <td>
            {!! Form::text('data[' . $row_count . '][narration]',
            null, ['class' => 'form-control',  'style'=>"height:50px;font-size:18px;"]); !!}
            
        </td>
           
      
        <td>
            {!! Form::text('data[' . $row_count . '][debit]',
            number_format(0, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm ledger_debit input_number',  'style'=>"height:50px;font-size:18px;"]); !!}
            
        </td>

        <td>
            {!! Form::text('data[' . $row_count . '][credit]',
            number_format(0, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm ledger_credit input_number',  'style'=>"height:50px;font-size:18px;"]); !!}
            
        </td>
        
        
        <td>
            <div style="display:flex">
            <i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
        <?php $row_count++ ;?>
    </tr>

<input type="hidden" id="row_count" value="{{ $row_count }}">