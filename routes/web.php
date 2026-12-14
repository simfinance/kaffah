<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', 'HomeController@index')->name('home');

Route::get('/katalog', 'CatalogController@fashion')->name('catalog.fashion');
Route::get('/etalase-buku', 'CatalogController@books')->name('catalog.books');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', 'Auth\LoginController@showLoginForm')->name('login');
    Route::post('/masuk', 'Auth\LoginController@login')->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    Route::view('/tailoring', 'tailoring.index')->name('tailoring.index');
    Route::view('/order', 'orders.index')->name('orders.index');
    Route::view('/pengelolaan-katalog', 'admin.catalog.index')->name('admin.catalog.index');
    Route::post('/keluar', 'Auth\LoginController@logout')->name('logout');
});
