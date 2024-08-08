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
                            <form action="{{ route('acuan_transportasi.update', $transportasi->id) }}" method="post">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="jenis_transportasi">Jenis Transportasi *</label>

                                        <select id="jenis_transportasi" name="jenis_transportasi" class="form-control @error('jenis_transportasi') is-invalid @enderror">
                                            <option value="Transportasi Darat" {{ old ('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Darat' ? 'selected' : '' }}>Transportasi Darat</option>
                                            <option value="Transportasi Udara" {{ old ('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Udara' ? 'selected' : '' }}">Transportasi Udara</option>
                                            <option value="Transportasi Laut" {{ old ('jenis_transportasi', $transportasi->jenis_transportasi) == 'Transportasi Laut' ? 'selected' : '' }}">Transportasi Laut</option>
                                        </select>
                                        @error('jenis_transportasi')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="kota_asal">Kota Asal *</label>

                                        <select id="kota_asal" name="kota_asal" class="form-control @error('kota_asal') is-invalid @enderror">
                                            <option value="Muara Enim" {{ old ('kota_asal', $transportasi->kota_asal) == 'Muara Enim' ? 'selected' : '' }}>Muara Enim</option>
                                            <option value="Palembang" {{ old ('kota_asal', $transportasi->kota_asal) == 'Palembang' ? 'selected' : '' }}">Palembang</option>
                                        </select>
                                        @error('kota_asal')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group select_box">
                                        <label for="kota_id">Kota Tujuan *</label>

                                        <select data-live-search="true" id="kota_id" name="kota_id" class="form-control @error('kota_id') is-invalid @enderror">
                                            @foreach ($kota as $item)
                                            <option value="{{ $item->kota }}" {{ old('kota_id', $transportasi->kota_id) == $item->kota ? 'selected' : null }}>
                                                {{ $item->kota }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('kota_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="biaya_transportasi">Biaya Transportasi *</label>
                                        <input type="text" id="biaya_transportasi" name="biaya_transportasi" class="form-control @error('biaya_transportasi') is-invalid @enderror" value="{{ old('biaya_transportasi', $transportasi->biaya_transportasi) }}" autocomplete="off">
                                        @error('biaya_transportasi')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                        <span class="text-danger text-xs font-thin">* Jumlah biaya transportasi Pergi-Pulang (PP)</span>
                                    </div>
                                </div>

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('acuan_transportasi.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Simpan Data Transportasi" class="btn btn-primary" id="submitButton" onclick="disableButton()">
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
        $('#biaya_transportasi').inputmask({
            alias: 'numeric',
            prefix: 'Rp. ',
            digits: 2,
            groupSeparator: '.',
            autoGroup: true,
            digitsOptional: false,
            removeMaskOnSubmit: true,
            autoUnmask: true
        });
    });
</script>
@endsection

@endsection


<!-- Development with love by Abdul Haris -->