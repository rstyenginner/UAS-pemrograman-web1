<?php

namespace App\Http\Controllers;
use App\Models\modeldata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class registercontroller extends Controller
{
    // function untuk menampilkan login
   public function index()
   {
       //Session untuk validasi login
       if(session()->get('StatusLogin')!='SudahLogin'){
           return view('/register');
       }else{
           return redirect('/login');
       }
   }

   public function store(Request $request)
    {
        $request->validate([
            'id_users' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'no_hp' => 'required',
            'username' => 'required',
            'password' => 'required',
            'level' => 'required',
        ]);


        modeldata::create([
            'id_users' => $request->id_users,
            'nama'     => $request->nama,
            'email'    => $request->email,
            'no_hp'    => $request->no_hp,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'level'    => $request->level,
            'is_active' => false,
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Akun kamu menunggu aktivasi admin sebelum bisa login.');
    }
}
