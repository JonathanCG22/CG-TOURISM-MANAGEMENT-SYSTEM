<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('principal');

Route::get('/system', function(){
    $data  = [ 'name' => 'Jonathan', 'edad' => '25' ];
    return view('view_principal', $data);
});