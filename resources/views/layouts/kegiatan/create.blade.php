{{-- Modal Boostrap --}}
<div class="modal fade" id="modal-kegiatan" style="display: none;" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
          <div class="modal-header c-header">
              <h4 class="modal-title">Tambah Data Kegiatan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
          </div>

        <div class="modal-body">
            <form action="{{ route('kegiatan.store') }}" method="post">
              @csrf
            <div class="card-body row g-3">

              <div class="form-group col-md-12">
                <label for="kode_rek">Kode Rekening Kegiatan *</label>
                <input type="text" id="kode_rek" name="kode_rek" class="form-control @error('kode_rek') is-invalid @enderror" value="{{ old ('kode_rek') }}" autofocus>
                @error('kode_rek')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              <div class="form-group col-md-12">
                  <label for="nama_kegiatan">Nama Kegiatan *</label>
                  <input type="text" id="nama_kegiatan" name="nama_kegiatan" class="form-control @error('nama_kegiatan') is-invalid @enderror" value="{{ old ('nama_kegiatan') }}">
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
                        @foreach ($var_pegawai as $item)
                            <option value="{{ $item->nama }}" {{ old('pegawai_nama') == $item->nama ? 'selected' : null }}>
                              {{ $item->nama}}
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
                      @foreach ($var_pegawai as $pegawai)
                          <option value="{{ $pegawai->jab_nama_jabatan}}" {{ old('pegawai_jab_nama_jabatan') == $pegawai->jab_nama_jabatan ? 'selected' : null }}>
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
                      @foreach ($var_pegawai as $pegawai)
                          <option value="{{ $pegawai->nama }}" {{ old('ben_pegawai_nama') == $pegawai->nama ? 'selected' : null }}>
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
                      @foreach ($var_pegawai as $pegawai)
                          <option value="{{ $pegawai->jab_nama_jabatan}}" {{ old('ben_pegawai_jab_nama_jabatan') == $pegawai->jab_nama_jabatan ? 'selected' : null }}>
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
                      <input type="text" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old ('jumlah') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">

                      @error('jumlah')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
                @enderror
              </div>

              <div class="form-group col-md-12">
                  <label for="ket">Keterangan</label>
                  <input type="text" id="ket" name="ket" class="form-control @error('ket') is-invalid @enderror" value="{{ old ('ket') }}">
                  <trix-editor input="ket"></trix-editor>
                  @error('ket')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                  @enderror
              </div>

            </div><!-- /.card-body -->

            <div class="form-group modal-footer justify-content-between">
              <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
              <input type="submit" value="Simpan Data Kegiatan" class="btn btn-primary">
            </div>

            </form>
        </div>  <!-- /.modal body -->
    </div><!-- /.modal content -->
  </div><!-- /.modal dialog -->
</div><!-- /.modal fade -->
<!-- Development with love by Abdul Haris -->
