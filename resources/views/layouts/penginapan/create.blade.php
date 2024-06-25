<div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Biaya Penginapan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('penginapan.store') }}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="form-group select_box">
                            <label for="tingkatan_jabatan">Tingkat Jabatan *</label>
                            <select id="tingkatan_jabatan" name="tingkatan_jabatan" class="form-control @error('tingkatan_jabatan') is-invalid @enderror" data-live-search="true">
                                <option value="">-- Pilih Salah Satu --</option>
                                <option value="Esselon II" {{ old('tingkatan_jabatan') == 'Esselon II' ? 'selected' : '' }}>Esselon II</option>
                                <option value="Esselon III" {{ old('tingkatan_jabatan') == 'Esselon III' ? 'selected' : '' }}>Esselon III</option>
                                <option value="Esselon IV" {{ old('tingkatan_jabatan') == 'Esselon IV' ? 'selected' : '' }}>Esselon IV</option>
                                <option value="Gol II" {{ old('tingkatan_jabatan') == 'Gol II' ? 'selected' : '' }}>Gol II</option>
                                <option value="Gol III" {{ old('tingkatan_jabatan') == 'Gol III' ? 'selected' : '' }}>Gol III</option>
                            </select>

                            @error('tingkatan_jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="biaya">Biaya *</label>
                            <input type="text" id="biaya" name="biaya" class="form-control @error('biaya') is-invalid @enderror" value="{{ old ('biaya') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                            @error('biaya')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                    </div><!-- /.card-body -->
            </div><!-- /.modal-body -->

            <div class="form-group modal-footer justify-content-between">
                <a href="{{ route('penginapan.index') }}" class="btn btn-secondary">Kembali</a>
                <input type="submit" value="Tambah Data Biaya Penginapan" class="btn btn-primary" id="submitButton" onclick="disableButton()">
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

{{-- Input mask Jumlah --}}
<script>
    $(document).ready(function() {
        $('#biaya').inputmask()
    })
</script>
@endsection