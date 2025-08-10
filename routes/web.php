<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\TruckController;

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');

Route::get('/', function () {
    return redirect()->route('dashboard');
});


Route::resource('companies', CompanyController::class, ['as' => 'admin']);
// Route::resource('companies', CompanyController::class, ['as' => 'admin']);
Route::resource('trucks', TruckController::class, ['as' => 'admin']);
