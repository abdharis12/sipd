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
                            <h3 class="card-title">Edit Data Jabatan</h3>

                        </div>

                        <form action="{{ route('jabatan.update', $jab->id) }}" method="post">
                            @method('PUT')
                            @csrf
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="nama_jabatan">Nama Jabatan *</label>
                                    <input type="text" id="nama_jabatan" name="nama_jabatan" class="form-control @error('nama_jabatan') is-invalid @enderror" value="{{ old ('nama_jabatan', $jab->nama_jabatan) }}" autofocus>
                                    @error('nama_jabatan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="kode_jabatan">Kode Jabatan *</label>
                                    <input type="text" id="kode_jabatan" name="kode_jabatan" class="form-control @error('kode_jabatan') is-invalid @enderror" value="{{ old ('kode_jabatan', $jab->kode_jabatan) }}">
                                    @error('kode_jabatan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="level">Levels</label>
                                    <select id="level" name="level" class="form-control @error('level') is-invalid @enderror">
                                        <option value="Level 1 (Kaban)" {{ old ('level', $jab->level) == 'Level 1 (Kaban)' ? 'selected' : '' }}>Level 1 (Kaban)</option>
                                        <option value="Level 2 (Sekretaris)" {{ old ('level', $jab->level) == 'Level 2 (Sekretaris)' ? 'selected' : '' }}">Level 2 (Sekretaris)</option>
                                        <option value="Level 3 (Kabid)" {{ old ('level', $jab->level) == 'Level 3 (Kabid)' ? 'selected' : '' }}">Level 3 (Kabid)</option>
                                        <option value="Level 4 (Kasubid)" {{ old ('level', $jab->level) == 'Level 4 (Kasubid)' ? 'selected' : '' }}">Level 4 (Kasubid)</option>
                                        <option value="Level 5 (Staf)" {{ old ('level', $jab->level) == 'Level 5 (Staf)' ? 'selected' : '' }}">Level 5 (Staf)</option>
                                    </select>
                                    @error('level')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="atasan">Atasan</label>
                                    <select id="atasan" name="atasan" class="form-control @error('atasan') is-invalid @enderror">
                                        <option value="Kepala Badan Pendapatan Daerah" {{ old ('atasan', $jab->atasan) == 'Kepala Badan Pendapatan Daerah' ? 'selected' : '' }}>Kepala Badan Pendapatan Daerah</option>
                                        <option value="Sekretaris" {{ old ('atasan', $jab->atasan) == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                        <option value="Kepala Bidang Pengendalian & Operasional" {{ old ('atasan', $jab->atasan) == 'Kepala Bidang Pengendalian & Operasional' ? 'selected' : '' }}>Kepala Bidang Pengendalian & Operasional</option>
                                        <option value="Kepala Bidang Pendataan dan Pendaftaran" {{ old ('atasan', $jab->atasan) == 'Kepala Bidang Pendataan dan Pendaftaran' ? 'selected' : '' }}>Kepala Bidang Pendataan dan Pendaftaran</option>
                                        <option value="Kepala Bidang Penilaian, Perhitungan dan Penetapan" {{ old ('atasan', $jab->atasan) == 'Kepala Bidang Penilaian, Perhitungan dan Penetapan' ? 'selected' : '' }}>Kepala Bidang Penilaian, Perhitungan dan Penetapan</option>
                                        <option value="Kepala Bidang Penagihan" {{ old ('atasan', $jab->atasan) == 'Kepala Bidang Penagihan' ? 'selected' : '' }}>Kepala Bidang Penagihan</option>
                                        <option value="Kepala Subbagian Umum" {{ old ('atasan', $jab->atasan) == 'Kepala Subbagian Umum' ? 'selected' : '' }}>>Kepala Subbagian Umum</option>
                                        <option value="Kepala Subbagian Perencanaan, Evaluasi, Pelaporan dan Keuangan" {{ old ('atasan', $jab->atasan) == 'Kepala Subbagian Perencanaan, Evaluasi, Pelaporan dan Keuangan' ? 'selected' : '' }}>Kepala Subbagian Perencanaan, Evaluasi, Pelaporan dan Keuangan</option>
                                        <option value="Kepala Subbidang Pengendalian & Operasional I" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Pengendalian & Operasional I' ? 'selected' : '' }}>>Kepala Subbidang Pengendalian & Operasional I</option>
                                        <option value="Kepala Subbidang Pengendalian & Operasional II" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Pengendalian & Operasional II' ? 'selected' : '' }}>Kepala Subbidang Pengendalian & Operasional II</option>
                                        <option value="Kepala Subbidang Pengendalian & Operasional III" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Pengendalian & Operasional III' ? 'selected' : '' }}>Kepala Subbidang Pengendalian & Operasional III</option>
                                        <option value="Kepala Subbidang Pendataan dan Pendaftaran I" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Pendataan dan Pendaftaran I' ? 'selected' : '' }}>Kepala Subbidang Pendataan dan Pendaftaran I</option>
                                        <option value="Kepala Subbidang Pendataan dan Pendaftaran II" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Pendataan dan Pendaftaran II' ? 'selected' : '' }}>Kepala Subbidang Pendataan dan Pendaftaran II</option>
                                        <option value="Kepala Subbidang Pendataan dan Pendaftaran III" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Pendataan dan Pendaftaran III' ? 'selected' : '' }}>Kepala Subbidang Pendataan dan Pendaftaran III</option>
                                        <option value="Kepala Subbidang Penilaian, Perhitungan dan Penetapan I" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Penilaian, Perhitungan dan Penetapan I' ? 'selected' : '' }}>Kepala Subbidang Penilaian, Perhitungan dan Penetapan I</option>
                                        <option value="Kepala Subbidang Penilaian, Perhitungan dan Penetapan II" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Penilaian, Perhitungan dan Penetapan II' ? 'selected' : '' }}>Kepala Subbidang Penilaian, Perhitungan dan Penetapan II</option>
                                        <option value="Kepala Subbidang Penilaian, Perhitungan dan Penetapan III" {{ old ('atasan', $jab->atasan) == 'Kepala Subbidang Penilaian, Perhitungan dan Penetapan III' ? 'selected' : '' }}>Kepala Subbidang Penilaian, Perhitungan dan Penetapan III</option>
                                        <option value="Kepala Daerah" {{ old ('atasan', $jab->atasan) == 'Kepala Daerah' ? 'selected' : '' }}>Kepala Daerah</option>
                                    </select>
                                    @error('atasan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group justify-content-between">
                                    <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">Kembali</a>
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
