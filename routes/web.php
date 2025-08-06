<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/coiffure/femmes/index', function(){
    return view('coiffure.femmes.index');
})->name('coiffureFemmes');
Route::get('/coiffure/hommes/index', function(){
    return view('coiffure.hommes.index');
})->name('coiffureHommes');
