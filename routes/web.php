<?php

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

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return 'semangat';
});
/*Route::get('/contact', function () {
    return view('contact'); //dari file resoures views dengan nama co'08ntact.blade.php
});*/
//cara simple menggunakan route view
Route::view('/contact', 'contact', ['name' => 'cara bela', 'phone' => 'bbbbbbbbb']);



Route::get('product', function () {
    return 'product';
});

//Rooute Parameter
Route::get('/product/{id}', function ($id) {
    return 'ini adalah product dengan id ' . $id;
});


//route prefix
Route::prefix('admin')->group(function () { //admin itu nama awal ini sama dengan /admin/about-admin
    Route::get('/about-admin', function () {
        return 'about admin';
    });
    Route::get('/contact-admin', function () {
        return 'contact admin';
    });
    Route::get('/profile-admin', function () {
        return 'profile admin';
    });
});
