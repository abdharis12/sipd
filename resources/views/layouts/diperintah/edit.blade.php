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

          <form action="{{ route('sppd.diperintah.update', [$sppd->id, $diperintah->id]) }}" method="post">
            @method('PUT')
            @csrf
          <div class="card-body">

            <div class="form-group select_box">
                <label for="nama_diperintah">Pegawai yang Diperintah *</label>
                <select data-live-search="true" id="nama_diperintah" name="nama_diperintah" class="form-control @error('nama_diperintah') is-invalid @enderror">

                  @foreach ($pegawai as $item)
                      <option value="{{ $item->nama }}" data-nip="{{ $item->nip }}" data-jabatan="{{ $item->jab_nama_jabatan }}" {{ old('nama_diperintah', $diperintah->nama_diperintah) == $item->nama ? 'selected' : null }}>
                        {{ $item->nama }}
                      </option>
                  @endforeach
                </select>
                @error('nama_diperintah')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">NIP</label>

                <input name="nip_diperintah" id="nip_diperintah" class="form-control form-control-lg input" value="{{ old('nip_diperintah', $diperintah->nip_diperintah) }}" type="text" readonly> <!-- Tambahkan atribut readonly -->
            </div>

            <div class="form-group">
                <label class="form-label">Jabatan</label>
                <input name="jabatan_diperintah" id="jabatan_diperintah" class="form-control form-control-lg input" value="{{ old('jabatan_diperintah', $diperintah->jabatan_diperintah) }}" type="text" readonly> <!-- Tambahkan atribut readonly -->
            </div>

              <div class="form-group justify-content-between">
                <a href="{{ route('sppd.diperintah.index', $sppd) }}" class="btn btn-secondary">Kembali</a>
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
