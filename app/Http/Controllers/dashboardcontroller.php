<?php

namespace App\Http\Controllers;

use App\Models\modeldata;
use App\Models\modelbuku;
use App\Models\modelpengunjung;
use App\Models\modelpeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class dashboardcontroller extends Controller
{
    public function indexadmin(Request $request)
    {
        // validasi login
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        // ================= DATA RINGKAS =================
        $jumlahadmin      = modeldata::where('level', 'admin')->count();
        $jumlahpetugas    = modeldata::where('level', 'petugas')->count();
        $jumlahuser       = modeldata::where('level', 'user')->count();
        $jumlahbuku       = modelbuku::count();
        $jumlahpengunjung = modelpengunjung::count();
        $jumlahpeminjam   = modelpeminjaman::count();

        // ================= GRAFIK KUNJUNGAN =================
        // tanggal filter (default hari ini)
        $tanggal = $request->get('tanggal', date('Y-m-d'));

        $grafik = modelpengunjung::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->whereDate('created_at', $tanggal)
            ->groupBy('tanggal')
            ->get();

        $labels = $grafik->pluck('tanggal');
        $dataGrafik = $grafik->pluck('total');

        return view('dashboard.header')
            .view('dashboard.dashboar', compact(
                'jumlahadmin',
                'jumlahpetugas',
                'jumlahuser',
                'jumlahbuku',
                'jumlahpengunjung',
                'jumlahpeminjam',
                'labels',
                'dataGrafik',
                'tanggal'
            ))
            .view('dashboard.footer');
    }
}
