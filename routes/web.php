<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware("auth")->group( function() {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::controller(ClientController::class)->name("cliente.")->group(function () {
        Route::get('/cliente/datatable', 'dataTable')->name('dataTable');
        Route::get('/clientes', 'index')->name('index');
        Route::get('/cliente/{client}/editar', 'edit')->name('edit');
        Route::get('/cliente/novo', 'create')->name('create');
        Route::post('/cliente','store')->name('store');
        Route::put('/cliente/{client}', 'update')->name('update');
        Route::delete('/cliente/{client}','destroy')->middleware('freshApiToken')->name('destroy');
    });
});


