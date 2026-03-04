@php
    Config::set('status_datatable', true);
@endphp

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><b>Data Buku</b></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Buku</li>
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
                <i class="fas fa-book"></i> Daftar Buku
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
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            @if (Session::get('data_level') === 'admin')
                                <th width="15%">Action</th>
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
                url: "{{ url('/cari_buku') }}",
                type: "GET"
            },
            language: {
                search: "Cari Buku:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ buku",
                emptyTable: "Belum ada data buku"
            }
        });
    });
</script>

<script>
    $(document).on('submit', '.form-hapusbuku', function(e) {
        e.preventDefault();
        if (confirm('Yakin ingin menghapus buku ini?')) {
            this.submit();
        }
    });
</script>
