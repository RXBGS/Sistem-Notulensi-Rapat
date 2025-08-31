<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MinuteController;
use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('/home');
});
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

Route::post('/dashboard', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/minute/create', [MinuteController::class, 'create'])->name('minute.create');
Route::post('/minute', [MinuteController::class, 'store'])->name('minute.store');
Route::get('/minute', [MinuteController::class, 'index'])->name('minute.index');

Route::get('/minutes/{minute}/edit', [MinuteController::class, 'edit'])->name('minute.edit');
Route::delete('/minutes/{minute}', [MinuteController::class, 'destroy'])->name('minute.delete');
Route::delete('/minutes/{minute}', [MinuteController::class, 'download'])->name('minute.download');
Route::resource('minute', MinuteController::class);
Route::get('/minute/dashboard', [MinuteController::class, 'dashboard'])->name('minute.dashboard');

Route::get('/homedownload', [MinuteController::class, 'homedownload'])->name('minute.homedownload');
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/minute/download/{id}', 'MinuteController@download')->name('minute.download');
Route::get('/minute/download/{id}', 'MinuteController@download')->name('minute.download');
Route::resource('minute', MinuteController::class);
Route::get('minute/download/{id}', [MinuteController::class, 'download'])->name('minute.download');


Route::resource('pegawai', PegawaiController::class);
Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');

