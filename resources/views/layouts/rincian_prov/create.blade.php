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
                            <form action="{{ route('sppd.rincian_prov.store', $sppd->id) }}" method="post">
                                @csrf
                                <div class="card-body row g-3">
                                    <x-card titleHeader="Data Pegawai yang Berpergian">
                                        <div class="form-group col-12">
                                            <label for="kode_rek_kegiatan">Rekening yg digunakan</label>
                                            <div class="d-flex">
                                                <input type="text" id="kode_rek_kegiatan" name="kode_rek_kegiatan" class="form-control @error('kode_rek_kegiatan') is-invalid @enderror" value="{{ $sppd->kegiatan_kode_rek }}" readonly>
                                                @error('kode_rek_kegiatan')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="nama">Nama Berpergian *</label>
                                            <select id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror">
                                                <option value="">-- Pilih Salah Satu --</option>
                                                @foreach ($pegawai as $item)
                                                <option value="{{ $item }}" {{ old('nama') == $item ? 'selected' : null }}>
                                                    {{ $item }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="golongan">Golongan *</label>
                                            <select id="golongan" name="golongan" class="form-control @error('golongan') is-invalid @enderror">
                                                <option value="">-- Pilih Salah Satu --</option>
                                                @foreach ($golongan as $item)
                                                <option value="{{ $item->nama_golongan }}" {{ old('golongan') == $item->nama_golongan ? 'selected' : null }}>
                                                    {{ $item->nama_golongan }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('golongan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="no_rek">No Rekening</label>
                                            <input type="text" id="no_rek" name="no_rek" class="form-control @error('no_rek') is-invalid @enderror" value="{{ old ('no_rek') }}">
                                            @error('no_rek')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </x-card>

                                    <x-card titleHeader="Data Biaya Uang Harian">
                                        <div class="form-group col-6">
                                            <label for="gol_perjalanan_dinas">Gol Perjalanan Dinas *</label>
                                            <select id="gol_perjalanan_dinas" name="gol_perjalanan_dinas" class="form-control @error('gol_perjalanan_dinas') is-invalid @enderror">
                                                <option value="">-- Pilih Salah Satu --</option>
                                                @foreach ($biayaHarian as $item)
                                                <option value="{{ $item->tingkat_jabatan_struktural }}" data-biaya_harian="{{ $item->biaya_harian }}" {{ old('gol_perjalanan_dinas') == $item->tingkat_jabatan_struktural ? 'selected' : null }}>
                                                    {{ $item->tingkat_jabatan_struktural }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('gol_perjalanan_dinas')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="uang_harian">Uang Harian *</label>
                                            <input type="text" id="uang_harian" name="uang_harian" class="form-control @error('uang_harian') is-invalid @enderror" value="{{ old ('uang_harian') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true " readonly>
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
                                    </x-card>

                                    <x-card titleHeader="Data Biaya Penginapan">
                                        <div class="form-group col-6">
                                            <label for="tingkat_jabatan">Tingkat Jabatan *</label>
                                            <select id="tingkat_jabatan" name="tingkat_jabatan" class="form-control @error('tingkat_jabatan') is-invalid @enderror">
                                                <option value="">-- Pilih Salah Satu --</option>
                                                @foreach ($biayaInap as $item)
                                                <option value="{{ $item->tingkatan_jabatan }}" data-biaya="{{ $item->biaya }}" {{ old('tingkat_jabatan') == $item->tingkatan_jabatan ? 'selected' : null }}>
                                                    {{ $item->tingkatan_jabatan }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('tingkat_jabatan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="uang_malam">Biaya Penginapan *</label>
                                            <input type="text" id="uang_malam" name="uang_malam" class="form-control @error('uang_malam') is-invalid @enderror" value="{{ old ('uang_malam') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true " readonly>
                                            @error('uang_malam')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="malam_inap">Jumlah Inap *</label>
                                            <div class="d-flex">
                                                <input type="text" id="malam_inap" name="malam_inap" class="form-control @error('malam_inap') is-invalid @enderror" value="{{ old ('malam_inap') }}" readonly>
                                                @error('malam_inap')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="basic-addon2">Malam</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="total_inap">Total Biaya Penginapan *</label>
                                            <input type="text" id="total_inap" name="total_inap" class="form-control @error('total_inap') is-invalid @enderror" value="{{ old ('total_inap') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true " readonly>
                                            @error('total_inap')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-12" id="input-fields-container">
                                            <label for="inap">Menginap</label>
                                            <div class="input-group mb-3">
                                                <input type="number" name="items[0][permalam]" id="permalam-0" class="form-control" placeholder="Permalam">
                                                <select name="items[0][inap]" id="inap-0" class="form-control">
                                                    <option value="1">Full</option>
                                                    <option value="0.3">30%</option>
                                                </select>
                                                <div class="input-group-append">
                                                    <button type="button" id="add-field" class="btn btn-primary"><i class="bi bi-file-earmark-plus-fill"></i></button>
                                                </div>
                                            </div>
                                            <span class="text-xs font-light text-danger">* Permalam = Malam yang digunakan untuk menginap, harus berupa ANGKA.</span>
                                        </div>
                                    </x-card>

                                    <x-card titleHeader="Data Biaya Transportasi Pergi dan Pulang">
                                        <div class="form-group col-6">
                                            <label for="acuan_transportasi_id">Transportasi *</label>
                                            <select id="acuan_transportasi_id" name="acuan_transportasi_id" class="form-control @error('acuan_transportasi_id') is-invalid @enderror">
                                                <option>-- Pilih Salah Satu --</option>
                                                @foreach ($transport as $item)
                                                <option value="{{ $item->id }}" data-transport="{{ $item->biaya_transportasi }}" {{ old('acuan_transportasi_id') == $item->id ? 'selected' : null }}>
                                                    {{ $item->jenis_transportasi }} - {{ $item->kota_id }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('acuan_transportasi_id')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="biaya_transportasi">Biaya Transportasi</label>
                                            <input type="text" id="biaya_transportasi" name="biaya_transportasi" class="form-control @error('biaya_transportasi') is-invalid @enderror" value="{{ old ('biaya_transportasi') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true " readonly>
                                            @error('biaya_transportasi')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <span class="text-xs font-light text-danger">* Jumlah Biaya Transportasi Pergi dan Pulang</span>
                                    </x-card>

                                    <div class="form-group col-6">
                                        <label for="jumlah">Total Rincian Biaya Perjalanan Dinas</label>
                                        <input type="text" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old ('jumlah') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true " readonly>
                                        @error('jumlah')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div><!-- /.card-body -->

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('sppd.rincian_prov.index', $sppd->id) }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Tambah Data Rincian Provinsi" class="btn btn-primary">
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

<!-- Input mask uang harian -->
<script>
    $(document).ready(function() {
        // Inputmask initialization
        $('#uang_harian').inputmask();
        $('#total_uang_harian').inputmask();
        $('#total_inap').inputmask();
        $('#uang_malam').inputmask();
        $('#jumlah').inputmask();
        $('#biaya_transportasi').inputmask();

        // card data biaya penginapan
        let fieldIndex = 1;

        // Update uang_malam when tingkat_jabatan changes
        $('#tingkat_jabatan').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var biaya = selectedOption.data('biaya');
            $('#uang_malam').val(biaya).trigger('input');
        });

        // take data biaya otomatically from select option
        $('#acuan_transportasi_id').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var transport = selectedOption.data('transport');
            $('#biaya_transportasi').val(transport).trigger('input');
        });

        // Update uang_harian when gol_perjalanan_dinas changes
        $('#gol_perjalanan_dinas').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var biaya_harian = selectedOption.data('biaya_harian');
            $('#uang_harian').val(biaya_harian).trigger('input');
        });

        // function to attach event listeners
        function attachEventListeners() {
            $('input[name^="items["], select[name^="items["], #uang_malam').off('input change').on('input change', function() {
                calculateTotal();
                calculateGrandTotal();
            });
        }

        // Initial attachment of event listeners
        attachEventListeners();

        $('#add-field').click(function() {
            $('#input-fields-container').append(
                `<div class="input-group mb-3">
            <input type="number" name="items[${fieldIndex}][permalam]" class="form-control" id="permalam-${fieldIndex}" placeholder="Permalam">
            <select name="items[${fieldIndex}][inap]" class="form-control" id="inap-${fieldIndex}">
                <option value="1">Full</option>
                <option value="0.3">30%</option>
            </select>
            <div class="input-group-append">
                <button type="button" class="btn btn-danger remove-field"><i class="fas fa-trash"></i></button>
            </div>
        </div>`
            );
            fieldIndex++;
            attachEventListeners(); // Re-attach event listeners for new fields
        });

        $(document).on('click', '.remove-field', function() {
            $(this).closest('.input-group').remove();
            calculateTotal();
            calculateGrandTotal();
        });

        function calculateTotal() {
            var uangMalam = parseInt($('#uang_malam').val().replace(/[^\d.-]/g, '')) || 0;
            var totalInap = 0;

            $('input[name^="items["]').each(function() {
                var permalam = parseInt($(this).val()) || 0;
                var index = $(this).attr('name').match(/\d+/)[0];
                var inap = parseFloat($('select[name="items[' + index + '][inap]"]').val()) || 0;
                totalInap += uangMalam * permalam * inap;
            });

            $('#total_inap').val(totalInap);
        }
        // end card data biaya penginapan

        // Calculate total_uang_harian when uang_harian or selama_hari changes
        $('#uang_harian, #selama_hari, #biaya_transportasi').on('input', function() {
            calculateTotalUangHarian();
            calculateGrandTotal();
        });

        function calculateTotalUangHarian() {
            var uangHarian = parseFloat($('#uang_harian').val().replace(/[^\d.-]/g, '')) || 0;
            var selamaHari = parseInt($('#selama_hari').val()) || 0;

            var totalUangHarian = uangHarian * selamaHari;

            $('#total_uang_harian').val(totalUangHarian);
        }

        // calculate all jumlah total
        function calculateGrandTotal() {
            var totalUangHarian = parseFloat($('#total_uang_harian').val().replace(/[^\d.-]/g, '')) || 0;
            var totalInap = parseFloat($('#total_inap').val().replace(/[^\d.-]/g, '')) || 0;
            var biayaTransport = parseInt($('#biaya_transportasi').val().replace(/[^\d.-]/g, '')) || 0;

            var grandTotal = totalUangHarian + totalInap + biayaTransport;

            $('#jumlah').val(grandTotal);
        }
    });
</script>

<!-- Lama inap -->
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

@include('partials.footer')
@endsection

<!-- Development with love by Abdul Haris -->
