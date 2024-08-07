<!-- Modal Boostrap -->
<div class="modal fade" id="modal-sppd" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Surat Perintah Perjalanan Dinas</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('sppd.store') }}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="memerintah_pegawai_nama">Pejabat Pemberi Perintah *</label>
                            <select id="memerintah_pegawai_nama" name="memerintah_pegawai_nama" class="form-control @error('memerintah_pegawai_nama') is-invalid @enderror">
                                <option value="">-- Pilih Salah Satu --</option>
                                @foreach ($var_pegawai as $item)
                                <option value="{{ $item->jab_nama_jabatan }}" {{ old('memerintah_pegawai_nama') == $item->jab_nama_jabatan ? 'selected' : null }}>
                                    {{ $item->nama }} - ({{ $item->jab_nama_jabatan}})
                                </option>
                                @endforeach
                            </select>
                            @error('memerintah_pegawai_nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="row justify-content-start">
                            <div class="form-group col-md-6">
                                <label for="divisi_id">Bidang For No SPPD *</label>

                                <select id="divisi_id" name="divisi_id" class="form-control @error('divisi_id') is-invalid @enderror">
                                    <option value="">-- Pilih Salah Satu --</option>
                                    @foreach ($divisi as $item)
                                    <option value="{{ $item->id }}" {{ old('divisi_id') == $item->id ? 'selected' : null }}>
                                        {{ $item->kode_bidang }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('divisi_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="tingkat_perjalanan_dinas">Tingkat Perjalanan Dinas *</label>
                                <select id="tingkat_perjalanan_dinas" name="tingkat_perjalanan_dinas" class="form-control @error('tingkat_perjalanan_dinas') is-invalid @enderror">
                                    <option value="">-- Pilih Salah Satu --</option>
                                    <option value="A" {{ old('tingkat_perjalanan_dinas') == 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('tingkat_perjalanan_dinas') == 'B' ? 'selected' : '' }}>B</option>
                                    <option value="C" {{ old('tingkat_perjalanan_dinas') == 'C' ? 'selected' : '' }}>C</option>
                                    <option value="D" {{ old('tingkat_perjalanan_dinas') == 'D' ? 'selected' : '' }}>D</option>
                                    <option value="E" {{ old('tingkat_perjalanan_dinas') == 'E' ? 'selected' : '' }}>E</option>
                                    <option value="F" {{ old('tingkat_perjalanan_dinas') == 'F' ? 'selected' : '' }}>F</option>
                                </select>
                                @error('tingkat_perjalanan_dinas')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="maksud">Maksud *</label>
                            <textarea id="maksud" name="maksud" class="form-control @error('maksud') is-invalid @enderror">{{ old ('maksud') }}</textarea>
                            @error('maksud')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="row justify-content-start">
                            <div class="form-group col-md-6">
                                <label for="tempat_berangkat">Tempat Berangkat *</label>
                                <select id="tempat_berangkat" name="tempat_berangkat" class="form-control @error('tempat_berangkat') is-invalid @enderror">
                                    <option value="">-- Pilih Salah Satu --</option>
                                    <option value="Muara Enim" {{ old('tempat_berangkat') == 'Muara Enim' ? 'selected' : '' }}>Muara Enim</option>
                                </select>
                                @error('tempat_berangkat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="tempat_tujuan">Tempat Tujuan *</label>
                                <input type="text" id="tempat_tujuan" name="tempat_tujuan" class="form-control @error('tempat_tujuan') is-invalid @enderror" value="{{ old ('tempat_tujuan') }}">
                                @error('tempat_tujuan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row justify-content-start">
                            <div class="form-group col-md-6">
                                <label for="tgl_berangkat">Tanggal Berangkat *</label>
                                <div class="input-group date">
                                    <input type="text" id="tgl_berangkat" name="tgl_berangkat" class="my-form-control @error('tgl_berangkat') is-invalid @enderror" value="{{ old ('tgl_berangkat') }}">
                                    <div class="input-group-append">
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
                                <div class="input-group date">
                                    <input type="text" id="tgl_kembali" name="tgl_kembali" class="my-form-control @error('tgl_kembali') is-invalid @enderror" value="{{ old ('tgl_kembali') }}">
                                    <div class="input-group-append">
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
                                <label for="lama_perjalanan">Lama Perjalanan Dinas *</label>
                                <div class="d-flex">
                                    <input type="text" id="lama_perjalanan" name="lama_perjalanan" class="form-control" value="{{ old ('lama_perjalanan') }}" readonly>
                                    <div class="input-group-append">
                                        <span class="input-group-text" id="basic-addon2">Hari</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="kendaraan">Kendaraan *</label>
                                <select id="kendaraan" name="kendaraan" class="form-control @error('kendaraan') is-invalid @enderror">
                                    <option value="">-- Pilih Salah Satu --</option>
                                    <option value="BG 21 DZ" {{ old('kendaraan') == 'BG 21 DZ' ? 'selected' : '' }}>BG 21 DZ</option>
                                    <option value="BG 211 DZ" {{ old('kendaraan') == 'BG 211 DZ' ? 'selected' : '' }}>BG 211 DZ</option>
                                    <option value="BG 212 DZ" {{ old('kendaraan') == 'BG 212 DZ' ? 'selected' : '' }}>BG 212 DZ</option>
                                    <option value="BG 213 DZ" {{ old('kendaraan') == 'BG 213 DZ' ? 'selected' : '' }}>BG 213 DZ</option>
                                    <option value="BG 214 DZ" {{ old('kendaraan') == 'BG 214 DZ' ? 'selected' : '' }}>BG 214 DZ</option>
                                    <option value="BG 215 DZ" {{ old('kendaraan') == 'BG 215 DZ' ? 'selected' : '' }}>BG 215 DZ</option>
                                </select>
                                @error('kendaraan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row justify-content-start">
                            <div class="form-group col-6">
                                <label for="biaya_bbm_id">BBM Yang Digunakan *</label>
                                <select id="biaya_bbm_id" name="biaya_bbm_id" class="form-control @error('biaya_bbm_id') is-invalid @enderror">
                                    <option value="">-- Pilih Salah Satu --</option>
                                    @foreach ($biayaBbm as $item)
                                    <option value="{{ $item->id }}" {{ old('biaya_bbm_id') == $item->id ? 'selected' : null }}>
                                        {{ $item->kota_tujuan }} - {{ $item->jenis_bbm }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('biaya_bbm_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="tgl_surat">Tanggal Surat *</label>
                                <div class="input-group date">
                                    <input type="text" id="tgl_surat" name="tgl_surat" class="my-form-control @error('tgl_surat') is-invalid @enderror" value="{{ old ('tgl_surat') }}">
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                                @error('tgl_surat')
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
                                    <option value="{{ $item->kode_rek }}" {{ old('kegiatan_kode_rek') == $item->kode_rek ? 'selected' : null }}>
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
                                <label for="ket">Keterangan *</label>
                                <input type="text" id="ket" name="ket" class="form-control @error('ket') is-invalid @enderror" value="{{ old ('ket') }}">
                                @error('ket')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                    </div><!-- /.card-body -->
                    <div class="form-group modal-footer justify-content-between">
                        <a href="{{ route('sppd.index') }}" class="btn btn-secondary">Kembali</a>
                        <input type="submit" value="Simpan Data Perjalanan Dinas" class="btn btn-primary">
                    </div>
                </form>
            </div><!-- /.modal-body -->
        </div> <!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal-fade -->

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tglBerangkatInput = document.getElementById('tgl_berangkat');
        const tglKembaliInput = document.getElementById('tgl_kembali');
        const lamaPerjalananInput = document.getElementById('lama_perjalanan');

        function hitungLamaPerjalanan() {
            const tglBerangkat = new Date(tglBerangkatInput.value);
            const tglKembali = new Date(tglKembaliInput.value);

            if (tglBerangkatInput.value && tglKembaliInput.value && !isNaN(tglBerangkat) && !isNaN(tglKembali)) {
                const timeDifference = tglKembali - tglBerangkat;
                const dayDifference = timeDifference / (1000 * 60 * 60 * 24);
                lamaPerjalananInput.value = dayDifference;
            } else {
                lamaPerjalananInput.value = 0;
            }
        }

        $('#tgl_berangkat').on('change.datepicker', hitungLamaPerjalanan);
        $('#tgl_kembali').on('change.datepicker', hitungLamaPerjalanan);

        tglBerangkatInput.addEventListener('change', hitungLamaPerjalanan);
        tglKembaliInput.addEventListener('change', hitungLamaPerjalanan);
    });
</script>
@endsection

<!-- Development with love by Abdul Haris -->
