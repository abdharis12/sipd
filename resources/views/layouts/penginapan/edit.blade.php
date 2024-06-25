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
                            <form action="{{ route('penginapan.update', $penginapan->id) }}" method="post">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group select_box">
                                        <label for="tingkatan_jabatan">Tingkat Jabatan *</label>
                                        <select id="tingkatan_jabatan" name="tingkatan_jabatan" class="form-control @error('tingkatan_jabatan') is-invalid @enderror" data-live-search="true">
                                            <option value="">-- Pilih Salah Satu --</option>
                                            <option value="Esselon II" {{ old('tingkatan_jabatan', $penginapan->tingkatan_jabatan) == 'Esselon II' ? 'selected' : '' }}>Esselon II</option>
                                            <option value="Esselon III" {{ old('tingkatan_jabatan', $penginapan->tingkatan_jabatan) == 'Esselon III' ? 'selected' : '' }}>Esselon III</option>
                                            <option value="Esselon IV" {{ old('tingkatan_jabatan', $penginapan->tingkatan_jabatan) == 'Esselon IV' ? 'selected' : '' }}>Esselon IV</option>
                                            <option value="Gol II" {{ old('tingkatan_jabatan', $penginapan->tingkatan_jabatan) == 'Gol II' ? 'selected' : '' }}>Gol II</option>
                                            <option value="Gol III" {{ old('tingkatan_jabatan', $penginapan->tingkatan_jabatan) == 'Gol III' ? 'selected' : '' }}>Gol III</option>
                                        </select>

                                        @error('tingkatan_jabatan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="biaya">Biaya *</label>
                                        <input type="text" id="biaya" name="biaya" class="form-control @error('biaya') is-invalid @enderror" value="{{ old ('biaya', $penginapan->biaya) }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                                        @error('biaya')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div><!-- /.card-body -->

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('penginapan.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Simpan Data Biaya Penginapan" class="btn btn-primary" id="submitButton" onclick="disableButton()">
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

