<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserAddressController;
use App\Http\Controllers\UserHistoryController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Stmt\Return_;
use Illuminate\Http\Request;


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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();


Route::middleware(['auth','user'])->group(function(){
    // Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/food-menu', [App\Http\Controllers\UserController::class, 'viewFoodMenu'])->name('food.user.memu');

});

   //  Product  
   Route::prefix('admin')->name('address.')->group(function () {
    Route::get('list/address',[UserAddressController::class,'listAddressPage'])->name('user.list.page');
    Route::get('add/address/view',[UserAddressController::class,'addAddressformPage'])->name('user.form.page');
    Route::post('save/new/address/',[UserAddressController::class,'saveNewAddress'])->name('user.save.new');
    Route::post('update/address/',[UserAddressController::class,'updateCategotAddress'])->name('user.update');
    Route::get('edit/address/{address}',[UserAddressController::class,'editAddressView'])->name('user.edite.address.page');
    Route::get('delete/address/{address}',[UserAddressController::class,'deleteAddress'])->name('user.delete.address');

  
  });


  // Order Process


Route::get('checkout/{order}',[OrderController::class,"checkout"])->name('order.checkout');
Route::post('order-procedd',[OrderController::class,"proccessOrder"])->name('order.procedd');
Route::post('conform/order',[OrderController::class,"orderConfrom"])->name('order.conform');




//  Order History
Route::get('/order/history', [UserHistoryController::class, 'list'])->name('history.order');
Route::get('/view/order/history/{orderId}', [UserHistoryController::class, 'orderHistoryView'])->name('history.order.view');


require __DIR__.'/admin.php';