@php
    Config::set('status_datatable', true);
    $level = Session::get('data_level');
    $isStaff = in_array($level, ['admin', 'petugas']);
@endphp

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><b>Data Kunjungan</b></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Kunjungan</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="card shadow-sm">

        {{-- HEADER --}}
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">
                <i class="fas fa-users"></i> Daftar Pengunjung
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
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Waktu Kunjungan</th>
                            @if ($isStaff)
                                <th width="12%">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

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
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ url('/cari_pengunjung') }}",
                type: "GET"
            },
            language: {
                search: "Cari Pengunjung:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ kunjungan",
                emptyTable: "Belum ada data kunjungan"
            }
        });
    });
</script>

<script>
    $(document).on('click', '.hapuspengunjung', function(e) {
        e.preventDefault();
        let url = $(this).attr('rel');
        if (confirm('Yakin ingin menghapus data kunjungan ini?')) {
            window.location.href = url;
        }
    });
</script>
