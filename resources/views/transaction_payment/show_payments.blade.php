<div class="modal-dialog" role="document">
  <div class="modal-content">

    <div class="modal-header">
      <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title no-print">@lang( 'View Payments' ) 
      (
        @lang('Invoice no'): {{ $transaction->invoice_no }}
      )
      </h4>
    </div>

    <div class="modal-body" style="font-size:14px">
        <div class="row invoice-info">
          <div class="col-sm-4 invoice-col">
            @lang('Creditor'):
            <address>
              {{ $transaction->account->account_name }}
                <br>{{$transaction->account->address}}
              
                <br>@lang('Contact'): {{$transaction->account->contact}} / {{$transaction->account->phone}}
            </address>
          </div>

          <div class="col-sm-4 invoice-col">
            <b>@lang('Invoice no'):</b> #{{ $transaction->invoice_no }}<br/>
            <b>@lang('Date'):</b> {{ date('Y-m-d', strtotime($transaction->transaction_date)) }}<br/>
            <b>@lang('purchase.payment_status'):</b> {{ ucfirst( $transaction->payment_status ) }}<br>
          </div>
        </div>
      
      @if($transaction->payment_status != 'paid')
        <div class="row">
          <div class="col-md-12">
            <a href="{{ action('TransactionPaymentController@addPayment', [$transaction->id]) }}" class="btn btn-primary btn-xs pull-right add_payment_modal no-print"><i class="fa fa-plus" aria-hidden="true"></i> @lang("purchase.add_payment")</a>
          </div>
        </div>
      @endif
      <div class="row">
        <div class="col-md-12">
          <table class="table table-striped">
            <tr  style="">
              <th style="">@lang('Date')</th>
              <th style="">@lang('Invoice No')</th>
              <th style="">@lang('Amount')</th>
              <th style="">@lang('Payment Method')</th>
              <th style="">@lang('Payment_note')</th>
              <th style="" class="no-print">@lang('Actions')</th>
            </tr>
            @forelse ($payments as $payment)
                <tr>
                  <td>{{ $payment->paid_on }}</td>
                  <td>{{ $payment->payment_ref_no }}</td>
                  <td><span class="display_currency" data-currency_symbol="true">{{ $payment->amount }}</span></td>
                  <td>{{ $payment->method }}</td>
                  <td>{{ $payment->note }}</td>
                  <td class="no-print">
                    <button type="button" class="btn btn-info btn-xs edit_payment" 
                    data-href=""><i class="glyphicon glyphicon-edit"></i></button> 
                  &nbsp; <button type="button" class="btn btn-danger btn-xs delete_payment" 
                  data-href=""
                  ><i class="fa fa-trash" aria-hidden="true"></i></button></td>
                </tr>
            @empty
                <tr class="text-center">
                  <td colspan="6">@lang('No records found')</td>
                </tr>
            @endforelse
          </table>
        </div>

      </div>
    </div>

    <div class="modal-footer">
      <button type="button" class="btn btn-default no-print" data-dismiss="modal">@lang( 'Close' )</button>
    </div>

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->