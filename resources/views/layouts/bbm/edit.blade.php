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
                                        <label for="liter">Konsumsi BBM *</label>
                                        <div class="d-flex">
                                            <input type="text" id="liter" name="liter" class="form-control @error('liter') is-invalid @enderror" value="{{ old ('liter', $biayabbm->liter) }}">
                                            @error('liter')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="basic-addon2">/Liter</span>
                                            </div>
                                        </div>
                                        <span class="text-sm text-danger">*contoh pengisian: 57 Liter</span>
                                    </div>

                                    <div class="form-group">
                                        <label for="biaya">Biaya *</label>

                                        <input type="text" id="biaya" name="biaya" class="form-control @error('biaya') is-invalid @enderror" value="{{ old ('biaya', $biayabbm->biaya) }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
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

{{-- Disable Button --}}
<script>
    function disableButton() {
        var submitButton = document.getElementById('submitButton');
        submitButton.classList.add('disabled');
    }
</script>

{{-- Input mask Jumlah --}}
<script>
    $(document).ready(function() {
        $('#biaya').inputmask()
    })
</script>
@endsection

@endsection


<!-- Development with love by Abdul Haris -->
