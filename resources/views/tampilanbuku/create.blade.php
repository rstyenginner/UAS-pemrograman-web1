<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><b>Website Perpustakaan</b></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Tambah Buku</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-book"></i> Tambah Buku
            </h5>
            <a href="{{ route('tampilanbuku.index') }}" class="btn btn-dark btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body">

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form class="row g-3" action="{{ route('tampilanbuku.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="col-md-6">
                    <label class="form-label fw-bold">Kode Buku</label>
                    <input type="text" name="kode_buku" class="form-control" placeholder="Masukkan Kode Buku"
                        value="{{ Session::get('value_kode_buku') }}">
                    {{ Session::forget('value_kode_buku') }}
                    @error('kode_buku')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan Judul Buku"
                        value="{{ Session::get('value_judul') }}">
                    {{ Session::forget('value_judul') }}
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" placeholder="Masukkan Pengarang"
                        value="{{ Session::get('value_pengarang') }}">
                    {{ Session::forget('value_pengarang') }}
                    @error('pengarang')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" placeholder="Masukkan Penerbit"
                        value="{{ Session::get('value_penerbit') }}">
                    {{ Session::forget('value_penerbit') }}
                    @error('penerbit')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Tahun Terbit</label>
                    <input type="text" name="tahun_terbit" class="form-control" placeholder="Contoh: 2024"
                        value="{{ Session::get('value_tahun_terbit') }}">
                    {{ Session::forget('value_tahun_terbit') }}
                    @error('tahun_terbit')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Kategori</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Masukkan Kategori"
                        value="{{ Session::get('value_kategori') }}">
                    {{ Session::forget('value_kategori') }}
                    @error('kategori')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Stok</label>
                    <input type="number" name="stok" class="form-control" placeholder="Masukkan Stok"
                        value="{{ Session::get('value_stok') }}">
                    {{ Session::forget('value_stok') }}
                    @error('stok')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save"></i> Simpan Buku
                    </button>
                </div>

            </form>
        </div>
    </div>
</section>
