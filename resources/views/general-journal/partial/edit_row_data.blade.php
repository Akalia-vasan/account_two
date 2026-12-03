 <?php $row_count = 0; ?>
 @foreach($journal->lines_of_ledger as $line)
        <tr>
            {!! Form::hidden('data[' . $loop->index . '][line_id]',
                    $line->id); !!}
        <td>
        <strong>{{ $line->ledger->account_no}}</strong>
        </td>
        <td>
            {!! Form::hidden('data[' . $loop->index . '][ledger_id]', $line->ledger->id ); !!}

           
           <strong>{{ $line->ledger->account_name}}</strong>
        </td>
        {!! Form::hidden('data[' . $loop->index . '][quantity]', 1, ['class' => 'form-control input-sm purchase_quantity input_number mousetra']); !!}
        
        <td>
            {!! Form::text('data[' . $loop->index . '][narration]',
            $line->narration, ['class' => 'form-control',  'style'=>"height:50px;font-size:18px;"]); !!}
            
        </td>
           
      
        <td>
            {!! Form::text('data[' . $loop->index . '][debit]',
            number_format($line->debit, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm ledger_debit input_number',  'style'=>"height:50px;font-size:18px;"]); !!}
            
        </td>

        <td>
            {!! Form::text('data[' . $loop->index . '][credit]',
            number_format($line->credit, 2, $currency_details->decimal_separator, $currency_details->thousand_separator), ['class' => 'form-control input-sm ledger_credit input_number',  'style'=>"height:50px;font-size:18px;"]); !!}
            
        </td>
        
        
        <td>
            <div style="display:flex">
            <i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i>
            <!-- &nbsp;
            <button type="button" title="View_stock adjustment details" class="btn btn-primary btn-xs view_stock_adjustment"><i class="fa fa-diamond text-info" title="Remove" style="cursor:pointer;"></i></button> -->
            </div>
        </td>
    </tr>
    <?php $row_count = $loop->index + 1 ; ?>
@endforeach

<input type="hidden" id="row_count" value="{{ $row_count }}">