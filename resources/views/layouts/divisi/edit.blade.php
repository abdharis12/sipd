@extends('main')

@section('main-content')

  <!-- Navbar -->
    @include('partials.navbar')
  <!-- /.navbar -->

  <!-- Main Sidebar -->
    @include('partials.sidebar')
  <!--/.Main Sidebar -->

 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
  <!-- Content Header (Page header) -->

  <!-- Main content -->
  <section class="content">
    <div class="container">
    <div class="row">
      <div class="col-12 mt-5">
        <div class="card card-primary">
          <div class="card-header c-header">
            <h3 class="card-title">{{ $tittle }}</h3>
          </div>

          <form action="{{ route('divisi.update', $div->id) }}" method="post">
            @method('PUT')
            @csrf
          <div class="card-body">

            <div class="form-group">
              <label for="nama_bidang">Nama Divisi *</label>
              <input type="text" id="nama_bidang" name="nama_bidang" class="form-control @error('nama_bidang') is-invalid @enderror" value="{{ old ('nama_bidang', $div->nama_bidang) }}">
              @error('nama_bidang')
                <div class="invalid-feedback">
                   {{ $message }}
                </div>
              @enderror
            </div>

            <div class="form-group">
              <label for="kode_bidang">Kode Divisi *</label>
              <input type="text" id="kode_bidang" name="kode_bidang" class="form-control @error('kode_bidang') is-invalid @enderror" value="{{ old ('kode_bidang', $div->kode_bidang) }}">
              @error('kode_bidang')
              <div class="invalid-feedback">
                 {{ $message }}
              </div>
              @enderror
            </div>

              <div class="form-group justify-content-between">
                <a href="{{ route('divisi.index') }}" class="btn btn-secondary">Kembali</a>
                <input type="submit" value="Simpan Data" class="btn btn-primary">
              </div>

          </div><!-- /.card-body -->
          </form>

        </div>  <!-- /.card -->
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container -->
  </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@endsection


<!-- Development with love by Abdul Haris -->
