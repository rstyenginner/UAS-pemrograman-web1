@php
    Config::set('status_datatable', true);
@endphp

{{-- HEADER --}}
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><b>Data User</b></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data User</li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- CONTENT --}}
<section class="content">
    <div class="card shadow-sm">

        {{-- CARD HEADER --}}
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">
                <i class="fas fa-users"></i> Daftar Pengguna
            </h3>
            <a href="{{ route('tampilandata.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah User
            </a>
        </div>

        {{-- CARD BODY --}}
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
                            <th>ID User</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Level</th>
                            <th>Status</th>
                            <th width="20%">Action</th>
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
                url: "{{ url('/cari_data') }}",
                type: "GET"
            },
            language: {
                search: "Cari User:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ user",
                emptyTable: "Belum ada data user"
            }
        });
    });

    // konfirmasi hapus (AMAN, tidak auto submit)
    $(document).on('submit', '.form-hapusdata', function(e) {
        e.preventDefault();
        if (confirm('Yakin ingin menghapus user ini?')) {
            this.submit();
        }
    });
</script>
