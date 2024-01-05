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
  <section class="content d-flex justify-content-center">
    <div >
    <div class="row ml-3">
      <div class="col-12 mt-5">
        <div class="card card-primary" style="width: 80rem;">
          <div class="card-header c-header">
            <h3 class="card-title">{{ $tittle }}</h3>
          </div>

          <form action="{{ route('sppd.diperintah.store', $sppd->id) }}" method="post">
            @csrf
          <div class="card-body">

            <div class="row p-2">
                <div class="form-group col-md-6 select_box">
                  <label for="nama_diperintah">Pegawai yang Diperintah *</label>

                  <select data-live-search="true" id="nama_diperintah" name="nama_diperintah" class="form-control @error('nama_diperintah') is-invalid @enderror">
                    <option>-- Pilih Salah Satu --</option>
                    @foreach ($pegawai as $item)
                        <option value="{{ $item->nama }}" data-nip="{{ $item->nip }}" data-jabatan="{{ $item->jab_nama_jabatan }}" data-pangkat="{{ $item->pangkat_gol }}" {{ old('nama_diperintah') == $item->nama ? 'selected' : null }}>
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

                <div class="form-group col-md-6 ">
                    <label class="form-label">NIP</label>
                    <input name="nip_diperintah" id="nip_diperintah" class="form-control form-control-md input @error('nip_diperintah') is-invalid @enderror" type="text" readonly>

                    @error('nip_diperintah')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                @enderror
                </div>
            </div>

            <div class="row p-2">
                <div class="form-group col-md-6 ">
                    <label class="form-label">Jabatan</label>
                    <input name="jabatan_diperintah" id="jabatan_diperintah" class="form-control form-control-md input @error('jabatan_diperintah') is-invalid @enderror" type="text" readonly>

                    @error('jabatan_diperintah')
                        <div class="invalid-feedback">
                        {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group col-md-6 ">
                    <label class="form-label">Pangkat/Golongan</label>
                    <input name="pangkat_gol_diperintah" id="pangkat_gol_diperintah" class="form-control form-control-md input @error('pangkat_gol_diperintah') is-invalid @enderror" type="text" readonly>

                    @error('pangkat_gol_diperintah')
                        <div class="invalid-feedback">
                        {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

          </div><!-- /.card-body -->
            <div class="card-footer d-flex justify-content-between">
                <div class="form-group w-100">
                    <a href="{{ route('sppd.diperintah.index', $sppd->id) }}" class="btn btn-secondary">Kembali</a>
                    <input type="submit" value="Simpan Data" class="btn btn-primary">
                </div>
            </div>
          </form>

        </div>  <!-- /.card -->
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container -->
  </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@endsection

<!-- Development with love by Abdul Haris -->

