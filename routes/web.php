<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\LaporanController;

/*
AUTH
*/

Route::get('/', [AuthController::class,'login']);
Route::get('/login',[AuthController::class,'login']);
Route::post('/login',[AuthController::class,'proses_login']);
Route::get('/logout',[AuthController::class,'logout']);

Route::get('/register',[AuthController::class,'register']);
Route::post('/register',[AuthController::class,'proses_register']);


/*
SEMUA HALAMAN SETELAH LOGIN
*/

Route::middleware(['nocache'])->group(function(){

/*
DASHBOARD
*/

Route::get('/dashboard',[DashboardController::class,'index']);


/*
BUKU
*/

Route::get('/buku',[BukuController::class,'index']);
Route::post('/buku/tambah',[BukuController::class,'tambah']);
Route::get('/buku/edit/{id}',[BukuController::class,'edit']);
Route::post('/buku/update/{id}',[BukuController::class,'update']);
Route::get('/buku/hapus/{id}',[BukuController::class,'hapus']);


/*
KATEGORI
*/

Route::get('/kategori',[KategoriController::class,'index']);
Route::post('/kategori/tambah',[KategoriController::class,'tambah']);


/*
PETUGAS
*/

Route::get('/petugas',[PetugasController::class,'index']);
Route::post('/petugas/tambah',[PetugasController::class,'tambah']);
Route::get('/petugas/edit/{id}', [PetugasController::class,'edit']);
Route::post('/petugas/update/{id}', [PetugasController::class,'update']);
Route::get('/petugas/hapus/{id}', [PetugasController::class,'hapus']);


/*
BARANG (DATA BUKU)
*/

Route::get('/barang',[BukuController::class,'index']);
Route::post('/barang/tambah',[BukuController::class,'tambah']);


/*
PEMINJAMAN
*/

Route::get('/peminjaman',[PeminjamanController::class,'index']);
Route::post('/pinjam/tambah',[PeminjamanController::class,'tambah']);
Route::get('/pinjam/kembalikan/{id}',[PeminjamanController::class,'kembalikan']);
Route::get('/peminjaman/acc/{id}',[PeminjamanController::class,'acc']);


/*
LAPORAN
*/

Route::get('/laporan',[LaporanController::class,'index']);
Route::get('/laporan/terima/{id}',[LaporanController::class,'terima']);


/*
ULASAN
*/

Route::get('/ulasan',[UlasanController::class,'index']);
Route::post('/ulasan/tambah',[UlasanController::class,'tambah']);
Route::get('/ulasan/hapus/{id}', [UlasanController::class,'hapus']);


/*
BOOKMARK
*/

Route::get('/bookmark',[KoleksiController::class,'index']);
Route::post('/bookmark/tambah',[KoleksiController::class,'tambah']);
Route::post('/bookmark/hapus',[KoleksiController::class,'hapus']);

});