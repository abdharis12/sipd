<div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Jabatan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

        <div class="modal-body">

            <form action="{{ route('jabatan.store') }}" method="post">
                @csrf
              <div class="card-body">

                <div class="form-group">
                  <label for="nama_jabatan">Nama Jabatan *</label>
                  <input type="text" id="nama_jabatan" name="nama_jabatan" class="form-control @error('nama_jabatan') is-invalid @enderror" value="{{ old ('nama_jabatan') }}" autofocus>
                  @error('nama_jabatan')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="kode_jabatan">Kode Jabatan *</label>
                  <input type="text" id="kode_jabatan" name="kode_jabatan" class="form-control @error('kode_jabatan') is-invalid @enderror" value="{{ old ('kode_jabatan') }}">
                  @error('kode_jabatan')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="form-group">
                    <label for="level">Levels</label>
                    <select id="level" name="level" class="form-control @error('level') is-invalid @enderror" value="{{ old ('level') }}">
                          <option value="">-- Pilih Salah Satu --</option>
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
                  <select id="atasan" name="atasan" class="form-control @error('atasan') is-invalid @enderror" value="{{ old ('atasan') }}">
                        <option value="">- Pilih Salah Satu -</option>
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

            </div><!-- /.card-body -->
        </div><!-- /.modal-body -->

        <div class="form-group modal-footer justify-content-between">
            <a href="/jabatan" class="btn btn-secondary">Kembali</a>
            <input type="submit" value="Simpan Data Jabatan" class="btn btn-primary">
        </div>
        </div>
        </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

