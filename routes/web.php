<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\registercontroller;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\datacontroller;
use App\Http\Controllers\pengunjungcontroller;
use App\Http\Controllers\bukucontroller;
use App\Http\Controllers\peminjamancontroller;

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN / LOGOUT)
|--------------------------------------------------------------------------
*/

Route::get('/login', [logincontroller::class, 'index'])->name('login');
Route::post('/proseslogin', [logincontroller::class, 'proseslogin']);
Route::get('/logout', [logincontroller::class, 'logout']);

/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/
Route::get('/register', [registercontroller::class, 'index']);
Route::post('/store', [registercontroller::class, 'store']);

/*
|--------------------------------------------------------------------------
| DASHBOARD (LOGIN WAJIB)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [dashboardcontroller::class, 'indexadmin']);

/*
|--------------------------------------------------------------------------
| ================= ADMIN ONLY =================
|--------------------------------------------------------------------------
| Akses KHUSUS ADMIN
*/
Route::put(
    'tampilandata/{id}/toggle-active',
    [datacontroller::class, 'toggleActive']
)->name('tampilandata.toggleActive');

// Data User (CRUD)
Route::resource('tampilandata', datacontroller::class);

// Riwayat Peminjaman (SEMUA USER)
Route::get('/peminjaman/all', [peminjamancontroller::class, 'all']);

/*
|--------------------------------------------------------------------------
| PETUGAS / ADMIN
|--------------------------------------------------------------------------
*/
Route::resource('tampilankunjungan', pengunjungcontroller::class);
Route::get('/cari_pengunjung', [pengunjungcontroller::class, 'cari_pengunjung']);

Route::resource('tampilanbuku', bukucontroller::class);
Route::get('/cari_buku', [bukucontroller::class, 'cari_buku']);
Route::get('/cari_buku_user', [bukucontroller::class, 'cari_buku_user']);

/*
|--------------------------------------------------------------------------
| ================= USER =================
|--------------------------------------------------------------------------
| Akses USER BIASA
*/
Route::resource('peminjaman', peminjamancontroller::class);
Route::put(
    '/peminjaman/kembalikan/{id}',
    [peminjamancontroller::class, 'kembalikan']
)->name('peminjaman.kembalikan');

// Cari data petugas (dipakai datatable)
Route::get('/cari_data', [datacontroller::class, 'cari_data']);



Route::get('/', function () {
    return view('login');
});
