<div class="modal fade" id="modal-transport" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Acuan Biaya Transportasi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        <div class="modal-body">
            <form action="{{ route('acuan_transportasi.store') }}" method="post">
                @csrf
            <div class="card-body">
                <div class="form-group select_box">
                  <label for="jenis_transportasi">Jenis Transportasi *</label>
                  <select id="jenis_transportasi"
                            name="jenis_transportasi"
                            class="form-control @error('jenis_transportasi') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        <option value="Transportasi Udara" {{ old('jenis_transportasi') == 'Transportasi Udara' ? 'selected' : '' }}>Transportasi Udara</option>
                        <option value="Transportasi Darat" {{ old('jenis_transportasi') == 'Transportasi Darat' ? 'selected' : '' }}>Transportasi Darat</option>
                        <option value="Transportasi Laut" {{ old('jenis_transportasi') == 'Transportasi Laut' ? 'selected' : '' }}>Transportasi Laut</option>
                        <option value="Transportasi Darat & Udara" {{ old('jenis_transportasi') == 'Transportasi Darat & Udara' ? 'selected' : '' }}>Transportasi Darat & Udara</option>
                        <option value="Transportasi Darat & Laut" {{ old('jenis_transportasi') == 'Transportasi Darat & Laut' ? 'selected' : '' }}>Transportasi Darat & Laut</option>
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
                        <option value="Pesawat" {{ old('nama_transportasi') == 'Pesawat' ? 'selected' : '' }}>Pesawat</option>
                        <option value="Kendaraan Dinas" {{ old('nama_transportasi') == 'Kendaraan Dinas' ? 'selected' : '' }}>Kendaraan Dinas</option>
                        <option value="Kapal" {{ old('nama_transportasi') == 'Kapal' ? 'selected' : '' }}>Kapal</option>
                        <option value="Travel & Pesawat" {{ old('nama_transportasi') == 'Travel & Pesawat' ? 'selected' : '' }}>Travel & Pesawat</option>
                        <option value="Travel & Kapal" {{ old('nama_transportasi') == 'Travel & Kapal' ? 'selected' : '' }}>Travel & Kapal</option>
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
                        <option value="Bengkulu" {{ old('kota_tujuan') == 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                        <option value="Jakarta" {{ old('kota_tujuan') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                        <option value="Lampung" {{ old('kota_tujuan') == 'Lampung' ? 'selected' : '' }}>Lampung</option>
                        <option value="Medan" {{ old('kota_tujuan') == 'Medan' ? 'selected' : '' }}>Medan</option>
                        <option value="Makasar" {{ old('kota_tujuan') == 'Makasar' ? 'selected' : '' }}>Makasar</option>
                        <option value="Palembang" {{ old('kota_tujuan') == 'Palembang' ? 'selected' : '' }}>Palembang</option>
                  </select>

                  @error('kota_tujuan')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="biaya_transportasi">Biaya Transportasi</label>
                  <input type="text" id="biaya_transportasi" name="biaya_transportasi" class="form-control @error('biaya_transportasi') is-invalid @enderror" value="{{ old ('biaya_transportasi') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                  @error('biaya_transportasi')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

            </div><!-- /.card-body -->
        </div><!-- /.modal-body -->

        <div class="form-group modal-footer justify-content-between">
            <a href="{{ route('acuan_transportasi.index') }}" class="btn btn-secondary">Kembali</a>
            <input type="submit" value="Tambah Data" class="btn btn-primary">
        </div>

        </div>
        </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

