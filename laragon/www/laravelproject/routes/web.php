<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DefaultController;
use App\Http\Controllers\PurchasesController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::controller(AdminController::class)->group(function(){
    Route::get('/profile', 'profile')->name('admin.profile');
    Route::get('/editprofile', 'Editprofile')->name('edit.profile');
    Route::post('/storeprofile', 'storeprofile')->name('store.profile');
    Route::get('/changepassword', 'changepassword')->name('change.password');
    Route::post('/updatepassword', [AdminController::class, 'UpdatePassword'])->name('update.password');
});

// Supplier Routes
Route::controller(SupplierController::class)->group(function(){
    Route::get('/managesupplier', 'supplierall')->name('all.supplier');
    Route::get('/addsupplier', 'addsupplier')->name('add.supplier');
    Route::post('/storesupplier', 'storesupplier')->name('store.supplier');
    Route::get('/editsupplier/{id}', 'editsupplier')->name('edit.supplier');
    Route::post('/updatesupplier/{id}', 'updatesupplier')->name('update.supplier');
    Route::get('/deletesupplier/{id}', 'deletesupplier')->name('delete.supplier');
});

// Customer Routes
Route::controller(CustomerController::class)->group(function(){
    Route::get('/managecustomer', 'customerall')->name('customer.all');
    Route::get('/addcustomer', 'customeradd')->name('add.customer');
    Route::post('/storecustomer', 'customerstore')->name('store.customer');
    Route::get('/editcustomer/{id}', 'customeredit')->name('customer.edit');
    Route::post('/updatecustomer', 'customerupdate')->name('customer.update');
    Route::get('/deletecustomer/{id}', 'customerdelete')->name('customer.delete');
    Route::get('/creditcustomer', 'customercredit')->name('customer.credit');
    Route::get('/creditpdfcustomer', 'customercreditpdf')->name('customer.credit.pdf');
    Route::get('/crediteditcustomer/{invoice_id}', 'customercreditedit')->name('customer.credit.edit');
    Route::post('/creditupdatecustomer/{invoice_id}', 'customercreditupdate')->name('customer.credit.update');
    Route::get('/creditviewcustomer/{invoice_id}', 'customercreditview')->name('customer.credit.view');
    Route::get('/creditprint', 'customerprint')->name('customer.print');
    Route::get('/creditwise', 'customerwise')->name('customer.stock.wise');
    
    // Yahan se {id} hata diya gaya hai taaki form parameters GET request se easily match kar sakein
    Route::get('/creditwisereportpdf', 'customerwisereportpdf')->name('customer.stock.wise.pdf');
});

// Unit Routes
Route::controller(UnitController::class)->group(function(){
    Route::get('/manageunit', 'unitall')->name('unit.all');
    Route::get('/addunit', 'unitadd')->name('add.unit');
    Route::post('/storeunit', 'unitstore')->name('store.unit');
    Route::get('/editunit/{id}', 'unitedit')->name('unit.edit');
    Route::post('/updateunit', 'unitupdate')->name('unit.update');
    Route::get('/deleteunit/{id}', 'unitdelete')->name('unit.delete');
});

// Category Routes
Route::controller(CategoryController::class)->group(function(){
    Route::get('/managecategory', 'categoryall')->name('category.all');
    Route::get('/addcategory', 'categoryadd')->name('add.category');
    Route::post('/storecategory', 'categorystore')->name('store.category');
    Route::get('/editcategory/{id}', 'categoryedit')->name('category.edit');
    Route::post('/updatecategory', 'categoryupdate')->name('category.update');
    Route::get('/deletecategory/{id}', 'categorydelete')->name('category.delete');
});

// Product Routes
Route::controller(ProductController::class)->group(function(){
    Route::get('/manageproduct', 'productall')->name('product.all');
    Route::get('/addproduct', 'productadd')->name('add.product');
    Route::post('/storeproduct', 'productstore')->name('store.product');
    Route::get('/editproduct/{id}', 'productedit')->name('product.edit');
    Route::post('/updateproduct', 'productupdate')->name('product.update');
    Route::get('/deleteproduct/{id}', 'productdelete')->name('product.delete');
});

// Purchases Routes
Route::controller(PurchasesController::class)->group(function(){
    Route::get('/managepurchase', 'purchaseall')->name('all.purchase');
    Route::get('/addpurchase', 'purchaseadd')->name('add.purchase');
    Route::get('/pendingpurchase', 'purchasepending')->name('pending.purchase');
    Route::get('/approvedpurchase/{id}', 'purchaseapproved')->name('purchase.approved');
    Route::post('/storepurchase', 'purchasestore')->name('store.purchase');
    Route::get('/deletepurchase/{id}', 'purchasedelete')->name('purchase.delete');
    Route::get('/dailyreportpurchase', 'purchasedailyreport')->name('dailyreport.purchase');
    Route::get('/datepurchase', 'purchasedatelyreport')->name('daily.report.purchase');
});

// Invoice Routes
Route::controller(InvoiceController::class)->group(function(){
    Route::get('/manageinvoice', 'invoiceall')->name('all.invoice');
    Route::get('/addinvoice', 'invoiceadd')->name('add.invoice');
    Route::post('/storeinvoice', 'invoicestore')->name('store.invoice');
    Route::get('/pendinginvoice', 'invoicepending')->name('pending.invoice');
    Route::get('/deleteinvoice/{id}', 'invoicedelete')->name('invoice.delete');
    Route::get('/approvedinvoice/{id}', 'invoiceapproved')->name('invoice.approved');
    Route::get('/printinvoice', 'invoiceprint')->name('print.invoice');
    Route::get('/printpage/{id}', 'pageprint')->name('print.page');
    Route::post('/approvedinvoice/store/{id}', 'ApprovalStore')->name('approval.store');
    Route::get('/dailyreportinvoice', 'invoicedailyreport')->name('dailyreport.invoice');
    Route::get('/dateinvoice', 'invoicedatelyreport')->name('daily.report.invoice');
});

// Default Routes
Route::controller(DefaultController::class)->group(function(){
    Route::get('/get-category', 'getcategory')->name('get-category');
    Route::get('/get-product', 'getproduct')->name('get-product');
    Route::get('/check-product-stock', 'productstock')->name('check-product-stock');
});

// Stock Routes
Route::controller(StockController::class)->group(function(){
    Route::get('/stock-report', 'stockreport')->name('stock.report');
    Route::get('/stock-report-pdf', 'stockreportpdf')->name('stock.report.pdf');
    Route::get('/stock-report-wise', 'stockreportwise')->name('stock.report.wise');
    Route::get('/stock-report-wise-pdf', 'stockreportwisepdf')->name('stock.report.wise.pdf');
});

// Demo Routes
Route::controller(DemoController::class)->group(function(){
    Route::get('about', 'index')->name('about')->middleware('check');
    Route::get('contact', 'contact')->name('contact');
});