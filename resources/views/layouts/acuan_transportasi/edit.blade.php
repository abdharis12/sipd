@extends('main')
@section('main-content')
@include('partials.navbar')
@include('partials.sidebar')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content">
    <div class="container">
    <div class="row">
      <div class="col-12 mt-5">
        <div class="card card-primary">
          <div class="card-header c-header">
            <h3 class="card-title">{{ $tittle }}</h3>

          </div>

          <form action="{{ route('acuan_transportasi.update', $transportasi->id) }}" method="post">
            @method('PUT')
            @csrf
            <div class="card-body">
                <div class="form-group select_box">
                  <label for="jenis_transportasi">Jenis Transportasi *</label>
                  <select id="jenis_transportasi"
                            name="jenis_transportasi"
                            class="form-control @error('jenis_transportasi') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        <option value="Transportasi Udara" {{ old('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Udara' ? 'selected' : '' }}>Transportasi Udara</option>
                        <option value="Transportasi Darat" {{ old('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Darat' ? 'selected' : '' }}>Transportasi Darat</option>
                        <option value="Transportasi Laut" {{ old('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Laut' ? 'selected' : '' }}>Transportasi Laut</option>
                        <option value="Transportasi Darat & Udara" {{ old('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Darat & Udara' ? 'selected' : '' }}>Transportasi Darat & Udara</option>
                        <option value="Transportasi Darat & Laut" {{ old('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Darat & Laut' ? 'selected' : '' }}>Transportasi Darat & Laut</option>
                  </select>

                  @error('jenis_transportasi')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group select_box">
                  <label for="nama_transportasi">Nama Transportasi *</label>
                  <select id="nama_transportasi"
                            name="nama_transportasi"
                            class="form-control @error('nama_transportasi') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        <option value="Pesawat" {{ old('nama_transportasi', $transportasi->nama_transportasi) == 'Pesawat' ? 'selected' : '' }}>Pesawat</option>
                        <option value="Kendaraan Dinas" {{ old('nama_transportasi', $transportasi->nama_transportasi) == 'Kendaraan Dinas' ? 'selected' : '' }}>Kendaraan Dinas</option>
                        <option value="Kapal" {{ old('nama_transportasi', $transportasi->nama_transportasi) == 'Kapal' ? 'selected' : '' }}>Kapal</option>
                        <option value="Travel & Pesawat" {{ old('nama_transportasi', $transportasi->nama_transportasi) == 'Travel & Pesawat' ? 'selected' : '' }}>Travel & Pesawat</option>
                        <option value="Travel & Kapal" {{ old('nama_transportasi', $transportasi->nama_transportasi) == 'Travel & Kapal' ? 'selected' : '' }}>Travel & Kapal</option>
                  </select>

                  @error('nama_transportasi')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="form-group select_box">
                  <label for="kota_tujuan">Provinsi / Kota Tujuan</label>
                  <select id="kota_tujuan"
                            name="kota_tujuan"
                            class="form-control @error('kota_tujuan') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        <option value="Bengkulu" {{ old('kota_tujuan', $transportasi->kota_tujuan) == 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                        <option value="Jakarta" {{ old('kota_tujuan', $transportasi->kota_tujuan) == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                        <option value="Lampung" {{ old('kota_tujuan', $transportasi->kota_tujuan) == 'Lampung' ? 'selected' : '' }}>Lampung</option>
                        <option value="Medan" {{ old('kota_tujuan', $transportasi->kota_tujuan) == 'Medan' ? 'selected' : '' }}>Medan</option>
                        <option value="Makasar" {{ old('kota_tujuan', $transportasi->kota_tujuan) == 'Makasar' ? 'selected' : '' }}>Makasar</option>
                        <option value="Palembang" {{ old('kota_tujuan', $transportasi->kota_tujuan) == 'Palembang' ? 'selected' : '' }}>Palembang</option>
                  </select>

                  @error('kota_tujuan')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="biaya_transportasi">Biaya Transportasi</label>
                  <input type="text" id="biaya_transportasi" name="biaya_transportasi" class="form-control @error('biaya_transportasi') is-invalid @enderror" value="{{ old ('biaya_transportasi', $transportasi->biaya_transportasi) }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                  @error('biaya_transportasi')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

            </div><!-- /.card-body -->
            <div class="form-group modal-footer justify-content-between">
                <a href="{{ route('acuan_transportasi.index') }}" class="btn btn-secondary">Kembali</a>
                <input type="submit" value="Ubah Data" class="btn btn-primary">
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
