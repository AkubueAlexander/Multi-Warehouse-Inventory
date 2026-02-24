<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\DueController;
use App\Http\Controllers\Backend\ManageAdminController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\PurchaseController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\ReturnPurchaseController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\RolePermissionController;
use App\Http\Controllers\Backend\SaleController;
use App\Http\Controllers\Backend\SaleReturnController;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\Backend\TransferController;
use App\Http\Controllers\Backend\WarehouseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view(view: 'admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::patch('/admin/profile/update', [AdminController::class, 'profileUpdate'])->name('admin.profile.update');
    Route::patch('/admin/password/update', [AdminController::class, 'passwordUpdate'])->name('admin.password.update');

});

Route::middleware('auth')->group(function () {
    Route::controller(BrandController::class)->group(function () {
        Route::get('/all/brand', 'allBrand')->name('brand.all');
        Route::get('/add/brand', 'addBrand')->name('brand.add');
        Route::post('/store/brand', 'storeBrand')->name('brand.store');
        Route::get('/edit/brand/{brand}', 'editBrand')->name('brand.edit');
        Route::delete('/delete/brand', 'deleteBrand')->name('brand.delete');
        Route::patch('/update/brand', 'updateBrand')->name('brand.update');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(WarehouseController::class)->group(function () {
        Route::get('/all/warehouse', 'allWarehouse')->name('warehouse.all');
        Route::get('/add/warehouse', 'addWarehouse')->name('warehouse.add');
        Route::post('/store/warehouse', 'storeWarehouse')->name('warehouse.store');
        Route::get('/edit/warehouse/{warehouse}', 'editWarehouse')->name('warehouse.edit');
        Route::delete('/delete/warehouse', 'deleteWarehouse')->name('warehouse.delete');
        Route::patch('/update/warehouse', 'updateWarehouse')->name('warehouse.update');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(SupplierController::class)->group(function () {
        Route::get('/all/supplier', 'allSupplier')->name('supplier.all');
        Route::get('/add/supplier', 'addSupplier')->name('supplier.add');
        Route::post('/store/supplier', 'storeSupplier')->name('supplier.store');
        Route::get('/edit/supplier/{supplier}', 'editSupplier')->name('supplier.edit');
        Route::delete('/delete/supplier', 'deleteSupplier')->name('supplier.delete');
        Route::patch('/update/supplier', 'updateSupplier')->name('supplier.update');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(CustomerController::class)->group(function () {
        Route::get('/all/customer', 'allCustomer')->name('customer.all');
        Route::get('/add/customer', 'addCustomer')->name('customer.add');
        Route::post('/store/customer', 'storeCustomer')->name('customer.store');
        Route::get('/edit/customer/{customer}', 'editCustomer')->name('customer.edit');
        Route::delete('/delete/customer', 'deleteCustomer')->name('customer.delete');
        Route::patch('/update/customer', 'updateCustomer')->name('customer.update');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(ProductController::class)->group(function () {
        Route::get('/all/category', 'allCategory')->name('category.all');
        Route::post('/store/category', 'storeCategory')->name('category.store');
        Route::get('/edit/category/{category}', 'editCustomer')->name('category.edit');
        Route::delete('/delete/category', 'deleteCategory')->name('category.delete');
        Route::patch('/update/category', 'updateCategory')->name('category.update');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(ProductController::class)->group(function () {
        Route::get('/all/product', 'allProduct')->name('product.all');
        Route::get('/detail/product/{product}', 'detailProduct')->name('product.detail');
        Route::get('/add/product', 'addProduct')->name('product.add');
        Route::post('/store/product', 'storeProduct')->name('product.store');
        Route::get('/edit/product/{product}', 'editProduct')->name('product.edit');
        Route::delete('/delete/product', 'deleteProduct')->name('product.delete');
        Route::patch('/update/product', 'updateProduct')->name('product.update');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(PurchaseController::class)->group(function () {
        Route::get('/all/purchase', 'allPurchase')->name('purchase.all');
        Route::get('/detail/purchase/{purchase}', 'detailPurchase')->name('purchase.detail');
        Route::get('/add/purchase', 'addPurchase')->name('purchase.add');
        Route::post('/store/purchase', 'storePurchase')->name('purchase.store');
        Route::get('/edit/purchase/{purchase}', 'editPurchase')->name('purchase.edit');
        Route::delete('/delete/purchase/{purchase}', 'deletePurchase')->name('purchase.delete');
        Route::patch('/update/purchase/{purchase}', 'updatePurchase')->name('purchase.update');
        Route::get('/purchase/product/search', 'purchaseProductSearch')->name('purchase.product.search');
        Route::get('/invoice/purchase/{purchase}', 'invoicePurchase')->name('purchase.invoice');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(ReturnPurchaseController::class)->group(function () {
        Route::get('/all/return/purchase', 'allReturnPurchase')->name('return.purchase.all');
        Route::get('/detail/return/purchase/{returnPurchase}', 'detailReturnPurchase')->name('return.purchase.detail');
        Route::get('/add/return/purchase', 'addReturnPurchase')->name('return.purchase.add');
        Route::post('/store/return/purchase', 'storeReturnPurchase')->name('return.purchase.store');
        Route::get('/edit/return/purchase/{returnPurchase}', 'editReturnPurchase')->name('return.purchase.edit');
        Route::delete('/delete/return/purchase/{returnPurchase}', 'deleteReturnPurchase')->name('return.purchase.delete');
        Route::patch('/update/return/purchase/{returnPurchase}', 'updateReturnPurchase')->name('return.purchase.update');
        Route::get('/invoice/return/purchase/{returnPurchase}', 'invoiceReturnPurchase')->name('return.purchase.invoice');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(SaleController::class)->group(function () {
        Route::get('/all/sale', 'allSale')->name('sale.all');
        Route::get('/detail/sale/{sale}', 'detailSale')->name('sale.detail');
        Route::get('/add/sale', 'addSale')->name('sale.add');
        Route::post('/store/sale', 'storeSale')->name('sale.store');
        Route::get('/edit/sale/{sale}', 'editSale')->name('sale.edit');
        Route::delete('/delete/sale/{sale}', 'deleteSale')->name('sale.delete');
        Route::patch('/update/sale/{sale}', 'updateSale')->name('sale.update');
        Route::get('/invoice/sale/{sale}', 'invoiceSale')->name('sale.invoice');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(SaleReturnController::class)->group(function () {
        Route::get('/all/sale/return', 'allSaleReturn')->name('sale.return.all');
        Route::get('/detail/sale/return/{saleReturn}', 'detailSaleReturn')->name('sale.return.detail');
        Route::get('/add/sale/return', 'addSaleReturn')->name('sale.return.add');
        Route::post('/store/sale/return', 'storeSaleReturn')->name('sale.return.store');
        Route::get('/edit/sale/return/{saleReturn}', 'editSaleReturn')->name('sale.return.edit');
        Route::delete('/delete/sale/return/{saleReturn}', 'deleteSaleReturn')->name('sale.return.delete');
        Route::patch('/update/sale/return/{saleReturn}', 'updateSaleReturn')->name('sale.return.update');
        Route::get('/invoice/sale/return/{saleReturn}', 'invoiceSaleReturn')->name('sale.return.invoice');
    });

});

Route::middleware('auth')->group(function () {
    Route::controller(DueController::class)->group(function () {
        Route::get('/due/sale/', 'dueSale')->name('sale.due');
        Route::get('/due/return/sale/', 'dueReturnSale')->name('sale.return.due');

    });

});

Route::middleware('auth')->group(function () {
    Route::controller(TransferController::class)->group(function () {
        Route::get('/all/transfer/', 'allTransfer')->name('transfer.all');
        Route::get('/add/transfer/', 'addTransfer')->name('transfer.add');
        Route::post('/store/transfer', 'storeTransfer')->name('transfer.store');
        Route::get('/edit/transfer/{transfer}', 'editTransfer')->name('transfer.edit');
        Route::delete('/delete/transfer/{transfer}', 'deleteTransfer')->name('transfer.delete');
        Route::patch('/update/transfer/{transfer}', 'updateTransfer')->name('transfer.update');
        Route::get('/detail/transfer/{transfer}', 'detailTransfer')->name('transfer.detail');

    });

});

Route::middleware('auth')->group(function () {
    Route::controller(ReportController::class)->group(function () {
        Route::get('/all/report/', 'allReport')->name('report.all');
        Route::get('/filter/purchase/', 'filterPurchase')->name('report.filter.purchase');
        Route::get('/purchase/return/report/', 'purchaseReturnReport')->name('report.return.purchase');
        Route::get('/sale/report/', 'saleReport')->name('report.sale');
        Route::get('/filter/sale/', 'filterSale')->name('report.filter.sale');
        Route::get('/sale/return/report/', 'saleReturnReport')->name('report.return.sale');
        Route::get('/product/stock/report/', 'productStockReport')->name('report.product.stock');

    });

});

Route::middleware('auth')->group(function () {
    Route::controller(RoleController::class)->group(function () {
        Route::get('/all/permission/', 'allPermission')->name('permission.all');
        Route::get('/add/permission/', 'addPermission')->name('permission.add');
        Route::post('/store/permission/', 'storePermission')->name('permission.store');
        Route::get('/edit/permission/{permission}', 'editPermission')->name('permission.edit');
        Route::patch('/update/permission/{permission}', 'updatePermission')->name('permission.update');
        Route::delete('/delete/permission/{permission}', 'deletePermission')->name('permission.delete');

        Route::get('/all/role/', 'allRole')->name('role.all');
        Route::get('/add/role/', 'addRole')->name('role.add');
        Route::post('/store/role/', 'storeRole')->name('role.store');
        Route::get('/edit/role/{role}', 'editRole')->name('role.edit');
        Route::patch('/update/role/{role}', 'updateRole')->name('role.update');
        Route::delete('/delete/role/{role}', 'deleteRole')->name('role.delete');

    });

});


Route::middleware('auth')->group(function () {
    Route::controller(RolePermissionController::class)->group(function () {
        Route::get('/add/role/permission/', 'addRolePermission')->name('role.permission.add');
        Route::post('/store/role/permission/', 'storeRolePermission')->name('role.permission.store');
        Route::get('/all/role/permission/', 'allRolePermission')->name('role.permission.all');
        Route::get('/edit/role/permission/{role}', 'editRolePermission')->name('role.permission.edit');
        Route::delete('/delete/role/permission/{role}', 'deleteRolePermission')->name('role.permission.delete');
        Route::patch('/update/role/permission/{role}', 'updateRolePermission')->name('role.permission.update');

       
    });

});


Route::middleware('auth')->group(function () {
    Route::controller(ManageAdminController::class)->group(function () {
        Route::get('/add/admin/manage/', 'addManageAdmin')->name('admin.manage.add');
        Route::post('/store/admin/manage', 'storeManageAdmin')->name('admin.manage.store');
        Route::get('/all/admin/manage/', 'allManageAdmin')->name('admin.manage.all');
        Route::get('/edit/admin/manage/{user}', 'editManageAdmin')->name('admin.manage.edit');
        Route::patch('/update/admin/manage/{user}', 'updateManageAdmin')->name('admin.manage.update');
        Route::delete('/delete/admin/manage/{user}', 'deleteManageAdmin')->name('admin.manage.delete');
        Route::patch('/update/admin/manage/{user}', 'updateManageAdmin')->name('admin.manage.update');

       
    });

});