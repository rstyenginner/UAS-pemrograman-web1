<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\modelbuku;
use App\Models\modelpeminjaman;
use Illuminate\Support\Facades\Session;


class peminjamancontroller extends Controller
{
    //function index(function menampilkan tampilan peminjaman)
    public function index()
    {
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        // USER HANYA LIHAT DATA SENDIRI
        $peminjamans = modelpeminjaman::with('buku')
            ->where('nama_peminjam', Session::get('data_nama'))
            ->get();

        return view('dashboard.header')
            . view('peminjaman.index', compact('peminjamans'))
            . view('dashboard.footer');
    }

    //function index(function menampilkan tampilan menambahkan peminjaman)
    public function create()
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        $bukus = modelbuku::all();
        return view('dashboard.header') . view('peminjaman.create', compact('bukus')) . view('dashboard.footer');
    }

    //function store(menambahkan ke table)
    public function store(Request $request)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        //validasi(validasi ke table)
        $request->validate([
            'nama_peminjam' => 'required|string|max:100',
            'kode_buku' => 'required|exists:bukus,id',
        ]);

        $buku = modelbuku::findOrFail($request->kode_buku);
        // Cegah peminjam meminjam buku yang sama jika belum dikembalikan
        $cek = modelpeminjaman::where('nama_peminjam', $request->nama_peminjam)
            ->where('kode_buku', $request->kode_buku)
            ->where('status_kembali', false)
            ->first();

        if ($cek) {
            return back()->with('error', 'Kamu masih meminjam buku ini dan belum dikembalikan.');
        }


        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        // Kurangi stok
        $buku->decrement('stok');

        // Simpan peminjaman
        modelpeminjaman::create([
            'nama_peminjam' => $request->nama_peminjam,
            'kode_buku' => $request->kode_buku,
            'tanggal_pinjam' => now(),
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil.');
    }

    //function kembalikan(mengembalikkan buku)
    public function kembalikan($id)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        $peminjaman = modelpeminjaman::findOrFail($id);

        // Cek jika belum dikembalikan
        if (!$peminjaman->status_kembali) {
            $peminjaman->update([
                'status_kembali' => true,
                'tanggal_kembali' => now(),
            ]);

            // Tambah stok buku kembali
            $peminjaman->buku->increment('stok');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan.');
    }

    public function all()
    {
        // VALIDASI LOGIN
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        // VALIDASI ROLE (ADMIN & PETUGAS BOLEH)
        if (!in_array(Session::get('data_level'), ['admin', 'petugas'])) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini');
        }

        // AMBIL SEMUA PEMINJAMAN + RELASI BUKU
        $peminjamans = modelpeminjaman::with('buku')->get();

        return view('dashboard.header')
            . view('peminjaman.riwayat_admin', compact('peminjamans'))
            . view('dashboard.footer');
    }
}
