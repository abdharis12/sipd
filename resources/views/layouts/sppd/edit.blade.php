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
            <h3 class="card-title">Edit Data Surat Perjalanan Dinas</h3>
          </div>

        <!-- Form for editing SPPD data -->
        <form action="{{ route('sppd.update', $var_sppd->id) }}" method="post">
          @method('PUT')
          @csrf
            <div class="card-body">

                <div class="form-group">
                  <label for="divisi_id">Nomor SPPD *</label>

                  <input
                        value="{{ old ('full_no_sppd', $var_sppd->full_no_sppd) }}"
                        type="text"
                        id="divisi_id"
                        name="divisi_id"
                        class="form-control @error('divisi_id') is-invalid @enderror" disabled>

                  @error('divisi_id')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group">
                    <label for="memerintah_pegawai_nama">Pejabat Pemberi Perintah *</label>
                    <select id="memerintah_pegawai_nama" name="memerintah_pegawai_nama" class="form-control @error('memerintah_pegawai_nama') is-invalid @enderror">
                          <option value="">-- Pilih Salah Satu --</option>
                          @foreach ($var_pegawai as $item)
                                <option value="{{ $item->jab_nama_jabatan}}" {{ old('memerintah_pegawai_nama', $var_sppd->memerintah_pegawai_nama) == $item->jab_nama_jabatan ? 'selected' : null }}>
                                    {{ $item->nama }} - {{ $item->jab_nama_jabatan}}
                                </option>
                          @endforeach
                    </select>
                        @error('memerintah_pegawai_nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                </div>

                <div class="form-group">
                    <label for="diperintah_pegawai_nama">Pegawai yang Perintah *</label>
                    <select id="diperintah_pegawai_nama" name="diperintah_pegawai_nama" class="form-control @error('diperintah_pegawai_nama') is-invalid @enderror">
                          <option value="">-- Pilih Salah Satu --</option>
                          @foreach ($var_pegawai as $item)
                                <option value="{{ $item->nama}}" {{ old('diperintah_pegawai_nama', $var_sppd->diperintah_pegawai_nama) == $item->nama ? 'selected' : null }}>
                                    {{ $item->nama }} - {{ $item->jab_nama_jabatan}}
                                </option>
                          @endforeach
                    </select>
                        @error('diperintah_pegawai_nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                </div>

                <div class="form-group">
                    <label for="tingkat_perjalanan_dinas">Tingkat Perjalanan Dinas *</label>

                    <select id="tingkat_perjalanan_dinas" name="tingkat_perjalanan_dinas" class="form-control @error('tingkat_perjalanan_dinas') is-invalid @enderror">
                        <option value="A" {{ old('tingkat_perjalanan_dinas', $var_sppd->tingkat_perjalanan_dinas) == 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('tingkat_perjalanan_dinas', $var_sppd->tingkat_perjalanan_dinas) == 'B' ? 'selected' : '' }}>B</option>
                        <option value="C" {{ old('tingkat_perjalanan_dinas', $var_sppd->tingkat_perjalanan_dinas) == 'C' ? 'selected' : '' }}>C</option>
                        <option value="D" {{ old('tingkat_perjalanan_dinas', $var_sppd->tingkat_perjalanan_dinas) == 'D' ? 'selected' : '' }}>D</option>
                    </select>

                    @error('tingkat_perjalanan_dinas')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>


                <div class="form-group">
                  <label for="maksud">Maksud *</label>
                  <textarea id="maksud" name="maksud" class="form-control @error('maksud') is-invalid @enderror" >{{ old ('maksud', $var_sppd->maksud) }}</textarea>
                  @error('maksud')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="row justify-content-start">
                    <div class="form-group col-md-6">
                        <label for="tempat_berangkat">Tempat Berangkat *</label>
                        <input type="text" id="tempat_berangkat" name="tempat_berangkat" class="form-control @error('tempat_berangkat') is-invalid @enderror" value="{{ old ('tempat_berangkat', $var_sppd->tempat_berangkat) }}">
                        @error('tempat_berangkat')
                        <div class="invalid-feedback">
                        {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="tempat_tujuan">Tempat Tujuan *</label>
                        <input type="text" id="tempat_tujuan" name="tempat_tujuan" class="form-control @error('tempat_tujuan') is-invalid @enderror" value="{{ old ('tempat_tujuan', $var_sppd->tempat_tujuan) }}">
                        @error('tempat_tujuan')
                        <div class="invalid-feedback">
                        {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="row justify-content-start">
                    <div class="form-group col-md-6">
                        <label for="lama_perjalanan">Lama Perjalanan Dinas *</label>

                        <select id="lama_perjalanan" name="lama_perjalanan" class="form-control @error('lama_perjalanan') is-invalid @enderror" value="{{ old ('lama_perjalanan') }}">
                            <option value="1 (Satu) Hari" {{ old('lama_perjalanan', $var_sppd->lama_perjalanan) == '1 (Satu) Hari' ? 'selected' : '' }}>1 (Satu) Hari</option>
                            <option value="2 (Dua) Hari" {{ old('lama_perjalanan', $var_sppd->lama_perjalanan) == '2 (Dua) Hari' ? 'selected' : '' }}>2 (Dua) Hari</option>
                            <option value="3 (Tiga) Hari" {{ old('lama_perjalanan', $var_sppd->lama_perjalanan) == '3 (Tiga) Hari' ? 'selected' : '' }}>3 (Tiga) Hari</option>
                            <option value="4 (Empat) Hari" {{ old('lama_perjalanan', $var_sppd->lama_perjalanan) == '4 (Empat) Hari' ? 'selected' : '' }}>4 (Empat) Hari</option>
                            <option value="5 (Lima) Hari" {{ old('lama_perjalanan', $var_sppd->lama_perjalanan) == '5 (Lima) Hari' ? 'selected' : '' }}>5 (Lima) Hari</option>
                        </select>
                        @error('lama_perjalanan')
                        <div class="invalid-feedback">
                        {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                    <label for="kendaraan">Kendaraan *</label>

                    <select id="kendaraan" name="kendaraan" class="form-control @error('kendaraan') is-invalid @enderror" value="{{ old ('kendaraan', $var_sppd->kendaraan) }}">
                        <option value="BG 21 DZ" {{ old ('kendaraan', $var_sppd->kendaraan) == 'BG 21 DZ' ? 'selected' : '' }}>BG 21 DZ</option>
                        <option value="BG 211 DZ" {{ old ('kendaraan', $var_sppd->kendaraan) == 'BG 211 DZ' ? 'selected' : '' }}>BG 211 DZ</option>
                        <option value="BG 212 DZ" {{ old ('kendaraan', $var_sppd->kendaraan) == 'BG 212 DZ' ? 'selected' : '' }}>BG 212 DZ</option>
                        <option value="BG 213 DZ" {{ old ('kendaraan', $var_sppd->kendaraan) == 'BG 213 DZ' ? 'selected' : '' }}>BG 213 DZ</option>
                        <option value="BG 214 DZ" {{ old ('kendaraan', $var_sppd->kendaraan) == 'BG 214 DZ' ? 'selected' : '' }}>BG 214 DZ</option>
                        <option value="BG 215 DZ" {{ old ('kendaraan', $var_sppd->kendaraan) == 'BG 215 DZ' ? 'selected' : '' }}>BG 215 DZ</option>
                    </select>
                    @error('kendaraan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                    </div>
                </div>

                <div class="row justify-content-start">
                    <div class="form-group col-md-6">
                        <label for="tgl_berangkat">Tanggal Berangkat *</label>
                        <div class="input-group date" id="tgl_berangkat" data-target-input="nearest">
                        <input type="text" id="tgl_berangkat" name="tgl_berangkat"  class="form-control datetimepicker-input @error('tgl_berangkat') is-invalid @enderror" data-target="#tgl_berangkat" value="{{ old ('tgl_berangkat', $var_sppd->tgl_berangkat) }}">
                        <div class="input-group-append" data-target="#tgl_berangkat" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                        </div>
                        @error('tgl_berangkat')
                        <div class="invalid-feedback">
                        {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="tgl_kembali">Tanggal Kembali *</label>
                        <div class="input-group date" id="tgl_kembali" data-target-input="nearest">
                        <input type="text" id="tgl_kembali" name="tgl_kembali"  class="form-control datetimepicker-input @error('tgl_kembali') is-invalid @enderror" data-target="#tgl_kembali" value="{{ old ('tgl_kembali', $var_sppd->tgl_kembali) }}">
                        <div class="input-group-append" data-target="#tgl_kembali" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                        </div>
                        @error('tgl_kembali')
                        <div class="invalid-feedback">
                        {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="row justify-content-start">
                    <div class="form-group col-md-6">
                        <label for="kegiatan_kode_rek">Kode Rekening *</label>
                        <select id="kegiatan_kode_rek" name="kegiatan_kode_rek" class="form-control @error('kegiatan_kode_rek') is-invalid @enderror">
                            <option value="">-- Pilih Salah Satu --</option>
                            @foreach ($var_kegiatan as $item)
                                    <option value="{{ $item->kode_rek }}" {{ old('kegiatan_kode_rek', $var_sppd->kegiatan_kode_rek) == $item->kode_rek ? 'selected' : null }}>
                                        {{ $item->kode_rek }}
                                    </option>
                            @endforeach
                        </select>
                            @error('kegiatan_kode_rek')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="kegiatan_nilai">Anggaran yang Dibutuhkan *</label>

                        <input type="text" id="kegiatan_nilai" name="kegiatan_nilai" class="form-control @error('kegiatan_nilai') is-invalid @enderror" value="{{ old ('kegiatan_nilai', $var_sppd->kegiatan_nilai) }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                        @error('kegiatan_nilai')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="tgl_surat">Tanggal Surat *</label>

                    <div class="input-group date" id="tgl_surat" data-target-input="nearest">
                      <input type="text" id="tgl_surat" name="tgl_surat"  class="form-control datetimepicker-input @error('tgl_surat') is-invalid @enderror" data-target="#tgl_surat" value="{{ old ('tgl_surat', $var_sppd->tgl_surat) }}">
                      <div class="input-group-append" data-target="#tgl_surat" data-toggle="datetimepicker">
                          <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                      </div>
                    </div>
                    @error('tgl_surat')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                    @enderror
              </div>

                <div class="form-group">
                    <label for="ket">Keterangan *</label>

                    <input type="text" id="ket" name="ket" class="form-control @error('ket') is-invalid @enderror" value="{{ old ('ket', $var_sppd->ket) }}">
                    @error('ket')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group justify-content-between">
                  <a href="{{ route('sppd.index') }}" class="btn btn-secondary">Kembali</a>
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
