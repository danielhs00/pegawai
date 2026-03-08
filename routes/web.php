<?php

use App\Http\Controllers\PegawaiController;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Bagian;
use App\Http\Controllers\BagianController;
use App\Http\Controllers\UserController;
use App\Models\User;

Route::get('/', function () {
    return redirect('login');
});

Auth::routes();


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('users', UserController::class)->middleware('isSupervisor');
Route::resource('pegawai', PegawaiController::class);
Route::post('user-update-role', [UserController::class, 'updateRole'])->name('user.update-role');
Route::get('/download-foto/{id}', [PegawaiController::class, 'downloadFoto'])->name('pegawai.download-foto');
Route::resource('Bagian', BagianController::class);


Route::fallback(function(){
    return view('404');
});