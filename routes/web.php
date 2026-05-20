<?php

use Illuminate\Support\Facades\Route;

//main
Route::get('/', function () {
    return view('welcome');
});

// protegido
Route::get('/panel', function () {
    return "Bem-vindo ao painel financeiro!";
})->middleware('business.hours');

//  bloqueio
Route::get('/blocked', function () {
    return view('blocked');
});