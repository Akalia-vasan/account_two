<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('TransactionPaymentController@store'), 'method' => 'post', 'id' => 'transaction_payment_add_form' ]) !!}
    {!! Form::hidden('transaction_id', $transaction->id); !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'Add Payment' )</h4>
    </div>

    <div class="modal-body" style="font-size:14px !important">
        <div class="row">
            <div class="col-md-4">
                <div class="well">
                    <strong>
                    @lang('Creditor') 
                    
                    </strong>:{{ $transaction->account->account_name }}<br>
                </div>
            </div>
            <div class="col-md-4">
                <div class="well">
                        <strong>@lang('Invoice_no'): </strong>{{ $transaction->invoice_no }}
                    <br>
                </div>
            </div>
            <div class="col-md-4">
                <div class="well">
                    <strong>@lang('Total Amount'): </strong><span class="display_currency" data-currency_symbol="true">{{ $transaction->final_total }}</span><br>
                    
                </div>
            </div>
        </div>
        <div class="row payment_row">
            <div class="col-md-4">
            <div class="form-group">
                {!! Form::label("amount" ,'Amount:*') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-money"></i>
                </span>
                {!! Form::text("amount", number_format($payment_line->amount, 2), ['class' => 'form-control input_number', 'required', 'placeholder' => 'Amount']); !!}
                </div>
            </div>
            </div>
            <div class="col-md-4">
            <div class="form-group">
                {!! Form::label("paid_on" ,'Paid on:*') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </span>
                {!! Form::text('paid_on', date('Y-m-d'), ['class' => 'form-control', 'readonly', 'required']); !!}
                </div>
            </div>
            </div>
            <div class="col-md-4">
            <div class="form-group">
                {!! Form::label("method" ,'Pay Via:*') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-money"></i>
                </span>
                {!! Form::select("method", $payment_types, $payment_line->method, ['class' => 'form-control select2 payment_types_dropdown', 'required', 'style' => 'width:100%;']); !!}
                </div>
            </div>
            </div>
            <div class="clearfix"></div>
            @include('transaction_payment.payment_type_details')
            <div class="col-md-12">
          <div class="form-group">
            {!! Form::label("note",'Payment Note:') !!}
            {!! Form::textarea("note", $payment_line->note, ['class' => 'form-control', 'rows' => 3]); !!}
          </div>
        </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'Save' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'Close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->