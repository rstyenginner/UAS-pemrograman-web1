@php
    Config::set('status_datatable', true);
@endphp

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><b>Riwayat Peminjaman</b></h1>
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

        {{-- HEADER --}}
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-history"></i> Daftar Peminjaman Buku
            </h3>
        </div>

        {{-- BODY --}}
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center" id="table">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th width="18%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjamans as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $p->nama_peminjam }}</td>
                                <td>{{ $p->buku->judul }}</td>
                                <td>{{ $p->tanggal_pinjam }}</td>
                                <td>
                                    @if ($p->status_kembali)
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @else
                                        <span class="badge badge-warning">Belum Kembali</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!$p->status_kembali)
                                        <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn btn-sm btn-primary"
                                                onclick="return confirm('Konfirmasi pengembalian buku?')">
                                                <i class="fas fa-undo"></i> Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <small>
                                            <strong>Tgl Kembali:</strong><br>
                                            {{ $p->tanggal_kembali }}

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
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

{{-- DATATABLE --}}
<script src="{{ url('adminlte/plugins/jquery/jquery.js') }}"></script>
<script src="{{ url('adminlte/plugins/datatables/jquery.dataTables.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            responsive: true,
            language: {
                search: "Cari Riwayat:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ peminjaman",
                emptyTable: "Belum ada data peminjaman"
            }
        });
    });
</script>
