<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserHistoryController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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


Route::get('update-password',function(){
 
    
    $user = User::find(1);
    
    $user->password= Hash::make('demo');
    $user->save();
    
    dd($user);
    

});

Route::middleware(['auth','admin'])->group(function(){

  Route::get('logoff',[AdminController::class,'adminLogout'])->name('admin.logout');

    Route::prefix('admin')->group(function () {
        Route::get('dashboad',[AdminController::class,'viewDashboad'])->name('admin.dashboad');
     });


      //  Product  
      Route::prefix('admin')->name('category.')->group(function () {
        Route::get('list/categoty',[CategoryController::class,'listCategotyPage'])->name('admin.list.page');
        Route::get('add/categoty/view',[CategoryController::class,'addCategotyformPage'])->name('admin.form.page');
        Route::post('save/new/categoty/',[CategoryController::class,'saveNewCategoty'])->name('admin.save.new');
        Route::post('update/categoty/',[CategoryController::class,'updateCategoty'])->name('admin.update');
        Route::get('edit/categoty/{category}',[CategoryController::class,'editCategotyView'])->name('admin.edite.category.page');
        Route::get('delete/categoty/{category}',[CategoryController::class,'deleteCategoty'])->name('admin.delete.category');
 
      
      });

      
    
     //  Product  
     Route::prefix('admin')->name('product.')->group(function () {
       Route::get('list/product',[ProductController::class,'listProductPage'])->name('admin.list.page');
       Route::get('add/product/view',[ProductController::class,'addProductformPage'])->name('admin.form.page');
       Route::post('save/new/product/',[ProductController::class,'saveNewProduct'])->name('admin.save.new');
       Route::post('update/product/',[ProductController::class,'updateProduct'])->name('admin.update');
       Route::get('edit/product/{Product}',[ProductController::class,'editProductView'])->name('admin.edite.product.page');
       Route::get('delete/product/{Product}',[ProductController::class,'deleteProduct'])->name('admin.delete.product');

     
     });



     //  users  
     Route::prefix('admin')->name('users.')->group(function () {
        Route::get('list/users',[UserController::class,'listUserPage'])->name('admin.list.page');
        Route::get('main/view/users/{user}',[UserController::class,'mainViewUser'])->name('admin.main.view.page');
        Route::get('add/user/view',[UserController::class,'addUserformPage'])->name('admin.form.page');
        Route::post('save/new/user/',[UserController::class,'saveNewUser'])->name('admin.save.new');
        Route::post('update/user/',[UserController::class,'updateUser'])->name('admin.update');
        Route::get('edit/user/{user}',[UserController::class,'editUserView'])->name('admin.edite.user.page');
        Route::get('delete/user/{user}',[UserController::class,'deleteUser'])->name('admin.delete.user');

        // admin user product edit form for change the sale price

        Route::get('edit/product/item/{productId}/{userId}',[UserController::class,'editFormUserMenuItem'])->name('admin.edit.product.sale.price');
        Route::post('save/user/product/sale_price',[UserController::class,'saveUserProductSalePrice'])->name('admin.save.product.sale.price');
   
   
        Route::get('edit/view/order/payment/{orderId}',[UserHistoryController::class,'editOrderViewPage'])->name('admin.order.edit.page');
        Route::post('Update/order/payment',[UserHistoryController::class,'updateOrderPaymenStatus'])->name('admin.order.payment.status.page');
   
        Route::get('invoice/order/{orderId}',[UserHistoryController::class,'invoiceOrder'])->name('admin.order.invoice.page');

      });


   
      //  orders  
      Route::prefix('admin')->name('orders.')->group(function () {
        Route::get('list/orders',[UserHistoryController::class,'listOrdersPage'])->name('admin.list.page');
        Route::get('view/orders/{order}',[UserHistoryController::class,'viewOrdersformPage'])->name('admin.form.page');
        Route::post('update/orders/',[UserHistoryController::class,'updateOrders'])->name('admin.update');
 
        Route::get('view/order/{orderId}', [UserHistoryController::class, 'orderHistoryViewAdmin'])->name('admin.order.view');

      });

});

