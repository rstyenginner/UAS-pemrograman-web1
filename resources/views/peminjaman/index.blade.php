@php
    Config::set('status_datatable', true);
@endphp

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><b>Website Perpustakaan</b></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Riwayat Peminjaman</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="card shadow-sm">
        <div class="card-body">

            {{-- NOTIF --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- JIKA DATA KOSONG --}}
            @if ($peminjamans->count() == 0)
                <div class="alert alert-info text-center">
                    <h5><i class="fas fa-book-reader"></i></h5>
                    <p>Kamu belum memiliki riwayat peminjaman buku.</p>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mt-2">
                        <i class="fas fa-plus"></i> Pinjam Buku Sekarang
                    </a>
                </div>
            @else
                <table class="table table-bordered table-hover" id="table">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th width="200">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjamans as $p)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $p->nama_peminjam }}</td>
                                <td>{{ $p->buku->judul }}</td>
                                <td class="text-center">{{ $p->tanggal_pinjam }}</td>
                                <td class="text-center">
                                    @if ($p->status_kembali)
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @else
                                        <span class="badge badge-warning">Belum Kembali</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!$p->status_kembali)
                                        <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn btn-sm btn-primary"
                                                onclick="return confirm('Konfirmasi pengembalian buku?')">
                                                <i class="fas fa-undo"></i> Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <small>
                                            Tgl kembali: {{ $p->tanggal_kembali }}
                                        </small>

                                        @php
                                            $days = \Carbon\Carbon::parse($p->tanggal_pinjam)->diffInDays(
                                                $p->tanggal_kembali,
                                            );
                                        @endphp

                                        @if ($days > 7)
                                            <br>
                                            <span class="text-danger">
                                                Terlambat {{ $days - 7 }} hari
                                            </span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

        </div>
    </div>
</section>

{{-- SCRIPT --}}
<script src="{{ url('adminlte/plugins/jquery/jquery.js') }}"></script>
<script src="{{ url('adminlte/plugins/datatables/jquery.dataTables.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            responsive: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data"
            }
        });
    });
</script>
