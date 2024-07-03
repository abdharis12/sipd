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

                        <div class="form-group">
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
                                <div class="input-group date" id="tgl_berangkat" data-target-input="nearest">
                                    <input type="teks" id="tgl_berangkat" name="tgl_berangkat" class="form-control datetimepicker-input @error('tgl_berangkat') is-invalid @enderror" data-target="#tgl_berangkat" value="{{ old ('tgl_berangkat') }}">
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
                                    <input type="teks" id="tgl_kembali" name="tgl_kembali" class="form-control datetimepicker-input @error('tgl_kembali') is-invalid @enderror" data-target="#tgl_kembali" value="{{ old ('tgl_kembali') }}">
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
                                <label for="lama_perjalanan">Lama Perjalanan Dinas *</label>
                                <div class="d-flex">
                                    <select id="lama_perjalanan" name="lama_perjalanan" class="form-control @error('lama_perjalanan') is-invalid @enderror">
                                        <option value="">-- Pilih Salah Satu --</option>
                                        <option value="1" {{ old('lama_perjalanan') == '1' ? 'selected' : '' }}>1 (Satu)</option>
                                        <option value="2" {{ old('lama_perjalanan') == '2' ? 'selected' : '' }}>2 (Dua)</option>
                                        <option value="3" {{ old('lama_perjalanan') == '3' ? 'selected' : '' }}>3 (Tiga)</option>
                                        <option value="4" {{ old('lama_perjalanan') == '4' ? 'selected' : '' }}>4 (Empat)</option>
                                        <option value="5" {{ old('lama_perjalanan') == '5' ? 'selected' : '' }}>5 (Lima)</option>
                                    </select>
                                    @error('lama_perjalanan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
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

                        <div class="form-group col-md-12">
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

                        <div class="form-group">
                            <label for="tgl_surat">Tanggal Surat *</label>

                            <div class="input-group date" id="tgl_surat" data-target-input="nearest">
                                <input type="text" id="tgl_surat" name="tgl_surat" class="form-control datetimepicker-input @error('tgl_surat') is-invalid @enderror" data-target="#tgl_surat" value="{{ old ('tgl_surat') }}">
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
                            <input type="text" id="ket" name="ket" class="form-control @error('ket') is-invalid @enderror" value="{{ old ('ket') }}">
                            @error('ket')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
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

        function parseTanggal(tanggal) {
            console.log('Parsing tanggal:', tanggal);
            const [tahun, bulan, hari] = tanggal.split('/');
            return new Date(Date.UTC(tahun, bulan - 1, hari));
        }

        function hitungLamaPerjalanan() {
            console.log('Menghitung lama perjalanan...');
            const tglBerangkat = parseTanggal(tglBerangkatInput.value);
            const tglKembali = parseTanggal(tglKembaliInput.value);

            console.log('Tanggal Berangkat:', tglBerangkat);
            console.log('Tanggal Kembali:', tglKembali);

            if (tglBerangkat && tglKembali) {
                const timeDifference = tglKembali - tglBerangkat;
                const dayDifference = timeDifference / (1000 * 60 * 60 * 24);
                lamaPerjalananInput.value = dayDifference + ' hari';
                console.log('Lama Perjalanan:', lamaPerjalananInput.value);
            } else {
                lamaPerjalananInput.value = '';
                console.log('Tanggal tidak valid');
            }
        }

        tglBerangkatInput.addEventListener('change', hitungLamaPerjalanan);
        tglKembaliInput.addEventListener('change', hitungLamaPerjalanan);
    });
</script>

<!-- Date TimePicker -->
<script>
    //Date picker
    $('#tgl_berangkat').datetimepicker({
        format: 'Y/M/D'
    });
    //Date picker
    $('#tgl_kembali').datetimepicker({
        format: 'Y/M/D'
    });
    //Date picker
    $('#tgl_surat').datetimepicker({
        format: 'Y/M/D'
    });
</script>
@endsection

<!-- Development with love by Abdul Haris -->
