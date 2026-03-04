@if (Session::get('data_level') === 'admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Admin</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

        {{-- HEADER --}}
        <div class="text-center mb-4">
            <h3>
                Hai, <b>{{ Session::get('data_nama') }}</b>
                <span class="badge bg-danger">ADMIN</span>
            </h3>
            <p class="text-muted mb-0">Ringkasan data sistem perpustakaan</p>
        </div>

        {{-- STAT USER --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $jumlahadmin }}</h3>
                        <p>Admin</p>
                    </div>
                    <div class="icon"><i class="fas fa-user-shield"></i></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $jumlahpetugas }}</h3>
                        <p>Petugas</p>
                    </div>
                    <div class="icon"><i class="fas fa-user-cog"></i></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ $jumlahuser }}</h3>
                        <p>User</p>
                    </div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>

        {{-- STAT OPERASIONAL --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $jumlahbuku }}</h3>
                        <p>Total Buku</p>
                    </div>
                    <div class="icon"><i class="fas fa-book"></i></div>
                    <a href="/tampilanbuku" class="small-box-footer">Lihat Data</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $jumlahpengunjung }}</h3>
                        <p>Kunjungan</p>
                    </div>
                    <div class="icon"><i class="fas fa-user-check"></i></div>
                    <a href="/tampilankunjungan" class="small-box-footer">Lihat Data</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $jumlahpeminjam }}</h3>
                        <p>Peminjaman</p>
                    </div>
                    <div class="icon"><i class="fas fa-book-reader"></i></div>
                    <a href="/peminjaman/all" class="small-box-footer">Lihat Data</a>
                </div>
            </div>
        </div>

        {{-- GRAFIK --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Grafik Kunjungan Harian
                </h3>
            </div>

            <div class="card-body">
                <form method="GET" class="row mb-3">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ $tanggal ?? date('Y-m-d') }}"
                            class="form-control">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                    </div>
                </form>

                <div style="height:350px">
                    <canvas id="grafikKunjungan"></canvas>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('grafikKunjungan'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels ?? []) !!},
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: {!! json_encode($dataGrafik ?? []) !!},
                    backgroundColor: 'rgba(54,162,235,0.6)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endif

@if (Session::get('data_level') === 'petugas')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Petugas</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

        {{-- GREETING --}}
        <div class="text-center mb-4">
            <h4>
                Selamat datang, <b>{{ Session::get('data_nama') }}</b>
                <span class="badge bg-info">PETUGAS</span>
            </h4>
            <p class="text-muted mb-0">Ringkasan aktivitas perpustakaan</p>
        </div>

        {{-- INFO BOX --}}
        <div class="row mb-4">

            <div class="col-md-4">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $jumlahbuku }}</h3>
                        <p>Total Buku</p>
                    </div>
                    <div class="icon"><i class="fas fa-book"></i></div>
                    <a href="/tampilanbuku" class="small-box-footer">
                        Lihat Buku <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $jumlahpengunjung }}</h3>
                        <p>Kunjungan</p>
                    </div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <a href="/tampilankunjungan" class="small-box-footer">
                        Lihat Kunjungan <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $jumlahpeminjam }}</h3>
                        <p>Peminjaman</p>
                    </div>
                    <div class="icon"><i class="fas fa-book-reader"></i></div>
                    <a href="/peminjaman/all" class="small-box-footer">
                        Lihat Peminjaman <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        </div>

        {{-- GRAFIK --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Grafik Kunjungan Harian
                </h3>
            </div>

            <div class="card-body">
                <form method="GET" action="/dashboard" class="row mb-3">
                    <div class="col-md-3">
                        <label>Pilih Tanggal</label>
                        <input type="date" name="tanggal" value="{{ $tanggal ?? date('Y-m-d') }}"
                            class="form-control">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                    </div>
                </form>

                <div style="height:350px;">
                    <canvas id="grafikKunjunganPetugas"></canvas>
                </div>
            </div>
        </div>

    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('grafikKunjunganPetugas'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels ?? []) !!},
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: {!! json_encode($dataGrafik ?? []) !!},
                    backgroundColor: 'rgba(40,167,69,0.6)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endif


@if (Session::get('data_level') === 'user')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Home</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h4 class="mb-1">
                    Hai, <b>{{ Session::get('data_nama') }}</b> 👋
                </h4>
                <p class="text-muted">
                    Selamat datang di sistem perpustakaan
                </p>
            </div>
        </div>

        <div class="row mt-3">

            {{-- DAFTAR BUKU --}}
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-info shadow">
                    <div class="inner">
                        <h3>{{ $jumlahbuku }}</h3>
                        <p>Daftar Buku</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <a href="/tampilanbuku" class="small-box-footer">
                        Lihat Buku <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            {{-- KUNJUNGAN --}}
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-success shadow">
                    <div class="inner">
                        <h3>✔</h3>
                        <p>Kunjungan Hari Ini</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="small-box-footer">
                        Tercatat Otomatis
                    </div>
                </div>
            </div>

            {{-- PINJAM BUKU --}}
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-warning shadow">
                    <div class="inner">
                        <h3>{{ $jumlahpeminjam }}</h3>
                        <p>Pinjaman Kamu</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <a href="/peminjaman" class="small-box-footer">
                        Lihat Riwayat <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>
@endif
