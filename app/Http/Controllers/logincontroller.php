<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\modelpengunjung;

class logincontroller extends Controller
{
    // function untuk menampilkan login
    public function index()
    {
        //Session untuk validasi login
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return view('/login');
        } else {
            return redirect('/dashboard');
        }
    }

    // method validasi login
    public function proseslogin(Request $request)
    {
        // Cari user berdasarkan username saja dulu
        $data = DB::table('modeldata')
            ->where('username', $request->username)
            ->first();

        if ($data) {
            // Cek password hash
            if (Hash::check($request->password, $data->password)) {
                // Cek aktivasi akun
                if (isset($data->is_active) && !$data->is_active) {
                    return redirect('/login')
                        ->with('PesanStatus', 'Akun belum diaktivasi admin. Silakan tunggu atau hubungi admin.')
                        ->withInput($request->only('username'));
                }

                // Password benar, simpan session
                session()->put('users_id', $data->id_users);
                session()->put('data_nama', $data->nama);
                session()->put('data_username', $data->username);
                session()->put('data_level', $data->level);

                session()->put('StatusLogin', 'SudahLogin');
                // AUTO KUNJUNGAN USER
                if ($data->level === 'user') {

                    $tanggal = date('Y-m-d');
                    $waktu   = date('H:i:s');

                    $sudah = modelpengunjung::where('email', $data->email)
                        ->where('tanggal_kunjungan', $tanggal)
                        ->exists();

                    if (!$sudah) {
                        modelpengunjung::create([
                            'nama'              => $data->nama,
                            'email'             => $data->email,
                            'tanggal_kunjungan' => $tanggal,
                            'waktu_kunjungan'   => $waktu
                        ]);

                        return redirect('/dashboard')->with(
                            'PesanStatus',
                            'Kunjungan hari ini berhasil dicatat otomatis ✅'
                        );
                    }
                }

                return redirect('/dashboard');
            } else {
                // Password salah
                return redirect('/login')
                    ->with('PesanStatus', 'Gagal Login: Password salah!')
                    ->withInput($request->only('username'));
            }
        } else {
            // Username tidak ditemukan
            return redirect('/login')
                ->with('PesanStatus', 'Gagal Login: Username tidak ditemukan!')
                ->withInput($request->only('username'));
        }
    }

    //function logout
    public function logout()
    {
        session()->forget('StatusLogin');
        return redirect('/login');
    }
}
