@inject('request', 'Illuminate\Http\Request')
<style>
</style>
<!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      <!-- <div class="user-panel">
        <div class="pull-left image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>Alexander Pierce</p> -->
          <!-- Status -->
          <!-- <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div> -->

      <!-- search form (Optional) -->
      <!-- <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
              <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form> -->
      <!-- /.search form -->

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" style="font-size: 18px !important;">
        
        <!-- <li class="header">HEADER</li> -->
        <li class="{{ $request->segment(1) == 'home' ? 'active' : '' }}">
          <a href="{{route('home')}}">
            <i class="fa fa-dashboard"></i> <span>
            dashboard</span>
          </a>
        </li>
        @if(auth()->user()->can('product.view') || auth()->user()->can('product.create') || auth()->user()->can('unit.view') || auth()->user()->can('unit.create') ||
        auth()->user()->can('product.opening_stock') || auth()->user()->can('lable-print.access') || auth()->user()->can('size.view') || auth()->user()->can('size.create') ||
        auth()->user()->can('group.view') || auth()->user()->can('group.create') || auth()->user()->can('sub-group.view') || auth()->user()->can('sub-group.create') ||
        auth()->user()->can('import.create') || auth()->user()->can('contact-ledger.view') || auth()->user()->can('contact-ledger.create') || auth()->user()->can('tax.view') || auth()->user()->can('tax.create') ||
        auth()->user()->can('store.view') || auth()->user()->can('store.create') || auth()->user()->can('bank.view') || auth()->user()->can('bank.create') || auth()->user()->can('branch.view') || auth()->user()->can('branch.create') ||
        auth()->user()->can('rep.view') || auth()->user()->can('rep.create'))
        <li class="treeview {{ in_array(request()->segment(1), ['products', 'labels', 'groups', 'sub-groups', 'sizes', 'opening-stock', 'units', 'contact-ledger', 'taxes', 'stores', 'bank-directory', 'branch-directory','representatives']) ? 'active active-sub' : '' }}">
            <a href="#">
                <i class="fa fa-exchange"></i>
                <span class="title">Ledgers</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>

            <ul class="treeview-menu">

                @if(auth()->user()->can('product.view') || auth()->user()->can('product.create') || auth()->user()->can('unit.view') || auth()->user()->can('unit.create') ||
                auth()->user()->can('product.opening_stock') || auth()->user()->can('lable-print.access') || auth()->user()->can('size.view') || auth()->user()->can('size.create') ||
                auth()->user()->can('group.view') || auth()->user()->can('group.create') || auth()->user()->can('sub-group.view') || auth()->user()->can('sub-group.create') ||
                auth()->user()->can('import.create'))
                <li class="treeview {{ in_array(request()->segment(1), ['products', 'labels', 'groups', 'sub-groups', 'sizes', 'opening-stock', 'units']) ? 'active active-sub' : '' }}">
                    <a href="#">
                        <i class="fa fa-shopping-cart"></i>
                        <span>Stock</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>

                    <ul class="treeview-menu">
                        @if(auth()->user()->can('product.view') || auth()->user()->can('product.create'))
                          <li class="{{ $request->segment(1) == 'products' ? 'active' : '' }}">
                            <a href="{{action('ProductController@index')}}">
                                <i class="fa fa-list"></i>
                                    Products
                            </a>
                          </li>
                        @endif
                        @if(auth()->user()->can('group.view') || auth()->user()->can('group.create'))
                          <li class="{{ $request->segment(1) == 'group' ? 'active' : '' }}">
                            <a href="{{action('GroupController@index')}}">
                                <i class="fa fa-users"></i>Group
                            </a>
                          </li>
                        @endif
                        @if(auth()->user()->can('sub-group.view') || auth()->user()->can('sub-group.create'))
                          <li class="{{ $request->segment(1) == 'sub-group' ? 'active' : '' }}">
                            <a href="{{action('SubGroupController@index')}}">
                                <i class="fa fa-users"></i>Sub-Group
                            </a>
                          </li>
                        @endif
                        @if(auth()->user()->can('size.view') || auth()->user()->can('size.create'))
                          <li class="{{ $request->segment(1) == 'size' ? 'active' : '' }}">
                            <a href="{{action('SizeController@index')}}">
                                <i class="fa fa-hand-lizard-o"></i>Size
                            </a>
                          </li>
                        @endif
                        @if (auth()->user()->can('product.opening_stock'))
                          <li class="{{ $request->segment(1) == 'opening-stock' ? 'active' : '' }}">
                            <a href="{{action('OpenStockController@index')}}">
                                <i class="fa fa-briefcase"></i>Opening Stock
                            </a>
                          </li>
                        @endif
                        @if(auth()->user()->can('unit.view') || auth()->user()->can('unit.create'))
                          <li class="{{ $request->segment(1) == 'units' ? 'active' : '' }}">
                            <a href="{{action('UnitController@index')}}">
                                <i class="fa fa-briefcase"></i>
                                  Units
                            </a>
                          </li>
                        @endif
                    </ul>
                </li>
                @endif
                <!-- Account -->
                @if(auth()->user()->can('contact-ledger.view') || auth()->user()->can('contact-ledger.create') || auth()->user()->can('tax.view') || auth()->user()->can('tax.create') ||
                  auth()->user()->can('store.view') || auth()->user()->can('store.create') || auth()->user()->can('bank.view') || auth()->user()->can('bank.create') || auth()->user()->can('branch.view') || auth()->user()->can('branch.create') ||
                  auth()->user()->can('rep.view') || auth()->user()->can('rep.create'))
                  <li class="treeview {{ in_array(request()->segment(1), ['contact-ledger', 'taxes', 'stores', 'bank-directory', 'branch-directory','representatives']) ? 'active active-sub' : '' }}">
                      <a href="#">
                          <i class="fa fa-user"></i>
                          <span>Account</span>
                          <span class="pull-right-container">
                              <i class="fa fa-angle-left pull-right"></i>
                          </span>
                      </a>

                      <ul class="treeview-menu">
                          @if(auth()->user()->can('contact-ledger.view') || auth()->user()->can('contact-ledger.create'))
                            <li class="{{ $request->segment(1) == 'contact-ledger' ? 'active' : '' }}">
                              <a href="{{action('DebitorLedgerController@index')}}">
                                  <i class="fa fa-user"></i>
                                      Debtors/Credit Ledgers
                              </a>
                            </li>
                          @endif
                          @if(auth()->user()->can('tax.view') || auth()->user()->can('tax.create'))
                            <li class="{{ $request->segment(1) == 'taxes' ? 'active' : '' }}">
                              <a href="{{action('TaxController@index')}}">
                                  <i class="fa fa-percent"></i>
                                    Taxes
                              </a>
                            </li>
                          @endif
                          @if(auth()->user()->can('store.view') || auth()->user()->can('store.create'))
                            <li class="{{ $request->segment(1) == 'stores' ? 'active' : '' }}">
                              <a href="{{action('StoreController@index')}}">
                                  <i class="fa fa-industry"></i>
                                    Stores
                              </a>
                            </li>
                          @endif
                          @if(auth()->user()->can('bank.view') || auth()->user()->can('bank.create'))
                            <li class="{{ $request->segment(1) == 'bank-directory' ? 'active' : '' }}">
                              <a href="{{action('BankController@index')}}">
                                  <i class="fa fa-list"></i>
                                    Banks
                              </a>
                            </li>
                          @endif
                          @if(auth()->user()->can('branch.view') || auth()->user()->can('branch.create'))
                            <li class="{{ $request->segment(1) == 'branch-directory' ? 'active' : '' }}">
                              <a href="{{action('BranchController@index')}}">
                                  <i class="fa fa-briefcase"></i>
                                    Branches
                              </a>
                            </li>
                          @endif
                          @if(auth()->user()->can('rep.view') || auth()->user()->can('rep.create'))
                            <li class="{{ $request->segment(1) == 'representatives' ? 'active' : '' }}">
                              <a href="{{action('RepController@index')}}">
                                  <i class="fa fa-briefcase"></i>Employee
                              </a>
                            </li>
                          @endif
                      </ul>
                  </li>
                @endif
            </ul>
        </li>
        @endif
        @if(auth()->user()->can('grn.view') || auth()->user()->can('grn.create') || auth()->user()->can('import-purchase.view') || auth()->user()->can('import-purchase.create') ||
              auth()->user()->can('aod.view') || auth()->user()->can('aod.create') || auth()->user()->can('sale-return.view') || auth()->user()->can('sale-return.create') || auth()->user()->can('purchase-return.view') || auth()->user()->can('purchase-return.create') || auth()->user()->can('sale.view') || auth()->user()->can('sale.create') || auth()->user()->can('retail.view') || auth()->user()->can('retail.create') || auth()->user()->can('quotation.view') || auth()->user()->can('quotation.create') ||
              auth()->user()->can('delivery-note.view') || auth()->user()->can('delivery-note.create') || auth()->user()->can('bill-adjustment.view') || auth()->user()->can('bill-adjustment.create') || auth()->user()->can('bank-transaction.view') || auth()->user()->can('bank-transaction.create') || auth()->user()->can('cash-code.view') || auth()->user()->can('cash-code.create') || auth()->user()->can('cash-balance.view') || auth()->user()->can('cash-balance.create') ||
              auth()->user()->can('general-journal.view') || auth()->user()->can('general-journal.create') || auth()->user()->can('adjustment.view') || auth()->user()->can('adjustment.create') || auth()->user()->can('transfer.view') || auth()->user()->can('transfer.create') || auth()->user()->can('purchase-request.view') || auth()->user()->can('purchase-request.create')
             )
        <li class="treeview {{ in_array(request()->segment(1), ['purchase-request', 'direct-grn', 'import', 'purchase-returns', 'retails', 'quatations', 'aods', 'invoices', 'delivery-notes', 'bill-adjustments', 'sale-returns','payments','general-payments',
          'bank-deposits','bank-reconciliation','general-receipts','general-journals','stock-adjustments', 'stock-transfer','transfer-approval','cash-codes','cash-balance','petty-cash-types','petty-cashes','salary-advances','mailbox']) ? 'active active-sub' : '' }}">
            <a href="#">
                <i class="fa fa-shopping-cart"></i>
                <span class="title">Transactions</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>

            <ul class="treeview-menu">

                @if(auth()->user()->can('grn.view') || auth()->user()->can('grn.create') || auth()->user()->can('import-purchase.view') || auth()->user()->can('import-purchase.create') ||
                        auth()->user()->can('purchase-return.view') || auth()->user()->can('purchase-return.create') || auth()->user()->can('purchase-request.view') || auth()->user()->can('purchase-request.create'))
                <li class="treeview {{ in_array(request()->segment(1), ['purchase-request', 'direct-grn', 'import', 'purchase-returns']) ? 'active active-sub' : '' }}">
                    <a href="#">
                        <i class="fa fa-shopping-cart"></i>
                        <span>Purchase</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>

                    <ul class="treeview-menu">
                        @if(auth()->user()->can('purchase-request.view') || auth()->user()->can('purchase-request.create'))
                        <li class="{{ $request->segment(1) == 'purchase-request' ? 'active' : '' }}">
                          <a href="{{action('PurchaseRequestController@index')}}">
                              <i class="fa fa-list"></i>
                                Purchase Requests
                          </a>
                        </li>
                        @endif
                        @if(auth()->user()->can('grn.view') || auth()->user()->can('grn.create'))
                          <li class="{{ $request->segment(1) == 'direct-grn' ? 'active' : '' }}">
                            <a data-toggle="tooltip" data-placement="bottom" class="btn-modal" data-container=".purchaseModal" data-href="{{action('DirGRNController@filter')}}" href="#">
                                <i class="fa fa-list"></i>
                                  GRN
                            </a>
                          </li>
                        @endif
                        @if(auth()->user()->can('import-purchase.view') || auth()->user()->can('import-purchase.create'))
                          <li class="{{ $request->segment(2) == 'import' ? 'active' : '' }}">
                            <a href="{{action('ImportPurchaseController@index')}}">
                                <i class="fa fa-list"></i>Import Purchase
                            </a>
                          </li>
                        @endif
                        @if(auth()->user()->can('purchase-return.view') || auth()->user()->can('purchase-return.create'))
                          <li class="{{ $request->segment(2) == 'import' ? 'active' : '' }}">
                            <a href="{{action('PurchaseReturnController@index')}}">
                                <i class="fa fa-list"></i>RTN
                            </a>
                          </li>
                        @endif
                    </ul>
                </li>
                @endif
                @if(auth()->user()->can('sale.view') || auth()->user()->can('sale.create') || auth()->user()->can('quotation.view') || auth()->user()->can('quotation.create') ||
                        auth()->user()->can('aod.view') || auth()->user()->can('aod.create') || auth()->user()->can('delivery-note.view') || auth()->user()->can('delivery-note.create') || auth()->user()->can('bill-adjustment.view') || auth()->user()->can('bill-adjustment.create') ||
                        auth()->user()->can('sale-return.view') || auth()->user()->can('sale-return.create') )
                <li class="treeview {{ in_array(request()->segment(1), ['retails', 'quatations', 'aods', 'invoices', 'delivery-notes', 'bill-adjustments', 'sale-returns']) ? 'active active-sub' : '' }}">
                    <a href="#">
                        <i class="fa fa-money"></i>
                        <span>Invoice</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>

                    <ul class="treeview-menu">
                          @if(auth()->user()->can('quotation.view') || auth()->user()->can('quotation.create'))
                          <li class="{{ $request->segment(1) == 'quatations' ? 'active' : '' }}">
                            <a href="{{action('QuatationController@index')}}">
                                <i class="fa fa-list"></i>
                                  Quotation
                            </a>
                          </li>
                          @endif
                          @if(auth()->user()->can('sale.view') || auth()->user()->can('sale.create'))
                            <li class="{{ $request->segment(1) == 'invoices' ? 'active' : '' }}">
                              <a class="btn-modal" data-container=".saleTypeModal" data-href="{{action('SellController@filter')}}" href="#">
                                  <i class="fa fa-list"></i>
                                    Sales
                              </a>
                            </li>
                          @endif
                          @if(auth()->user()->can('sale.view') || auth()->user()->can('sale.create'))
                          <li class="{{ $request->segment(1) == 'invoices' ? 'active' : '' }}">
                            <a href="{{action('SellController@index')}}">
                                <i class="fa fa-list"></i>
                                  Sales List
                            </a>
                          </li>
                          @endif
                          @if(auth()->user()->can('delivery-note.view') || auth()->user()->can('delivery-note.create'))
                          <li class="{{ $request->segment(1) == 'delivery-notes' ? 'active' : '' }}">
                            <a href="{{action('DeliveryNoteController@index')}}">
                                <i class="fa fa-list"></i>
                                 Delivery Note
                            </a>
                          </li>
                          @endif
                          @if(auth()->user()->can('sale-return.view') || auth()->user()->can('sale-return.create'))
                          <li class="{{ $request->segment(1) == 'sale-returns' ? 'active' : '' }}">
                            <a href="{{action('SaleReturnController@index')}}">
                                <i class="fa fa-list"></i>
                                Credit Note
                            </a>
                          </li>
                          @endif
                    </ul>
                </li>
                @endif
                @if(auth()->user()->can('bank-transaction.view') || auth()->user()->can('bank-transaction.create'))
                <li class="treeview {{ in_array(request()->segment(1), ['payments', 'general-payments']) ? 'active active-sub' : '' }}"> 
                  <a href="#"> 
                    <i class="fa fa-cc-amex"></i> 
                    <span>Payments</span> 
                    <span class="pull-right-container"> 
                      <i class="fa fa-angle-left pull-right"></i> 
                    </span> 
                  </a> 
                  <ul class="treeview-menu"> 
                    <li class="{{ request()->segment(1) == 'payments' ? 'active' : '' }}"> 
                      <a href="{{ action('PurchasePaymentController@index') }}"> 
                        <i class="fa fa-send"></i> 
                        Purchase Related
                      </a> 
                    </li> 
                    <li class="{{ request()->segment(1) == 'general-payments' ? 'active' : '' }}"> 
                      <a href="{{ action('GeneralPaymentController@index') }}"> 
                        <i class="fa fa-send"></i> General Payment 
                      </a> 
                    </li> 
                  </ul> 
                </li>
                @endif
                @if(auth()->user()->can('bank-transaction.view') || auth()->user()->can('bank-transaction.create')) 
                <li class="treeview {{ in_array(request()->segment(1), ['bank-deposits','bank-reconciliation']) ? 'active active-sub' : '' }}"> 
                  <a href="#"> 
                    <i class="fa fa-university"></i> 
                    <span>Bank</span> 
                    <span class="pull-right-container"> 
                      <i class="fa fa-angle-left pull-right"></i> 
                    </span> 
                  </a> 
                  <ul class="treeview-menu"> 
                    @if(auth()->user()->can('bank-transaction.view') || auth()->user()->can('bank-transaction.create'))
                    <li class="{{ request()->segment(1) == 'bank-deposits' ? 'active' : '' }}"> 
                      <a href="{{ action('BankTransactionController@index') }}"> 
                        <i class="fa fa-send"></i> 
                        Cqe/Cash Deposit
                      </a> 
                    </li>
                    @endif
                  </ul> 
                </li>
                @endif
                <li class="treeview {{ in_array(request()->segment(1), ['payments','general-receipts']) ? 'active active-sub' : '' }}"> 
                  <a href="#"> 
                    <i class="fa fa-newspaper-o"></i> 
                    <span>Receipts</span> 
                    <span class="pull-right-container"> 
                      <i class="fa fa-angle-left pull-right"></i> 
                    </span> 
                  </a> 
                  <ul class="treeview-menu"> 
                    <li class="{{ request()->segment(1) == 'payments' ? 'active' : '' }}"> 
                      <a href="{{ action('PaymentController@index') }}"> 
                        <i class="fa fa-send"></i> 
                        Invoice
                      </a> 
                    </li>
                    <li class="{{ request()->segment(1) == 'general-receipts' ? 'active' : '' }}"> 
                      <a href="{{action('GeneralReceiptController@index')}}">
                        <i class="fa fa-list"></i> General
                      </a> 
                    </li>
                  </ul> 
                </li>
                @if(auth()->user()->can('general-journal.view') || auth()->user()->can('general-journal.create') || auth()->user()->can('adjustment.view') || auth()->user()->can('adjustment.create') ||
                        auth()->user()->can('transfer.view') || auth()->user()->can('transfer.create') )
                <li class="treeview {{ in_array(request()->segment(1), ['transfer-approval', 'stock-transfer', 'stock-adjustments', 'general-journals']) ? 'active active-sub' : '' }}"> 
                  <a href="#"> 
                    <i class="fa fa-send"></i> 
                    <span>Journal</span> 
                    <span class="pull-right-container"> 
                      <i class="fa fa-angle-left pull-right"></i> 
                    </span> 
                  </a> 
                  <ul class="treeview-menu">
                    @if(auth()->user()->can('general-journal.view') || auth()->user()->can('general-journal.create'))
                    <li class="{{ request()->segment(1) == 'general-journals' ? 'active' : '' }}"> 
                      <a href="{{ action('GeneralJournalController@index') }}"> 
                        <i class="fa fa-list"></i> 
                        General Journal
                      </a> 
                    </li>
                    @endif
                    @if(auth()->user()->can('adjustment.view') || auth()->user()->can('adjustment.create'))
                    <li class="{{ request()->segment(1) == 'stock-adjustments' ? 'active' : '' }}"> 
                      <a href="{{ action('StockAdjustmentController@index') }}"> 
                        <i class="fa fa-list"></i> 
                        Stock Adjustment
                      </a> 
                    </li>
                    @endif
                    @if(auth()->user()->can('transfer.view') || auth()->user()->can('transfer.create'))
                    <li class="{{ request()->segment(1) == 'stock-transfer' ? 'active' : '' }}"> 
                      <a href="{{ action('StockTransferController@index') }}"> 
                        <i class="fa fa-list"></i> 
                        Internal Transfer
                      </a> 
                    </li>
                    @endif
                    <li class="{{ request()->segment(1) == 'transfer-approval' ? 'active' : '' }}"> 
                      <a href="{{ action('TransferApprovalController@index') }}"> 
                        <i class="fa fa-list"></i> 
                        Transfer Approval
                      </a> 
                    </li>
                    
                  </ul> 
                </li>
                @endif
                @if(auth()->user()->can('cash-code.view') || auth()->user()->can('cash-code.create') || auth()->user()->can('cash-balance.view') || auth()->user()->can('cash-balance.create')                   
                        )
                <li class="treeview {{ request()->segment(1) == 'approval-list' || in_array(request()->segment(1), ['cash-codes', 'cash-balance', 'petty-cash-types', 'petty-cashes', 'salary-advances', 'mailbox']) ? 'active active-sub' : '' }}"> 
                  <a href="#"> 
                    <i class="fa fa-money"></i> 
                    <span>Others</span> 
                    <span class="pull-right-container"> 
                      <i class="fa fa-angle-left pull-right"></i> 
                    </span> 
                  </a> 
                  <ul class="treeview-menu">
                    @if(auth()->user()->can('cash-code.view') || auth()->user()->can('cash-code.create'))
                    <li class="{{ request()->segment(1) == 'cash-codes' ? 'active' : '' }}"> 
                      <a href="{{ action('CashCodeController@index') }}"> 
                        <i class="fa fa-list"></i> 
                        Cash Code
                      </a> 
                    </li>
                    @endif
                    @if(auth()->user()->can('cash-balance.view') || auth()->user()->can('cash-balance.create'))
                    <li class="{{ request()->segment(1) == 'cash-balance' ? 'active' : '' }}"> 
                      <a href="{{ action('CashBalanceController@index') }}"> 
                        <i class="fa fa-list"></i> 
                        Cash Balance
                      </a> 
                    </li>
                    @endif
                  </ul> 
                </li>
                @endif
            </ul>
        </li>
        @endif
        <li class="treeview {{ in_array(request()->segment(2), ['customer-outstanding-report', 'inventory-pricing', 'inventory-movement']) ? 'active active-sub' : '' }}">
            <a href="#">
                <i class="fa fa-area-chart"></i>
                <span class="title">Reports</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>

            <ul class="treeview-menu">

                <li class="treeview {{ in_array(request()->segment(2), ['customer-outstanding-report']) ? 'active active-sub' : '' }}"> 
                  <a href="#"> 
                    <i class="fa fa-exchange"></i> 
                    <span>Debtors</span> 
                    <span class="pull-right-container"> 
                      <i class="fa fa-angle-left pull-right"></i> 
                    </span> 
                  </a>
                  @if (auth()->user()->can('customer-outstant-report.view'))
                  <ul class="treeview-menu">
                    @if (auth()->user()->can('customer-outstant-report.view')) 
                    <li class="{{ request()->segment(2) == 'customer-outstanding-report' ? 'active' : '' }}"> 
                      <a href="{{ action('PaymentController@index') }}"> 
                        <i class="fa fa-send"></i> 
                        Invoice
                      </a> 
                    </li>
                    @endif
                  </ul>
                  @endif 
                </li>
                <li class="treeview {{ in_array(request()->segment(2), ['inventory-pricing','inventory-movement']) ? 'active active-sub' : '' }}"> 
                  <a href="#"> 
                    <i class="fa fa-briefcase"></i> 
                    <span>Inventory</span> 
                    <span class="pull-right-container"> 
                      <i class="fa fa-angle-left pull-right"></i> 
                    </span> 
                  </a>
                  <ul class="treeview-menu">
                    <li class="{{ request()->segment(2) == 'inventory-movement' ? 'active' : '' }}"> 
                      <a class="btn-modal" data-container=".movementModal" data-href="{{action('InventoryReportController@filter')}}" href="#"> 
                        <i class="fa fa-list"></i> 
                        Stock Movement
                      </a> 
                    </li>
                    <li class="{{ request()->segment(2) == 'inventory-pricing' ? 'active' : '' }}"> 
                      <a href="{{ action('InventoryReportController@pricing') }}"> 
                        <i class="fa fa-list"></i> 
                        Pricing Details
                      </a> 
                    </li>
                  </ul>
                </li>
            </ul>
        </li>

      </ul>

      <!-- /.sidebar-menu -->
    </section>
    
    <!-- /.sidebar -->
     <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      {!! Form::open(['url' => action('TransactionReportController@sscl'), 'method' => 'get', 'id' => 'sscl_report_form' ]) !!}
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">SSCL REPORT</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <input type="date" class="form-control" id="startDate" name="startDate" placeholder="Start Date">
            </div>
            <div class="col-md-6">
              <input type="date" class="form-control" id="endDate" name="endDate" placeholder="End Date">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">SEARCH</button>
        </div>
        {!! Form::close() !!}
      </div>
    </div>
  </div>
  <div class="modal fade" id="outstandReportModal" tabindex="-1" aria-labelledby="outstandReportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      @php 
       $contact_ledgers = App\Models\ContactLedger::
       join('transactions', 'contact_ledgers.id', '=', 'transactions.account_id')
       ->where('transactions.type', 'sell')
       ->where('transactions.is_direct_sale', 0)
        ->whereIn('payment_status', ['due', 'partial'])->groupBy('contact_ledgers.id')
        ->select(
          'contact_ledgers.id', 'contact_ledgers.account_no', 'contact_ledgers.account_name')->get();
      @endphp
      {!! Form::open(['url' => action('OutStandingReportController@index'), 'method' => 'get', 'id' => 'sscl_report_form' ]) !!}
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="outstandReportModalLabel">Customer Outstanding Report (Invoice Wise)</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <select class="form-control" name="account">
                <option value="" style="font-size:18px;">Select</option>
                @foreach($contact_ledgers as $ledger)
                    <option value="{{$ledger->id}}" style="font-size:18px;">{{$ledger->account_no}}- {{$ledger->account_name}}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">SEARCH</button>
        </div>
        {!! Form::close() !!}
      </div>
    </div>
  </div>
  @include('layouts.partials.model')
  </aside>