<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><b>Website Perpustakaan</b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
              <li class="breadcrumb-item active">Ubah Pengunjung</li>
            </ol>
          </div>
        </div>
      </div>
      <!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

                    <!-- Default box -->
                    <div class="card">
                        <div class="card-header">
                            <div class="col-5">
                                <a class="btn btn-primary" href="{{ route('tampilankunjungan.index') }}">Kembali</i></a>
                            </div>
                        </div>
                    <div class="card-body">
                    @if(session('status'))
                        <div class="alert alert-success mb-1 mt-1">
                        {{ session('status') }}
                        </div>
                    @endif
        <form class="row g-3" action="{{ route('tampilankunjungan.update',$tampilankunjungan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="col-md-6">
                    <label for="nama" class="form-label">Nama :</label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukan Nama" 
                            value="{{$tampilankunjungan->nama}}">
                    @error('nama')
                        <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email:</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Masukan Email" 
                        value="{{$tampilankunjungan->email}}">
                    @error('email')
                        <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan:</label>
                        <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-control" value="{{$tampilankunjungan->tanggal_kunjungan}}">
                    @error('tanggal_kunjungan')
                        <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="waktu_kunjungan" class="form-label">Waktu Kunjungan:</label>
                        <input type="time" id="waktu_kunjungan" name="waktu_kunjungan" class="form-control" value="{{$tampilankunjungan->waktu_kunjungan}}">
                    @error('waktu_kunjungan')
                        <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
        </form>
    </div>
    <!-- /.card-body -->
    </div>
    <!-- /.card -->
    </section>
    <!-- /.content -->