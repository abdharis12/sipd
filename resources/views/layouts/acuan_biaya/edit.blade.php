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
                                        <label for="tingkat_jabatan_struktural">Tingkat Jabatan Struktural *</label>
                                        <select id="tingkat_jabatan_struktural" name="tingkat_jabatan_struktural" class="form-control @error('tingkat_jabatan_struktural') is-invalid @enderror" data-live-search="true">
                                            <option value="">-- Pilih Salah Satu --</option>
                                            <option value="C1" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'C1' ? 'selected' : '' }}>C1</option>
                                            <option value="C2" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'C2' ? 'selected' : '' }}>C2</option>
                                            <option value="C3" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'C3' ? 'selected' : '' }}>C3</option>
                                            <option value="Gol II" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Gol II' ? 'selected' : '' }}>Gol II</option>
                                            <option value="Gol III" {{ old('tingkat_jabatan_struktural', $acuan_biaya->tingkat_jabatan_struktural) == 'Gol III' ? 'selected' : '' }}>Gol III</option>
                                        </select>

                                        @error('tingkat_jabatan_struktural')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="biaya_harian">Biaya Harian *</label>
                                        <input type="text" id="biaya_harian" name="biaya_harian" class="dd form-control @error('biaya_harian') is-invalid @enderror" value="{{ old('biaya_harian', $acuan_biaya->biaya_harian) }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                                        @error('biaya_harian')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('acuan_biaya.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Simpan Data Biaya Harian" class="btn btn-primary" id="submitButton" onclick="disableButton()">
                                </div>
                            </form>
                        </div>
                    </div> <!-- /.card -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@endsection


<!-- Development with love by Abdul Haris -->