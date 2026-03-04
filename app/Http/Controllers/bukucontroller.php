<?php

namespace App\Http\Controllers;

use App\Models\modelbuku;
use Illuminate\Http\Request;

class bukucontroller extends Controller
{
    //function index(menampilkan buku)
    public function index()
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilanbuku.index') . view('dashboard.footer');
    }

    //function cari_buku
    public function cari_buku(request $request)
    {
        $tampilanbuku = modelbuku::orderBy('id', 'asc')
            ->get();

        $data = array();
        $no = $request->start;
        $no++;
        $row = array();
        foreach ($tampilanbuku as $varbuku) {
            $row = array();
            $row[] = $no++;
            $row[] = $varbuku['kode_buku'];
            $row[] = $varbuku['judul'];
            $row[] = $varbuku['pengarang'];
            $row[] = $varbuku['penerbit'];
            $row[] = $varbuku['tahun_terbit'];
            $row[] = $varbuku['kategori'];
            $row[] = $varbuku['stok'];
            $row[] = '
<form action="' . route('tampilanbuku.destroy', $varbuku->id) . '" 
      method="post" 
      class="form-hapusbuku" 
      style="display:inline-block;">
    <a class="btn btn-primary" href="/tampilanbuku/' . $varbuku['id'] . '/edit">
        <i class="fas fa-edit"></i>
    </a>
    <input type="hidden" name="_method" value="delete" />
    <input type="hidden" name="_token" value="' . csrf_token() . '">
    <button type="submit" class="btn btn-danger">
        <i class="fas fa-trash-alt"></i>
    </button>
</form>';

            $data[] = $row;
        }

        $output = array(
            "data" => $data,
        );
        echo json_encode($output);
    }

    //function cari_buku
    public function cari_buku_user(request $request)
    {
        $tampilanbuku = modelbuku::orderBy('kode_buku', 'asc')
            ->get();

        $data = array();
        $no = $request->start;
        $no++;
        $row = array();
        foreach ($tampilanbuku as $varbuku) {
            $row = array();
            $row[] = $no++;
            $row[] = $varbuku['kode_buku'];
            $row[] = $varbuku['judul'];
            $row[] = $varbuku['pengarang'];
            $row[] = $varbuku['penerbit'];
            $row[] = $varbuku['tahun_terbit'];
            $row[] = $varbuku['kategori'];
            $row[] = $varbuku['stok'];
            $data[] = $row;
        }

        $output = array(
            "data" => $data,
        );
        echo json_encode($output);
    }

    //function create(menampilkan tambah buku)
    public function create()
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilanbuku.create') . view('dashboard.footer');
    }

    //function store(menambahkan ke table)
    public function store(Request $request)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        //session create buku
        session()->put('value_judul', $request->judul);
        session()->put('value_pengarang', $request->pengarang);
        session()->put('value_penerbit', $request->penerbit);
        session()->put('value_tahun_terbit', $request->tahun_terbit);
        session()->put('value_kategori', $request->kategori);
        session()->put('value_stok', $request->stok);

        //validasi(validasi ke table)
        $request->validate([
            'kode_buku' => 'required',
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'kategori' => 'required',
            'stok' => 'required',
        ]);

        //forget session create buku
        session()->forget('value_judul');
        session()->forget('value_pengarang');
        session()->forget('value_penerbit');
        session()->forget('value_tahun_terbit');
        session()->forget('value_kategori');
        session()->forget('value_stok');

        modelbuku::create($request->post());

        return redirect()->route('tampilanbuku.index')->with('success', 'Data sudah berhasil disimpan.');
    }
    //function show(menampilkan buku)
    public function show(modelbuku $tampilanbuku)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilanbuku.show', compact('tampilanbuku')) . view('dashboard.footer');
    }

    //function edit(menampilkan edit buku)
    public function edit(modelbuku $tampilanbuku)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilanbuku.edit', compact('tampilanbuku')) . view('dashboard.footer');
    }

    //function update(function mengupdate buku)
    public function update(Request $request, modelbuku $tampilanbuku)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        //validasi(validasi update ke table)
        $request->validate([
            'kode_buku' => 'required',
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'kategori' => 'required',
            'stok' => 'required',
        ]);
        $tampilanbuku->fill($request->post())->save();
        return redirect()->route('tampilanbuku.index')->with('success', 'Data sudah berhasil diubah.');
    }

    //function destroy(function menghapus buku)
    public function destroy(modelbuku $tampilanbuku)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        $tampilanbuku->delete();
        return redirect()->route('tampilanbuku.index')->with('success', 'Data sudah berhasil Dihapus.');
    }
}
