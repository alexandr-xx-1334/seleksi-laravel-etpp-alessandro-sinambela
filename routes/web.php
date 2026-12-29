<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParameterTppController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SimulasiTppController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('pegawai', PegawaiController::class)
    ->parameters(['pegawai' => 'pegawai'])
    ->except('show');

Route::get('parameter', [ParameterTppController::class, 'edit'])->name('parameter.edit');
Route::put('parameter', [ParameterTppController::class, 'update'])->name('parameter.update');

Route::resource('simulasi', SimulasiTppController::class)
    ->parameters(['simulasi' => 'simulasi'])
    ->only(['index', 'create', 'store', 'show']);
