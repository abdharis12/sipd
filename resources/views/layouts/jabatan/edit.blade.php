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
                      <option>{{ old ('level', $jab->level) }}</option>
                      <option>Level 1 (Kaban)</option>
                      <option>Level 2 (Sekretaris)</option>
                      <option>Level 3 (Kabid)</option>
                      <option>Level 4 (Kasubid)</option>
                      <option>Level 5 (Staf)</option>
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
                    <option>{{ old ('atasan', $jab->atasan) }}</option>
                    <option>Kepala Badan Pendapatan Daerah</option>
                    <option>Sekretaris</option>
                    <option>Kepala Bidang Pengendalian & Operasional</option>
                    <option>Kepala Bidang Pendataan dan Pendaftaran</option>
                    <option>Kepala Bidang Penilaian, Perhitungan dan Penetapan</option>
                    <option>Kepala Bidang Penagihan</option>
                    <option>Kepala Subbagian Umum</option>
                    <option>Kepala Subbagian Perencanaan, Evaluasi, Pelaporan dan Keuangan</option>
                    <option>Kepala Subbidang Pengendalian & Operasional I</option>
                    <option>Kepala Subbidang Pengendalian & Operasional II</option>
                    <option>Kepala Subbidang Pengendalian & Operasional III</option>
                    <option>Kepala Subbidang Pendataan dan Pendaftaran I</option>
                    <option>Kepala Subbidang Pendataan dan Pendaftaran II</option>
                    <option>Kepala Subbidang Pendataan dan Pendaftaran III</option>
                    <option>Kepala Subbidang Penilaian, Perhitungan dan Penetapan I</option>
                    <option>Kepala Subbidang Penilaian, Perhitungan dan Penetapan II</option>
                    <option>Kepala Subbidang Penilaian, Perhitungan dan Penetapan III</option>
                    <option>Kepala Daerah</option>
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
        </div>  <!-- /.card -->
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container -->
  </section><!-- /.content -->
</div><!-- /.content-wrapper -->
</form>
@endsection


<!-- Development with love by Abdul Haris -->