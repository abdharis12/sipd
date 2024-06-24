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
                            <h3 class="card-title">Edit Data Kegiatan</h3>
                        </div>

                        <form action="{{ route('kegiatan.update', $dataKegiatan->id) }}" method="post">
                            @method('PUT')
                            @csrf
                            <div class="card-body row g-3">

                                <div class="form-group col-md-12">
                                    <label for="kode_rek">Kode Rekening Kegiatan *</label>
                                    <input type="text" id="kode_rek" name="kode_rek" class="form-control @error('kode_rek') is-invalid @enderror" value="{{ old ('kode_rek', $dataKegiatan->kode_rek) }}" autofocus>
                                    @error('kode_rek')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="nama_kegiatan">Nama Kegiatan *</label>
                                    <input type="text" id="nama_kegiatan" name="nama_kegiatan" class="form-control @error('nama_kegiatan') is-invalid @enderror" value="{{ old ('nama_kegiatan', $dataKegiatan->nama_kegiatan) }}">
                                    @error('nama_kegiatan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="pegawai_nama">Nama PPTK *</label>

                                    <select id="pegawai_nama" name="pegawai_nama" class="form-control @error('pegawai_nama') is-invalid @enderror">
                                        <option value="">-- Pilih Salah Satu --</option>
                                        @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->nama }}" {{ old('pegawai_nama', $dataKegiatan->pegawai_nama) == $pegawai->nama ? 'selected' : null }}>
                                            {{ $pegawai->nama}}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('pegawai_nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="pegawai_jab_nama_jabatan">Jabatan PPTK *</label>

                                    <select id="pegawai_jab_nama_jabatan" name="pegawai_jab_nama_jabatan" class="form-control @error('pegawai_jab_nama_jabatan') is-invalid @enderror">
                                        <option value="">-- Pilih Salah Satu --</option>
                                        @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->jab_nama_jabatan }}" {{ old('pegawai_jab_nama_jabatan', $dataKegiatan->pegawai_jab_nama_jabatan) == $pegawai->jab_nama_jabatan ? 'selected' : null }}>
                                            {{ $pegawai->jab_nama_jabatan }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('pegawai_jab_nama_jabatan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="ben_pegawai_nama">Nama Bendahara *</label>
                                    <select id="ben_pegawai_nama" name="ben_pegawai_nama" class="form-control @error('ben_pegawai_nama') is-invalid @enderror">
                                        <option value="">-- Pilih Salah Satu --</option>
                                        @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->nama }}" {{ old('ben_pegawai_nama', $dataKegiatan->ben_pegawai_nama) == $pegawai->nama ? 'selected' : null }}>
                                            {{ $pegawai->nama}}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('ben_pegawai_nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="ben_pegawai_jab_nama_jabatan">Jabatan *</label>
                                    <select id="ben_pegawai_jab_nama_jabatan" name="ben_pegawai_jab_nama_jabatan" class="form-control @error('ben_pegawai_jab_nama_jabatan') is-invalid @enderror">
                                        <option value="">-- Pilih Salah Satu --</option>
                                        @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->jab_nama_jabatan}}" {{ old('ben_pegawai_jab_nama_jabatan', $dataKegiatan->ben_pegawai_jab_nama_jabatan) == $pegawai->jab_nama_jabatan ? 'selected' : null }}>
                                            {{ $pegawai->jab_nama_jabatan }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('ben_pegawai_jab_nama_jabatan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="jumlah">Jumlah</label>

                                    <input type="text" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old ('jumlah', $dataKegiatan->jumlah) }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">

                                    @error('jumlah')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="ket">Keterangan</label>
                                    <input type="hidden" id="ket" name="ket" class="form-control @error('ket') is-invalid @enderror" value="{{ old ('ket', $dataKegiatan->ket) }}">
                                    @error('ket')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group justify-content-between">
                                    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Simpan Data" class="btn btn-primary">
                                </div>

                            </div><!-- /.card-body -->
                    </div> <!-- /.card -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
</form>
@endsection


<!-- Development with love by Abdul Haris -->