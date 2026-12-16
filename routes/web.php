<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TailoringOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', 'HomeController@index')->name('home');

Route::get('/katalog', 'CatalogController@fashion')->name('catalog.fashion');
Route::get('/etalase-buku', 'CatalogController@books')->name('catalog.books');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', 'Auth\\LoginController@showLoginForm')->name('login');
    Route::post('/masuk', 'Auth\\LoginController@login')->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    Route::view('/tailoring', 'tailoring.index')->name('tailoring.index');
    Route::get('/tailoring/po-jahit', 'TailoringOrderController@create')->name('tailoring.po.create');\n    Route::get('/tailoring/pelanggan', 'TailoringCustomerController@index')->name('tailoring.customers.index');\n    Route::get('/tailoring/pelanggan/tambah', 'TailoringCustomerController@create')->name('tailoring.customers.create');\n    Route::post('/tailoring/pelanggan', 'TailoringCustomerController@store')->name('tailoring.customers.store');\n    Route::get('/tailoring/pelanggan/{id}/edit', 'TailoringCustomerController@edit')->name('tailoring.customers.edit');\n    Route::put('/tailoring/pelanggan/{id}', 'TailoringCustomerController@update')->name('tailoring.customers.update');
    Route::post('/tailoring/po-jahit', 'TailoringOrderController@store')->name('tailoring.po.store');
    Route::get('/tailoring/customer-suggestions', 'TailoringOrderController@customerSuggestions')->name('tailoring.customers.suggestions');
    Route::view('/order', 'orders.index')->name('orders.index');
    Route::view('/pengelolaan-katalog', 'admin.catalog.index')->name('admin.catalog.index');

    Route::get('/setting', 'TelegramSettingsController@index')->name('settings.index');
    Route::get('/setting/telegram', 'TelegramSettingsController@show')->name('settings.telegram');
    Route::post('/setting/telegram/webhook', 'TelegramSettingsController@register')->name('settings.telegram.register');
    Route::post('/setting/telegram/webhook/hapus', 'TelegramSettingsController@remove')->name('settings.telegram.remove');

    Route::post('/keluar', 'Auth\\LoginController@logout')->name('logout');
});
