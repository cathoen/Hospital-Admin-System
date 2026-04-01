<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PerawatController;
use App\Http\Controllers\UserController;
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
// })->name('tes')->middleware('perawat');

Route::group(['as' => 'perawat.', 'middleware' => 'perawat'], function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/jadwal', [UserController::class, 'jadwal'])->name('jadwal');
    Route::post('/getJadwalByDate', [UserController::class, 'getJadwalByDate'])->name('getJadwalByDate');
    Route::get('/cuti', [UserController::class, 'cuti'])->name('cuti');
    Route::post('/getJadwalForReqCuti', [UserController::class, 'getJadwalForReqCuti'])->name('getJadwalForReqCuti');
    Route::post('/cuti/ajukanCuti', [UserController::class, 'ajukanCuti'])->name('cuti.ajukanCuti');
    Route::get('/bangsal', [UserController::class, 'bangsal'])->name('bangsal');
    Route::post('/getBangsalByDate', [UserController::class, 'getBangsalByDate'])->name('getBangsalByDate');


});


Route::get('/admin/login', [LoginController::class, 'indexAdmin'])->name('admin.login')->middleware('guest');
Route::post('/admin/login', [LoginController::class, 'loginAdmin'])->name('admin.login.validate')->middleware('guest');

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->name('login.validate')->middleware('guest');

Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/test', [Controller::class, 'index'])->name('test');
Route::post('/test2', [Controller::class, 'test'])->name('test2');

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => 'admin'], function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::get('/home', [AdminController::class, 'index'])->name('perawat');
    Route::post('/perawat', [PerawatController::class, 'add'])->name('perawat.add');
    Route::post('/perawat/update', [PerawatController::class, 'update'])->name('perawat.update');
    Route::get('/perawat/{perawat:id}', [PerawatController::class, 'get'])->name('perawat.get');
    Route::get('/perawat/delete/{perawat:id}', [PerawatController::class, 'delete'])->name('perawat.delete');

    Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('jadwal');
    Route::post('/jadwal/getPerawat', [AdminController::class, 'getListJadwal'])->name('jadwal.getPerawat');
    Route::post('/jadwal/generate', [AdminController::class, 'generateJadwal'])->name('jadwal.generate');

    Route::get('/cuti', [AdminController::class, 'cuti'])->name('cuti');
    Route::post('/cuti/getSubstitute', [AdminController::class, 'getSubstitute'])->name('cuti.getSubstitute');
    Route::post('/cuti/substitute', [AdminController::class, 'substitutePerawat'])->name('cuti.substitute');
    Route::post('/cuti/tolak', [AdminController::class, 'tolakCuti'])->name('cuti.tolak');
});
