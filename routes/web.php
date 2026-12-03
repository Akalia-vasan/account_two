<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::post('/mail/approve/{id}', 'MailBoxController@approve')->name('mailbox.approve');
Route::post('/mail/reject/{id}', 'MailBoxController@reject')->name('mailbox.reject');
Route::get('/', function () {
    return view('auth.login');
});

Route::get('login', 'Auth\LoginController@index');

Route::post('login', 'Auth\LoginController@login')->name('login');

Route::group(['middleware' => 'auth'], function () { 
    Route::get('/logout', 'Auth\LoginController@logout')->name('logout');
    Route::get('/home', 'HomeController@index')->name('home');

    Route::group(['prefix' => 'general-ledger'], function () {
        Route::get('/', 'GeneralLedgerController@index');
        Route::get('/create', 'GeneralLedgerController@create');
        Route::post('/create', 'GeneralLedgerController@store');
        Route::get('/edit/{id}', 'GeneralLedgerController@edit');
        Route::post('/edit/{id}', 'GeneralLedgerController@update');
        Route::delete('/delete/{id}', 'GeneralLedgerController@destroy');
    });

    Route::group(['prefix' => 'credit-ledger'], function () {
        Route::get('/', 'CreditLedgerController@index');
        Route::get('/create', 'CreditLedgerController@create');
        Route::post('/create', 'CreditLedgerController@store');
    });

    Route::group(['prefix' => 'contact-ledger'], function () {
        Route::get('/', 'DebitorLedgerController@index');
        Route::get('/create', 'DebitorLedgerController@create');
        Route::post('/create', 'DebitorLedgerController@store');
        Route::get('/edit/{id}', 'DebitorLedgerController@edit');
        Route::post('/edit/{id}', 'DebitorLedgerController@update');
        Route::delete('/delete/{id}', 'DebitorLedgerController@destroy');
    });

    Route::group(['prefix' => 'representatives'], function () {
        Route::get('/', 'RepController@index');
        Route::get('/create', 'RepController@create');
        Route::post('/create', 'RepController@store');
        Route::get('/edit/{id}', 'RepController@edit');
        Route::post('/edit/{id}', 'RepController@update');
    });

    Route::group(['prefix' => 'groups'], function () {
        Route::get('/', 'GroupController@index');
        Route::get('/create', 'GroupController@create');
        Route::post('/create', 'GroupController@store');
        Route::get('/edit/{id}', 'GroupController@edit');
        Route::post('/edit/{id}', 'GroupController@update');
    });

    Route::group(['prefix' => 'sub-groups'], function () {
        Route::get('/', 'SubGroupController@index');
        Route::get('/create', 'SubGroupController@create');
        Route::post('/create', 'SubGroupController@store');
        Route::get('/edit/{id}', 'SubGroupController@edit');
        Route::post('/edit/{id}', 'SubGroupController@update');
    });

    Route::group(['prefix' => 'bank-directory'], function () {
        Route::get('/', 'BankController@index');
        Route::get('/create', 'BankController@create');
        Route::post('/create', 'BankController@store');
        Route::get('/edit/{id}', 'BankController@edit');
        Route::post('/edit/{id}', 'BankController@update');
    });

    Route::group(['prefix' => 'branch-directory'], function () {
        Route::get('/', 'BranchController@index');
        Route::get('/create', 'BranchController@create');
        Route::post('/create', 'BranchController@store');
        Route::get('/edit/{id}', 'BranchController@edit');
        Route::post('/edit/{id}', 'BranchController@update');
    });

    Route::group(['prefix' => 'units'], function () {
        Route::get('/', 'UnitController@index');
        Route::get('/create', 'UnitController@create');
        Route::post('/create', 'UnitController@store');
        Route::get('/edit/{id}', 'UnitController@edit');
        Route::post('/edit/{id}', 'UnitController@update');
    });

    Route::group(['prefix' => 'gages'], function () {
        Route::get('/', 'GageController@index');
        Route::get('/create', 'GageController@create');
        Route::post('/create', 'GageController@store');
        Route::get('/edit/{id}', 'GageController@edit');
        Route::post('/edit/{id}', 'GageController@update');
    });

    Route::group(['prefix' => 'sizes'], function () {
        Route::get('/', 'SizeController@index');
        Route::get('/create', 'SizeController@create');
        Route::post('/create', 'SizeController@store');
        Route::get('/edit/{id}', 'SizeController@edit');
        Route::post('/edit/{id}', 'SizeController@update');
    });

    Route::group(['prefix' => 'debit-types'], function () {
        Route::get('/', 'DebitTypeController@index');
        Route::get('/create', 'DebitTypeController@create');
        Route::post('/create', 'DebitTypeController@store');
        Route::get('/edit/{id}', 'DebitTypeController@edit');
        Route::post('/edit/{id}', 'DebitTypeController@update');
    });

    Route::group(['prefix' => 'credit-types'], function () {
        Route::get('/', 'CreditTypeController@index');
        Route::get('/create', 'CreditTypeController@create');
        Route::post('/create', 'CreditTypeController@store');
        Route::get('/edit/{id}', 'CreditTypeController@edit');
        Route::post('/edit/{id}', 'CreditTypeController@update');
    });

    Route::group(['prefix' => 'credit-cards'], function () {
        Route::get('/', 'CreditCardController@index');
        Route::get('/create', 'CreditCardController@create');
        Route::post('/create', 'CreditCardController@store');
        Route::get('/edit/{id}', 'CreditCardController@edit');
        Route::post('/edit/{id}', 'CreditCardController@update');
    });

    Route::group(['prefix' => 'stores'], function () {
        Route::get('/', 'StoreController@index');
        Route::get('/create', 'StoreController@create');
        Route::post('/create', 'StoreController@store');
        Route::get('/edit/{id}', 'StoreController@edit');
        Route::post('/edit/{id}', 'StoreController@update');
    });

    Route::resource('products', 'ProductController');


    Route::group(['prefix' => 'purchases'], function () {
        Route::resource('local', 'PurchaseController');
        Route::post('/get-account', 'PurchaseController@getAccount');
        Route::post('/get-vat', 'PurchaseController@getVat');
        Route::resource('import', 'ImportPurchaseController');
        Route::get('/local/documents/{id}', 'PurchaseController@document');
        Route::post('/local/documents', 'PurchaseController@saveDocument');
        Route::get('/grn', 'GRNController@index');
        Route::get('/grn/{id}', 'GRNController@grn');
        Route::get('/grn-create', 'GRNController@create');
        Route::get('/po/list', 'GRNController@getPO');
        Route::get('/print/{id}', 'PurchaseController@printInvoice');
    });
    Route::get('/get-po-row-data/{id}', 'GRNController@getPoDetails');
    Route::get('/import-product-list', 'ImportPurchaseController@getProducts');
    Route::post('/import-purchase-entry-row', 'ImportPurchaseController@getPurchaseEntryRow');
    Route::resource('invoices', 'SellController');
    Route::get('/invoices-filter', 'SellController@filter');
    Route::get('invoices/create/cash-sales', 'SellController@createNoneVat');
    Route::get('/invoices/products/list', 'SellController@getProducts');
    Route::post('/getPromotionRow', 'SellController@getPromotionRow');
    Route::get('/get_product_row/{product_id}', 'SellController@getProductRow');
    Route::get('/get_products', 'PurchaseController@getProducts');
    Route::post('/get_purchase_entry_row', 'PurchaseController@getPurchaseEntryRow');
    Route::get('invoices/print/{id}', 'SellController@printInvoice');
    Route::get('invoices/quotation/{id}', 'SellController@quotationInvoice');
    Route::resource('quatations', 'QuatationController');
    Route::post('/get_quotation_row', 'QuatationController@getPurchaseEntryRow');
    Route::group(['prefix' => 'reports'], function () {
        Route::get('/general-ledger', 'DirectoryReportController@generalLedger');
        Route::get('/debtors-ledger', 'DirectoryReportController@debetorLedger');
        Route::get('/creditors-ledger', 'DirectoryReportController@creditorLedger');
        Route::get('/inventory-ledger', 'DirectoryReportController@inventoryLedger');
        Route::get('/bank-directory', 'DirectoryReportController@bankLedger');
        Route::get('/branch-directory', 'DirectoryReportController@branchLedger');
        Route::get('/purchases', 'ReportController@purchaseReport');
        Route::get('/stock-report', 'StockReportController@report');
        Route::get('/inventory-movement', 'InventoryReportController@index')->name('reports.inventory.movement');
        Route::get('/inventory-filter', 'InventoryReportController@filter')->name('reports.inventory.filter');
        Route::get('/print-movement-report', 'InventoryReportController@printMovementReport')->name('reports.inventory.movement.print');
        Route::get('/inventory-pricing', 'InventoryReportController@pricing')->name('reports.inventory.pricing');
        Route::get('/deposite-report', 'DailyJournalController@depositeReport')->name('reports.deposite.report');

        Route::get('/sscl-filter', 'TransactionReportController@index')->name('reports.sscl.filter');
        Route::get('/sscl-report', 'TransactionReportController@sscl')->name('reports.sscl.report');
        Route::get('/print-sscl', 'TransactionReportController@printSSCL')->name('reports.sscl.print');

        Route::get('/daily-report', 'ManufactureReportController@index')->name('reports.manufacture');
        Route::get('/report-print', 'ManufactureReportController@printReport')->name('reports.manufacture.print');
        Route::get('/manufacture-report', 'ManufactureReportController@filter')->name('reports.manufacture.filter');
        Route::get('/monthly-print', 'ManufactureReportController@printMonthly')->name('reports.filter.print');


        Route::get('/customer-outstanding-report', 'OutStandingReportController@index')->name('reports.customer.outstand');

        Route::get('/purchase-journal', 'PurchaseJournalController@index')->name('reports.purchase.journal');
        Route::get('/sales-journal', 'PurchaseJournalController@salesJou')->name('reports.sales.journal');
        Route::get('/factory-expences', 'FactoryExpenceController@index')->name('reports.factory.expences');
    });

    Route::resource('delivery-notes', 'DeliveryNoteController');
    Route::get('/delivery-notes/print/{id}', 'DeliveryNoteController@printInvoice');
    Route::get('/invoice/list', 'DeliveryNoteController@getInvoice');
    Route::get('/delivery-note/get-details/{id}', 'DeliveryNoteController@getInvoiceDetails');

    Route::resource('roles', 'RoleController');
    
    Route::group(['prefix' => 'taxes'], function () {
        Route::get('/', 'TaxController@index');
        Route::get('/create', 'TaxController@create');
        Route::post('/create', 'TaxController@store');
        Route::get('/edit/{id}', 'TaxController@edit');
        Route::post('/edit/{id}', 'TaxController@update');
    });
    Route::get('/payments/add_payment/{id}', 'TransactionPaymentController@addPayment');
    Route::post('/payments/create', 'TransactionPaymentController@store');
    Route::get('/payments/show/{id}', 'TransactionPaymentController@show');

    Route::get('/purchase-returns', 'PurchaseReturnController@index');
    Route::get('/purchase-returns/create', 'PurchaseReturnController@create');
    Route::get('/get-purchase-entry', 'PurchaseReturnController@getPurchase');
    Route::post('/purchase-returns/store', 'PurchaseReturnController@store');
    Route::post('/purchase-entry-row', 'PurchaseReturnController@getPurchaseEntryRow');
    Route::get('/purchase-returns/{id}', 'PurchaseReturnController@show');
    

    Route::get('/payments', 'PurchasePaymentController@index');
    Route::get('/get-transactions', 'PurchasePaymentController@getTransactions');
    Route::get('/account/get-detail', 'PurchasePaymentController@getDetail');
    Route::post('/add-payment', 'PurchasePaymentController@store');
    Route::get('/payments/{id}', 'PurchasePaymentController@show');

    Route::get('/opening-stock', 'OpenStockController@index');
    Route::post('/opening-stock', 'OpenStockController@store');
    Route::get('/opening-stock/edit/{id}', 'OpenStockController@show');

    Route::post('/get-vat-type', 'VatController@getType');
    Route::post('/get-tax', 'VatController@getTax');

    Route::get('/stock-transfer', 'StockTransferController@index');
    Route::get('/stock-transfer/create', 'StockTransferController@create');
    Route::get('/stock-transfer/{id}', 'StockTransferController@show');
    Route::get('/stock-transfer/products/list', 'StockTransferController@getProducts');
    Route::post('/stock-transfer/get_product_row', 'StockTransferController@getProductRow');
    Route::post('/stock-transfer/create', 'StockTransferController@store');
    Route::get('stock-transfer/print/{id}', 'StockTransferController@printInvoice');



    Route::get('/purchase-request', 'PurchaseRequestController@index');
    Route::get('/purchase-request/create', 'PurchaseRequestController@create');
    Route::post('/purchase-request/create', 'PurchaseRequestController@store');
    Route::get('/purchase-request/{id}', 'PurchaseRequestController@show');
    Route::get('/purchase-request/approval/{id}', 'PurchaseRequestController@approval');
    Route::post('/get_request_data_row', 'PurchaseRequestController@getPurchaseEntryRow');
    Route::post('/purchase-request/approve/{id}', 'PurchaseRequestController@approve');
    Route::post('/purchase-request/reject/{id}', 'PurchaseRequestController@reject');
    Route::get('/purchase-request/send-mail/{id}', 'PurchaseRequestController@sendApprovalEmail');
    Route::get('/purchase-request/check/{id}', 'PurchaseRequestController@check');
    Route::post('/purchase-request/yes/{id}', 'PurchaseRequestController@yes');
    Route::post('/purchase-request/no/{id}', 'PurchaseRequestController@no');
    Route::get('/purchase-returns/purchase/create/{id}', 'PurchaseRequestController@getPurchase');
    Route::post('/purchase-returns/purchase/create', 'PurchaseRequestController@storePurchase');


    Route::get('/cash-codes', 'CashCodeController@index');
    Route::get('/cash-codes/create', 'CashCodeController@create');
    Route::post('/cash-codes/create', 'CashCodeController@store');
    Route::get('/cash-codes/edit/{id}', 'CashCodeController@edit');
    Route::post('/cash-codes/update/{id}', 'CashCodeController@update');

    Route::get('/cash-balance', 'CashBalanceController@index');
    Route::get('/cash-balance/create', 'CashBalanceController@create');
    Route::post('/cash-balance/create', 'CashBalanceController@store');
    Route::get('/cash-balance/edit/{id}', 'CashBalanceController@edit');
    Route::get('/cash-balance/show/{id}', 'CashBalanceController@show');


    Route::get('/transfer-approval', 'TransferApprovalController@index');
    Route::get('/transfer-approval/create', 'TransferApprovalController@create');
    Route::post('/transfer-approval/create', 'TransferApprovalController@store');
    Route::get('/transfer-approval/{id}', 'TransferApprovalController@show');

    Route::get('/receipts/invoice', 'PaymentController@index');
    Route::post('/receipts/invoice', 'PaymentController@store');
    Route::post('/receipts/get-details', 'PaymentController@getDetails')->name('payments.get.details');
    Route::post('/get_bank_code', 'PaymentController@getBank');
    Route::post('/get_branch_add_code', 'PaymentController@getBranch');
    Route::post('/get_cheque_details', 'PaymentController@getChque');
    
    Route::get('labels/show', 'BarcodePrintController@show');
    Route::get('labels/lable-print', 'BarcodePrintController@view');
    Route::get('labels/get_products', 'BarcodePrintController@getProducts');
    Route::post('label-print/preview', 'BarcodePrintController@preview');
    Route::get('labels/add-product-row', 'BarcodePrintController@addProductRow');

    Route::get('groups/get-sub-groups', 'GroupController@getSubGroup');


    Route::get('sale-returns', 'SaleReturnController@index');
    Route::get('sale-returns/create', 'SaleReturnController@create');
    Route::post('sale-returns/create', 'SaleReturnController@store');
    Route::get('sale-returns/{id}', 'SaleReturnController@show');
    Route::get('sell-returns/get-details/{id}', 'SaleReturnController@getInvoiceDetails');
    Route::get('sell-returns/return-details/{id}', 'SaleReturnController@getReturnDetails');

    Route::get('general-journals', 'GeneralJournalController@index')->name('general-journal.index');
    Route::get('general-journals/create', 'GeneralJournalController@create')->name('general-journal.create');
    Route::post('general-journals/create', 'GeneralJournalController@store')->name('general-journal.store');
    Route::get('general-journals/get_ledger', 'GeneralJournalController@getLedgers');
    Route::post('general-journals/get_journal_entry_row', 'GeneralJournalController@getJournalEntryRow');
    Route::get('general-journals/edit/{id}', 'GeneralJournalController@edit')->name('general-journal.edit');
    Route::put('general-journals/edit/{id}', 'GeneralJournalController@update')->name('general-journal.update');
    Route::delete('general-journals/delete', 'GeneralJournalController@destroy');

    Route::get('/stock-adjustments', 'StockAdjustmentController@index');
    Route::get('/stock-adjustments/create', 'StockAdjustmentController@create');
    Route::post('/stock-adjustments/create', 'StockAdjustmentController@store');
    Route::get('/stock-adjustments/{id}', 'StockAdjustmentController@show');

    Route::get('/direct-grn', 'DirGRNController@index');
    Route::get('/direct-filter', 'DirGRNController@filter');
    Route::get('/direct-grn/create', 'DirGRNController@create');
    Route::get('/direct-grn/create-store', 'DirGRNController@createStore');
    Route::post('/direct-grn/create', 'DirGRNController@store');


    Route::delete('/product-image/delete/{id}', 'ProductController@delete')->name('product-image.delete');
    Route::get('/product-setting', 'SettingController@index')->name('product-setting.index');
    Route::get('/product-setting/get-products', 'SettingController@getProducts')->name('product-setting.get-products');
    Route::post('/product-setting/get-entry-row', 'SettingController@getEntryRow')->name('product-setting.get-entry-row');
    Route::post('/product-settings', 'SettingController@store')->name('product-settings.store');

    Route::get('/bank-deposits', 'BankTransactionController@index')->name('bank-deposits.index');
    Route::get('/bank-deposits/create', 'BankTransactionController@create')->name('bank-deposits.create');
    Route::post('/bank-deposits/create', 'BankTransactionController@store')->name('bank-deposits.store');
    Route::get('/bank-deposits/{id}', 'BankTransactionController@show')->name('bank-deposits.show');

    Route::get('/product-import', 'ItemImportController@index')->name('product-import.index');
    Route::post('/product-import', 'ItemImportController@store')->name('product-import.store');
    Route::get('/product-export', 'ItemImportController@export')->name('product-import.export');

    

    Route::get('/users', 'ManageUserController@index')->name('user.index');
    Route::get('/users/create', 'ManageUserController@create')->name('user.create');
    Route::post('/users/create', 'ManageUserController@store')->name('user.store');
    Route::get('/users/edit/{id}', 'ManageUserController@edit')->name('user.edit');
    Route::put('/users/edit/{id}', 'ManageUserController@update')->name('user.update');
    Route::delete('/users/delete/{id}', 'ManageUserController@destroy')->name('user.destroy');

    Route::get('/general-payments', 'GeneralPaymentController@index')->name('general-payment.index');
    Route::get('/general-payments/create', 'GeneralPaymentController@create')->name('general-payment.create');
    Route::get('/general-payments/{id}', 'GeneralPaymentController@show')->name('general-payment.show');
    Route::post('/general-payments/create', 'GeneralPaymentController@store')->name('general-payment.store');
    Route::get('/get-accounts', 'GeneralPaymentController@getAccounts')->name('general-payment.get-accounts');

    Route::get('/daybook', 'AccountController@dayBook')->name('accounts.daybook');
    Route::get('/general-receipts', 'GeneralReceiptController@index')->name('general-receipt.index');
    Route::get('/general-receipts/create', 'GeneralReceiptController@create')->name('general-receipt.create');
    Route::get('/general-receipts/{id}', 'GeneralReceiptController@show')->name('general-receipt.show');
    Route::post('/general-receipts/create', 'GeneralReceiptController@store')->name('general-receipt.store');
    

   
});