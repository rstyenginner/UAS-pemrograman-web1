<?php

namespace App\Http\Controllers;

use App\Models\modeldata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class datacontroller extends Controller
{
    //function index(menampilkan data)
    public function index()
    {
        //Session untuk validasi login
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilandata.index') . view('dashboard.footer');
    }

    //function cari_data
    public function cari_data(request $request)
    {
        $tampilandatum = modeldata::orderBy('id', 'asc')
            ->get();

        $data = array();
        $no = $request->start;
        $no++;
        $row = array();
        foreach ($tampilandatum as $vardataa) {
            $row = array();
            $row[] = $no++;
            $row[] = $vardataa['id_users'];
            $row[] = $vardataa['nama'];
            $row[] = $vardataa['email'];
            $row[] = $vardataa['level'];
            $row[] = ($vardataa['is_active'] ?? 0) ? 'Aktif' : 'Belum Aktif';
            $toggleLabel = ($vardataa['is_active'] ?? 0) ? 'Nonaktifkan' : 'Aktifkan';
            $toggleClass = ($vardataa['is_active'] ?? 0) ? 'btn-warning' : 'btn-success';

            $row[] =
                // TOGGLE AKTIF
                '<form action="' . route('tampilandata.toggleActive', $vardataa->id) . '" method="post" style="display:inline-block;margin-right:4px;">'
                . '<input type="hidden" name="_method" value="put" />'
                . '<input type="hidden" name="_token" value="' . csrf_token() . '" />'
                . '<button type="submit" class="btn ' . $toggleClass . '" '
                . 'onclick="return confirm(\'Yakin ingin ' . $toggleLabel . ' akun ini?\')">'
                . $toggleLabel
                . '</button>'
                . '</form>'

                // EDIT
                . '<a href="' . route('tampilandata.edit', $vardataa->id) . '" '
                . 'class="btn btn-primary" style="margin-right:4px;">'
                . '<i class="fas fa-edit"></i>'
                . '</a>'

                // HAPUS
                . '<form action="' . route('tampilandata.destroy', $vardataa->id) . '" method="post" style="display:inline-block;">'
                . '<input type="hidden" name="_method" value="delete" />'
                . '<input type="hidden" name="_token" value="' . csrf_token() . '" />'
                . '<button type="submit" class="btn btn-danger hapusdata" '
                . 'onclick="return confirm(\'Yakin ingin hapus data ini?\')">'
                . '<i class="fas fa-trash"></i>'
                . '</button>'
                . '</form>';
            $data[] = $row;
        }

        $output = array(
            "data" => $data,
        );
        echo json_encode($output);
    }

    //function create(menampilkan tambah data)
    public function create()
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilandata.create') . view('dashboard.footer');
    }

    //function store(menambahkan ke table)
    public function store(Request $request)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        //session create data
        session()->put('value_nama', $request->nama);
        session()->put('value_email', $request->email);
        session()->put('value_no_hp', $request->no_hp);
        session()->put('value_username', $request->username);
        session()->put('value_password', $request->password);
        session()->put('value_level', $request->level);

        //validasi(validasi ke table)
        $request->validate([
            'id_users' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'no_hp' => 'required',
            'username' => 'required',
            'password' => 'required',
            'level' => 'required',
        ]);

        //forget session create data
        session()->forget('value_nama');
        session()->forget('value_email');
        session()->forget('value_no_hp');
        session()->forget('value_username');
        session()->forget('value_password');
        session()->forget('value_level');

        // Ambil semua input kecuali password dulu
        $data = $request->except('password');
        // Checkbox is_active: jika tidak dicentang akan null
        $data['is_active'] = $request->has('is_active');

        // Hash password
        $data['password'] = Hash::make($request->password);

        // Simpan ke database
        modeldata::create($data);
        return redirect()->route('tampilandata.index')->with('success', 'Data sudah berhasil disimpan.');
    }
    //function show(menampilkan data)
    public function show(modeldata $tampilandatum)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilandata.show', compact('tampilandatum')) . view('dashboard.footer');
    }

    //function edit(menampilkan edit data)
    public function edit(modeldata $tampilandatum)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        return view('dashboard.header') . view('tampilandata.edit', compact('tampilandatum')) . view('dashboard.footer');
    }

    public function update(Request $request, modeldata $tampilandatum)
    {
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        $request->validate([
            'id_users' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'no_hp' => 'required',
            'username' => 'required',
            'level' => 'required',
        ]);

        $data = $request->except('password');

        // checkbox
        $data['is_active'] = $request->has('is_active');

        // 🔑 password hanya diupdate kalau diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $tampilandatum->update($data);

        return redirect()->route('tampilandata.index')
            ->with('success', 'Data user berhasil diupdate.');
    }




    // Toggle aktivasi user (aktif/nonaktif)
    public function toggleActive($id)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }

        $user = modeldata::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()->route('tampilandata.index')->with('success', 'Status aktivasi user berhasil diperbarui.');
    }

    //function destroy(function menghapus data)
    public function destroy(modeldata $tampilandatum)
    {
        //Session untuk validasi login 
        if (session()->get('StatusLogin') != 'SudahLogin') {
            return redirect('/login');
        }
        $tampilandatum->delete();
        return redirect()->route('tampilandata.index')->with('success', 'Data sudah berhasil Dihapus.');
    }
}
