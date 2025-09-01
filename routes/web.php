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
    return view(
        'home',
        [
            'name' => 'bela',
            'role' => "staff",
            'buah' => ['pisang', 'apel', 'jeruk', 'mangga']
        ]
    );
});

Route::get('/about', function () {
    return view('about');
});
