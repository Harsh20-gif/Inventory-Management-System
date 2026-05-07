<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('login'));
Route::get('/admin/dashboard', fn() => view('adminzone.dashboard'));

/* --- User Management --- */
Route::get('/admin/users/add',        fn() => view('adminzone.users.add-user'));
Route::get('/admin/users/manage',     fn() => view('adminzone.users.manage-users'));
Route::get('/admin/users/roles',      fn() => view('adminzone.users.roles'));
Route::get('/admin/users/customers',  fn() => view('adminzone.users.customers'));
Route::get('/admin/users/suppliers',  fn() => view('adminzone.users.suppliers'));

/* --- Products --- */
Route::get('/admin/products/add',     fn() => view('adminzone.products.add-product'));
Route::get('/admin/products/list',    fn() => view('adminzone.products.product-list'));
Route::get('/admin/products/categories', fn() => view('adminzone.products.categories'));

/* --- Warehouse --- */
Route::get('/admin/warehouse',        fn() => view('adminzone.warehouse.warehouse'));

/* --- Inventory / Stock --- */
Route::get('/admin/inventory/stock-in',  fn() => view('adminzone.inventory.stock-in'));
Route::get('/admin/inventory/stock-out', fn() => view('adminzone.inventory.stock-out'));
Route::get('/admin/inventory/low-stock', fn() => view('adminzone.inventory.low-stock'));
Route::get('/admin/inventory/expiry',    fn() => view('adminzone.inventory.expiry-products'));

/* --- Sales --- */
Route::get('/admin/sales/invoice',    fn() => view('adminzone.sales.create-invoice'));
Route::get('/admin/sales/list',       fn() => view('adminzone.sales.sales-list'));

/* --- Orders --- */
Route::get('/admin/orders/new',       fn() => view('adminzone.orders.new-orders'));
Route::get('/admin/orders/history',   fn() => view('adminzone.orders.order-history'));
Route::get('/admin/orders/returns',   fn() => view('adminzone.orders.returns'));

/* --- Production --- */
Route::get('/admin/production/orders', fn() => view('adminzone.production.production-orders'));
Route::get('/admin/production/work',   fn() => view('adminzone.production.work-orders'));
Route::get('/admin/production/plan',   fn() => view('adminzone.production.production-plan'));
Route::get('/admin/production/bom',    fn() => view('adminzone.production.bill-of-materials'));

/* --- Reports --- */
Route::get('/admin/reports/production', fn() => view('adminzone.reports.production-reports'));
Route::get('/admin/reports/quality',    fn() => view('adminzone.reports.quality-reports'));

/* --- Scanner --- */
Route::get('/admin/scanner',           fn() => view('adminzone.scanner.barcode-qr'));

/* --- Settings --- */
Route::get('/admin/settings',          fn() => view('adminzone.settings.system-settings'));

/* --- Help --- */
Route::get('/admin/help',              fn() => view('adminzone.help.user-guide'));

/* ==========================================
   WAREHOUSE STAFF ZONE
   ========================================== */
Route::get('/warehouse/dashboard',            fn() => view('warehousezone.dashboard'));
Route::get('/warehouse/operations/receive',   fn() => view('warehousezone.operations.receive-goods'));
Route::get('/warehouse/operations/put-away',  fn() => view('warehousezone.operations.put-away'));
Route::get('/warehouse/operations/pick-pack', fn() => view('warehousezone.operations.pick-pack-ship'));
Route::get('/warehouse/operations/transfer',  fn() => view('warehousezone.operations.stock-transfer'));
Route::get('/warehouse/operations/count',     fn() => view('warehousezone.operations.stock-count'));
Route::get('/warehouse/operations/view-stock',fn() => view('warehousezone.operations.view-stock'));
Route::get('/warehouse/tasks',                fn() => view('warehousezone.my-tasks'));
Route::get('/warehouse/profile',              fn() => view('warehousezone.my-profile'));
