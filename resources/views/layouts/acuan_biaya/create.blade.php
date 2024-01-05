<div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Acuan Biaya Penginapan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        <div class="modal-body">

            <form action="{{ route('acuan_biaya.store') }}" method="post">
                @csrf
            <div class="card-body">
                <div class="form-group select_box">
                  <label for="tingkat_jabatan_struktural">Tingkat Jabatan Struktural *</label>
                  <select id="tingkat_jabatan_struktural"
                  name="tingkat_jabatan_struktural"
                  class="form-control @error('tingkat_jabatan_struktural') is-invalid @enderror"
                  data-live-search="true">
                    <option value="">-- Pilih Salah Satu --</option>
                    <option value="Eselon I" {{ old('tingkat_jabatan_struktural') == 'Eselon I' ? 'selected' : '' }}>Eselon I</option>
                    <option value="Eselon II" {{ old('tingkat_jabatan_struktural') == 'Eselon II' ? 'selected' : '' }}>Eselon II</option>
                    <option value="Eselon III" {{ old('tingkat_jabatan_struktural') == 'Eselon III' ? 'selected' : '' }}>Eselon III</option>
                    <option value="Eselon IV" {{ old('tingkat_jabatan_struktural') == 'Eselon IV' ? 'selected' : '' }}>Eselon IV</option>
                    <option value="Gol III" {{ old('tingkat_jabatan_struktural') == 'Gol III' ? 'selected' : '' }}>Gol III</option>
                    <option value="Gol II" {{ old('tingkat_jabatan_struktural') == 'Gol II' ? 'selected' : '' }}>Gol II</option>
                </select>

                  @error('tingkat_jabatan_struktural')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="biaya_penginapan">Biaya Penginapan *</label>

                  <input type="text" id="biaya_penginapan" name="biaya_penginapan" class="form-control @error('biaya_penginapan') is-invalid @enderror" value="{{ old ('biaya_penginapan') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                  @error('biaya_penginapan')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

            </div><!-- /.card-body -->
        </div><!-- /.modal-body -->

        <div class="form-group modal-footer justify-content-between">
            <a href="{{ route('acuan_biaya.index') }}" class="btn btn-secondary">Kembali</a>
            <input type="submit" value="Simpan Data Biaya Penginapan" class="btn btn-primary" id="submitButton" onclick="disableButton()">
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
    $(document).ready(function(){
        $('#biaya_penginapan').inputmask()
    })
</script>
@endsection
