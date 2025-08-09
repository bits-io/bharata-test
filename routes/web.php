<?php

use App\Enums\RoleEnum;
use App\Http\Controllers\Apps\DashboardController;
use App\Http\Controllers\Apps\ItemController;
use App\Http\Controllers\Apps\LoginController;
use App\Http\Controllers\Apps\LogoutController;
use App\Http\Controllers\Apps\TransactionController;
use App\Http\Controllers\Apps\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('login', [LoginController::class, 'index'])->name('login');
Route::post('login', [LoginController::class, 'store'])->name('login.store');

Route::group([
    'middleware' => 'auth'
], function(){
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [LogoutController::class, 'logout'])->name('logout');

    Route::resource('item', ItemController::class)->names('item');
    Route::resource('transaction', TransactionController::class)->names('transaction');
    Route::resource('user', UserController::class)->names('user')->middleware('role:'. RoleEnum::Admin->value);
});
