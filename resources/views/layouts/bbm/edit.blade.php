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
                            <h3 class="card-title">{{ $tittle }}</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('bbm.update', $biayabbm->id) }}" method="post">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="kota_tujuan">Kota Tujuan *</label>

                                        <input type="text" id="kota_tujuan" name="kota_tujuan" class="form-control @error('kota_tujuan') is-invalid @enderror" value="{{ old ('kota_tujuan', $biayabbm->kota_tujuan) }}">
                                        @error('kota_tujuan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="jenis_bbm">Jenis BBM *</label>

                                        <select id="jenis_bbm" name="jenis_bbm" class="form-control @error('jenis_bbm') is-invalid @enderror" value="{{ old ('jenis_bbm') }}">
                                            <option value="Pertalite" {{ old ('jenis_bbm', $biayabbm->jenis_bbm) == 'Pertalite' ? 'selected' : '' }}>Pertalite</option>
                                            <option value="Pertamax" {{ old ('jenis_bbm', $biayabbm->jenis_bbm) == 'Pertamax' ? 'selected' : '' }}>Pertamax</option>
                                            <option value="Solar" {{ old ('jenis_bbm', $biayabbm->jenis_bbm) == 'Solar' ? 'selected' : '' }}>Solar</option>
                                            <option value="Dexlite" {{ old ('jenis_bbm', $biayabbm->jenis_bbm) == 'Dexlite' ? 'selected' : '' }}>Dexlite</option>
                                        </select>
                                        @error('jenis_bbm')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="liter">Konsumsi BBM *</label>
                                        <div class="d-flex">
                                            <input type="text" id="liter" name="liter" class="form-control @error('liter') is-invalid @enderror" value="{{ old('liter', $biayabbm->liter) }}">
                                            @error('liter')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="basic-addon2">Liter</span>
                                            </div>
                                        </div>
                                        <span class="text-sm text-danger">*contoh pengisian: 57 Liter</span>
                                    </div>

                                    <div class="form-group">
                                        <label for="harga_bbm">Harga BBM *</label>
                                        <input type="text" id="harga_bbm" name="harga_bbm" class="form-control @error('harga_bbm') is-invalid @enderror" value="{{ old('harga_bbm', $biayabbm->harga_bbm) }}" autocomplete="off">
                                        @error('harga_bbm')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                        <span class="text-sm text-danger">*harga per liter</span>
                                    </div>

                                    <div class="form-group">
                                        <label for="biaya">Biaya *</label>
                                        <input type="text" id="biaya" name="biaya" class="form-control @error('biaya') is-invalid @enderror" value="{{ old('biaya', $biayabbm->biaya) }}" autocomplete="off" readonly>
                                        @error('biaya')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('bbm.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Simpan Data Biaya BBM" class="btn btn-primary" id="submitButton" onclick="disableButton()">
                                </div>
                            </form>
                        </div>
                    </div> <!-- /.card -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@include('partials.footer')

@section('script')

<!-- Disable Button -->
<script>
    function disableButton() {
        var submitButton = document.getElementById('submitButton');
        submitButton.classList.add('disabled');
    }
</script>

<!-- Input mask Jumlah -->
<script>
    $(document).ready(function() {
        $('#harga_bbm').inputmask({
            alias: 'numeric',
            prefix: 'Rp. ',
            digits: 2,
            groupSeparator: '.',
            autoGroup: true,
            digitsOptional: false,
            removeMaskOnSubmit: true,
            autoUnmask: true
        });
        $('#biaya').inputmask({
            alias: 'numeric',
            prefix: 'Rp. ',
            digits: 2,
            groupSeparator: '.',
            autoGroup: true,
            digitsOptional: false,
            removeMaskOnSubmit: true,
            autoUnmask: true
        });

        $('#liter, #harga_bbm').on('input', calculateBbm);

        function calculateBbm() {
            var liter = parseFloat($('#liter').val().replace(/,/g, '')) || 0;
            var hargaBbm = parseFloat($('#harga_bbm').inputmask('unmaskedvalue')) || 0;
            var biaya = liter * hargaBbm;
            $('#biaya').val(biaya).trigger('input');
        }
    });
</script>
@endsection

@endsection


<!-- Development with love by Abdul Haris -->
