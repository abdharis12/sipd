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
                        <div class="card-body">
                            <form action="{{ route('acuan_biaya.update', $acuan_biaya->id) }}" method="post">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group select_box">
                                        <label for="gol_perjalanan_dinas">Golongan Perjalanan Dinas *</label>
                                        <select id="tingkat_jabatan_struktural"
                                        name="tingkat_jabatan_struktural"
                                        class="form-control @error('tingkat_jabatan_struktural') is-invalid @enderror"
                                        data-live-search="true">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          <option value="Eselon I" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Eselon I' ? 'selected' : '' }}>Eselon I</option>
                                          <option value="Eselon II" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Eselon II' ? 'selected' : '' }}>Eselon II</option>
                                          <option value="Eselon III" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Eselon III' ? 'selected' : '' }}>Eselon III</option>
                                          <option value="Eselon IV" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Eselon IV' ? 'selected' : '' }}>Eselon IV</option>
                                          <option value="Gol III" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Gol III' ? 'selected' : '' }}>Gol III</option>
                                          <option value="Gol II" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Gol II' ? 'selected' : '' }}>Gol II</option>
                                      </select>

                                        @error('gol_perjalanan_dinas')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="biaya_penginapan">Biaya Penginapan *</label>
                                        <input type="text" id="biaya_penginapan" name="biaya_penginapan" class="dd form-control @error('biaya_penginapan') is-invalid @enderror" value="{{ old('biaya_penginapan', $acuan_biaya->biaya_penginapan) }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                                        @error('biaya_penginapan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('acuan_biaya.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Edit Data" class="btn btn-primary" id="submitButton" onclick="disableButton()">
                                </div>
                            </form>
                        </div>
                    </div>  <!-- /.card -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@endsection


<!-- Development with love by Abdul Haris -->


