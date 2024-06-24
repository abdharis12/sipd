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
                            <h3 class="card-title">{{ $tittle }}</h3>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('sppd.rincian_biaya.store', $sppd->id) }}" method="post">
                                @csrf
                                <div class="card-body row g-3">
                                    <div class="form-group">
                                        <label for="memerintah_pegawai_nama">Nama Berpergian *</label>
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

                                    <div class="form-group col-6">
                                        <label for="uang_harian">Uang Harian *</label>
                                        <input type="text" id="uang_harian" name="uang_harian" class="form-control @error('uang_harian') is-invalid @enderror" value="{{ old ('uang_harian') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                                        @error('uang_harian')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-6">
                                        <label for="selama_hari">Selama Hari *</label>
                                        <div class="d-flex">
                                            <input type="text" id="selama_hari" name="selama_hari" class="form-control @error('selama_hari') is-invalid @enderror" value="{{ $sppd->lama_perjalanan }}" readonly>
                                            @error('selama_hari')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="basic-addon2">Hari</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-6">
                                        <label for="total_uang_harian">Total Uang Harian *</label>
                                        <input type="text" id="total_uang_harian" name="total_uang_harian" class="form-control @error('total_uang_harian') is-invalid @enderror" value="{{ old ('total_uang_harian') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true " readonly>
                                        @error('total_uang_harian')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-6">
                                        <label for="kode_rek_kegiatan">Rekening yg digunakan *</label>
                                        <div class="d-flex">
                                            <input type="text" id="kode_rek_kegiatan" name="kode_rek_kegiatan" class="form-control @error('kode_rek_kegiatan') is-invalid @enderror" value="{{ $sppd->kegiatan_kode_rek }}" readonly>
                                            @error('kode_rek_kegiatan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div><!-- /.card-body -->

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('sppd.rincian_biaya.index', $sppd->id) }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Tambah Data" class="btn btn-primary">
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

@section('script')

{{-- Input mask uang harian --}}
<script>
    $(document).ready(function() {
        $('#uang_harian').inputmask()
        $('#total_inap').inputmask()
        $('#total_uang_harian').inputmask()
        $('#jumlah_diperintah').inputmask()
        $('#acuan_biaya_biaya_transportasi').inputmask()
        $('#acuan_biaya_penginapan').inputmask()
    });
</script>

{{-- function sum uang_harian --}}
<script>
    // Menggunakan jQuery untuk menghitung total_uang_harian secara otomatis
    $(document).ready(function() {
        $('#uang_harian, #selama_hari').on('input', function() {
            var uangHarian = parseFloat($('#uang_harian').val().replace(/[^\d.-]/g, '')) || 0; // Mengambil nilai uang harian
            var selamaHari = parseInt($('#selama_hari').val()) || 0; // Mengambil nilai selama hari

            var totalUangHarian = uangHarian * selamaHari; // Melakukan perkalian

            $('#total_uang_harian').val(totalUangHarian);
        });
    });
</script>

{{-- Lama inap --}}
<script>
    var txtFirstNumberValue = document.getElementById('selama_hari').value;
    var txtSecondNumberValue = 1;
    var result = parseInt(txtFirstNumberValue) - parseInt(txtSecondNumberValue);
    if (!isNaN(result)) {
        document.getElementById('malam_inap').value = result;
    } else {
        alert("Terjadi kesalahan saat menghitung inap per malam.");
    }
</script>

{{-- total inap --}}
<script>
    // Fungsi untuk melakukan perkalian dan menampilkan hasil
    function hitungTotalInap() {
        var tingkatStruktural = document.getElementById('tingkat_struktural_diperintah');
        var acuanBiayaPenginapan = document.getElementById('acuan_biaya_penginapan');
        var malamInap = document.getElementById('malam_inap');
        var totalInap = document.getElementById('total_inap');

        var total = parseInt(acuanBiayaPenginapan.value) * parseInt(malamInap.value);

        if (!isNaN(total)) {
            document.getElementById('total_inap').value = total;
        }
    }
</script>

{{-- Inputan Otomatis kota tujuan --}}
<script>
    $(document).ready(function() {
        // Fungsi ini akan dipanggil saat pengguna memilih nama pengikut
        $('#diperintah_kota_tujuan').on('change', function() {
            // Dapatkan nilai yang dipilih oleh pengguna
            var selectedOption = $(this).find('option:selected');

            // Ambil nilai NIP, pangkat dan Jabatan dari atribut data
            var transport = selectedOption.data('transport');

            // Isi nilai NIP dan Jabatan ke input sesuai
            $('#acuan_biaya_biaya_transportasi').val(transport);
        });
    });
</script>

{{-- Inputan Otomatis biaya penginapan --}}
<script>
    $(document).ready(function() {
        // Fungsi ini akan dipanggil saat pengguna memilih nama pengikut
        $('#tingkat_struktural_diperintah').on('change', function() {
            // Dapatkan nilai yang dipilih oleh pengguna
            var selectedOption = $(this).find('option:selected');

            // Ambil nilai NIP, pangkat dan Jabatan dari atribut data
            var penginapan = selectedOption.data('penginapan');

            // Isi nilai NIP dan Jabatan ke input sesuai
            $('#acuan_biaya_penginapan').val(penginapan);
        });
    });
</script>
@endsection

<!-- Development with love by Abdul Haris -->