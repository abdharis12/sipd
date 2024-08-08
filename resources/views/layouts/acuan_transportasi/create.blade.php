<div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Transportasi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('acuan_transportasi.store') }}" method="post">
                    @csrf
                    <div class="card-body">

                        <div class="form-group">
                            <label for="jenis_transportasi">Jenis Transportasi *</label>

                            <select id="jenis_transportasi" name="jenis_transportasi" class="form-control @error('jenis_transportasi') is-invalid @enderror" value="{{ old ('jenis_transportasi') }}">
                                <option value="">-- Pilih Salah Satu --</option>
                                <option>Transportasi Darat</option>
                                <option>Transportasi Udara</option>
                                <option>Transportasi Laut</option>
                            </select>
                            @error('jenis_transportasi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="kota_asal">Kota Asal *</label>

                            <select id="kota_asal" name="kota_asal" class="form-control @error('kota_asal') is-invalid @enderror" value="{{ old ('kota_asal') }}">
                                <option value="">-- Pilih Salah Satu --</option>
                                <option>Muara Enim</option>
                                <option>Palembang</option>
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
                                <option value="">-- Pilih Salah Satu --</option>
                                @foreach ($kota as $item)
                                <option value="{{ $item->kota }}" {{ old('kota_id') == $item->kota ? 'selected' : null }}>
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
                            <input type="text" id="biaya_transportasi" name="biaya_transportasi" class="form-control @error('biaya_transportasi') is-invalid @enderror" value="{{ old('biaya_transportasi') }}" autocomplete="off">
                            @error('biaya_transportasi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                            <span class="text-danger text-xs font-thin">* Jumlah biaya transportasi Pergi-Pulang (PP)</span>
                        </div>

                    </div><!-- /.card-body -->
            </div><!-- /.modal-body -->

            <div class="form-group modal-footer justify-content-between">
                <a href="{{ route('acuan_transportasi.index') }}" class="btn btn-secondary">Kembali</a>
                <input type="submit" value="Simpan Data Transportasi" class="btn btn-primary" id="submitButton" onclick="disableButton()">
            </div>

        </div>
        </form>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

@section('script')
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