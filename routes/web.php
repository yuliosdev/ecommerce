<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AjusteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\VentaController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Auth::route();
Route::auth();

Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::get('/admin', [AdminController::class, 'index'])->name('admin.index')->middleware('auth');
Route::get('/admin/ajustes', [AjusteController::class, 'index'])->name('admin.ajustes.index')->middleware('auth');
Route::post('/admin/ajustes/create', [AjusteController::class, 'store'])->name('admin.ajustes.store')->middleware('auth');
// Rutas para la gestión de roles
Route::get('/admin/roles', [RoleController::class,'index'])->name('admin.roles.index')->middleware('auth');
Route::get('/admin/roles/create', [RoleController::class,'create'])->name('admin.roles.create')->middleware('auth');
Route::post('/admin/roles/store', [RoleController::class,'store'])->name('admin.roles.store')->middleware('auth');
Route::get('/admin/rol/{id}/show', [RoleController::class,'show'])->name('admin.roles.show')->middleware('auth');
Route::get('/admin/rol/{id}/edit', [RoleController::class,'edit'])->name('admin.roles.edit')->middleware('auth');
Route::put('/admin/rol/{id}/update', [RoleController::class,'update'])->name('admin.roles.update')->middleware('auth');
Route::delete('/admin/roles/{id}/destroy', [RoleController::class,'destroy'])->name('admin.roles.destroy')->middleware('auth');

