<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\modelpengunjung;

class pengunjungcontroller extends Controller
{
    public function indexadmin(Request $request)
    {
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        if (Session::get('data_level') != 'admin') {
            abort(403);
        }

        // tanggal filter (default hari ini)
        $tanggal = $request->get('tanggal', date('Y-m-d'));

        // data grafik kunjungan per hari
        $kunjungan = modelpengunjung::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('count(*) as total')
        )
            ->whereDate('created_at', $tanggal)
            ->groupBy('tanggal')
            ->get();

        $labels = $kunjungan->pluck('tanggal');
        $data = $kunjungan->pluck('total');

        return view('dashboard.header')
            . view('dashboard.index', compact('labels', 'data', 'tanggal'))
            . view('dashboard.footer');
    }

    //function index(menampilkan pengunjung)
    public function index()
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilankunjungan.index') . view('dashboard.footer');
    }

    //function cari_pengunjung
    public function cari_pengunjung(request $request)
    {
        $tampilankunjungan = modelpengunjung::orderBy('id', 'asc')
            ->get();

        $data = array();
        $no = $request->start;
        $no++;
        $row = array();
        foreach ($tampilankunjungan as $varpengunjung) {
            $row = array();
            $row[] = $no++;
            $row[] = $varpengunjung['nama'];
            $row[] = $varpengunjung['email'];
            $row[] = $varpengunjung['tanggal_kunjungan'];
            $row[] = $varpengunjung['waktu_kunjungan'];
            $row[] = '<form action="' . route('tampilankunjungan.destroy', $varpengunjung->id) . '" method="post">
                        <a class="btn btn-primary" href="/tampilankunjungan/' . $varpengunjung['id'] . '/edit"><i class="fas fa-edit"></i> </a>
                        <input type="hidden" name="_method" value="delete" />
                        <input type="hidden" name="_token" value="' . csrf_token() . '">
                        <button type="submit" class="btn btn-danger hapuspengunjung"><i class="fas fa-trash-alt"></i></button>
                    </form>';
            $data[] = $row;
        }

        $output = array(
            "data" => $data,
        );
        echo json_encode($output);
    }

    //function create(menampilkan tambah pengunjung)
    public function create()
{
    if (session()->get('StatusLogin') != 'SudahLogin') {
        return redirect('/login');
    }

    // USER tidak boleh input manual
    if (Session::get('data_level') === 'user') {
        return redirect('/dashboard')->with('PesanStatus', 'Kunjungan dicatat otomatis saat login ✅');
    }

    // lanjut create untuk admin/petugas
    return view('dashboard.header')
        .view('tampilankunjungan.create')
        .view('dashboard.footer');
}

    //function store(menambahkan ke table)
    public function store(Request $request)
{
    if (session()->get('StatusLogin') != 'SudahLogin') {
        return redirect('/login');
    }

    // USER tidak boleh input manual
    if (Session::get('data_level') === 'user') {
        return redirect('/dashboard')->with('PesanStatus', 'Kunjungan dicatat otomatis saat login ✅');
    }

        //forget session create pengunjung
        session()->forget('value_nama');
        session()->forget('value_email');
        session()->forget('value_tanggal_pengunjung');
        session()->forget('value_waktu_pengunjung');

        modelpengunjung::create($request->post());

        return redirect()->route('tampilankunjungan.index')->with('success', 'pengunjung sudah berhasil disimpan.');
    }
    //function show(menampilkan pengunjung)
    public function show(modelpengunjung $tampilankunjungan)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilankunjungan.show', compact('tampilankunjungan')) . view('dashboard.footer');
    }

    //function edit(menampilkan edit pengunjung)
    public function edit(modelpengunjung $tampilankunjungan)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilankunjungan.edit', compact('tampilankunjungan')) . view('dashboard.footer');
    }

    //function update(function mengupdate pengunjung)
    public function update(Request $request, modelpengunjung $tampilankunjungan)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        //validasi(validasi update ke table)
        $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'tanggal_kunjungan' => 'required',
            'waktu_kunjungan' => 'required',
        ]);
        $tampilankunjungan->fill($request->post())->save();
        return redirect()->route('tampilankunjungan.index')->with('success', 'pengunjung sudah berhasil diubah.');
    }

    //function destroy(function menghapus kunjungan)
    public function destroy(modelpengunjung $tampilankunjungan)
    {
        //Session untuk validasi login kunjungan
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        $tampilankunjungan->delete();
        return redirect()->route('tampilankunjungan.index')->with('success', 'pengunjung sudah berhasil Dihapus.');
    }
}
