<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><b>Website Perpustakaan</b></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Peminjaman Buku</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="fas fa-book-reader"></i> Form Peminjaman Buku
            </h5>
        </div>

        <div class="card-body">

            {{-- Notifikasi --}}
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form class="row g-3" action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                {{-- Nama Peminjam --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold">
                        <i class="fas fa-user"></i> Nama Peminjam
                    </label>
                    <input type="text" name="nama_peminjam" class="form-control"
                        value="{{ Session::get('data_nama') }}" readonly>
                    @error('nama_peminjam')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Pilih Buku --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold">
                        <i class="fas fa-book"></i> Pilih Buku
                    </label>
                    <select name="kode_buku" class="form-control" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach ($bukus as $varbuku)
                            <option value="{{ $varbuku->id }}" {{ $varbuku->stok <= 0 ? 'disabled' : '' }}>
                                {{ $varbuku->judul }}
                                (Stok: {{ $varbuku->stok }})
                                {{ $varbuku->stok <= 0 ? ' - HABIS' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('kode_buku')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Info --}}
                <div class="col-12">
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle"></i>
                        Pastikan buku tersedia sebelum melakukan peminjaman.
                        Peminjaman dicatat otomatis pada hari ini.
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-cart-plus"></i> Pinjam Buku
                    </button>
                </div>

            </form>
        </div>

        <div class="card-footer text-muted text-center">
            <small>
                <i class="fas fa-clock"></i>
                Data peminjaman akan tercatat otomatis
            </small>
        </div>

    </div>
</section>
