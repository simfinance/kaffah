<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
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
    Route::get('/tailoring/po-jahit', 'TailoringOrderController@create')->name('tailoring.po.create');
    Route::get('/tailoring/pelanggan', 'TailoringCustomerController@index')->name('tailoring.customers.index');
    Route::get('/tailoring/pelanggan/tambah', 'TailoringCustomerController@create')->name('tailoring.customers.create');
    Route::post('/tailoring/pelanggan', 'TailoringCustomerController@store')->name('tailoring.customers.store');
    Route::get('/tailoring/pelanggan/{id}/edit', 'TailoringCustomerController@edit')->name('tailoring.customers.edit');
    Route::put('/tailoring/pelanggan/{id}', 'TailoringCustomerController@update')->name('tailoring.customers.update');
    Route::get('/tailoring/ukuran', 'TailoringMeasurementController@index')->name('tailoring.measurements.index');
    Route::get('/tailoring/ukuran/tambah', 'TailoringMeasurementController@create')->name('tailoring.measurements.create');
    Route::post('/tailoring/ukuran', 'TailoringMeasurementController@store')->name('tailoring.measurements.store');
    Route::get('/tailoring/ukuran/{id}/edit', 'TailoringMeasurementController@edit')->name('tailoring.measurements.edit');
    Route::put('/tailoring/ukuran/{id}', 'TailoringMeasurementController@update')->name('tailoring.measurements.update');
    Route::post('/tailoring/po-jahit', 'TailoringOrderController@store')->name('tailoring.po.store');
    Route::get('/tailoring/customer-suggestions', 'TailoringOrderController@customerSuggestions')->name('tailoring.customers.suggestions');
    Route::get('/tailoring/status-pengerjaan', 'TailoringProductionController@index')->name('tailoring.production.index');
    Route::put('/tailoring/status-pengerjaan/{id}', 'TailoringProductionController@update')->name('tailoring.production.update');

    Route::get('/order', 'OrderController@index')->name('orders.index');
    Route::get('/order/buku', 'OrderController@createBook')->name('orders.books.create');
    Route::post('/order/buku', 'OrderController@storeBook')->name('orders.books.store');
    Route::get('/order/invoice', 'OrderController@invoices')->name('orders.invoices.index');
    Route::get('/order/invoice/{type}/{id}', 'OrderController@invoice')->name('orders.invoices.show');

    Route::get('/pengelolaan-katalog', 'CatalogController@index')->name('admin.catalog.index');
    Route::get('/pengelolaan-katalog/data', 'CatalogController@index')->name('admin.catalog.data');
    Route::get('/pengelolaan-katalog/tambah', 'CatalogController@create')->name('admin.catalog.create');
    Route::post('/pengelolaan-katalog', 'CatalogController@store')->name('admin.catalog.store');
    Route::get('/pengelolaan-katalog/{id}/edit', 'CatalogController@edit')->name('admin.catalog.edit');
    Route::put('/pengelolaan-katalog/{id}', 'CatalogController@update')->name('admin.catalog.update');
    Route::delete('/pengelolaan-katalog/{id}', 'CatalogController@destroy')->name('admin.catalog.destroy');

    Route::view('/setting', 'settings.index')->name('settings.index');
    Route::get('/setting/rekening', 'BankAccountController@index')->name('settings.bank.index');
    Route::get('/setting/ekspedisi', 'ExpeditionController@index')->name('settings.expeditions.index');
    Route::post('/setting/ekspedisi', 'ExpeditionController@store')->name('settings.expeditions.store');
    Route::put('/setting/ekspedisi/{id}', 'ExpeditionController@update')->name('settings.expeditions.update');
    Route::delete('/setting/ekspedisi/{id}', 'ExpeditionController@destroy')->name('settings.expeditions.destroy');
    Route::post('/setting/rekening', 'BankAccountController@store')->name('settings.bank.store');
    Route::put('/setting/rekening/{id}', 'BankAccountController@update')->name('settings.bank.update');
    Route::delete('/setting/rekening/{id}', 'BankAccountController@destroy')->name('settings.bank.destroy');
    Route::get('/setting/telegram', 'TelegramSettingsController@show')->name('settings.telegram');
    Route::post('/setting/telegram/webhook', 'TelegramSettingsController@register')->name('settings.telegram.register');
    Route::post('/setting/telegram/webhook/hapus', 'TelegramSettingsController@remove')->name('settings.telegram.remove');

    Route::post('/keluar', 'Auth\\LoginController@logout')->name('logout');
});
