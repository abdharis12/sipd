<div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Divisi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        <div class="modal-body">

            <form action="{{ route('divisi.store') }}" method="post">
                @csrf
            <div class="card-body">
                <div class="form-group">
                  <label for="nama_bidang">Nama Divisi *</label>
                  <input type="text" id="nama_bidang" name="nama_bidang" class="form-control @error('nama_bidang') is-invalid @enderror" value="{{ old ('nama_bidang') }}" autofocus>
                  @error('nama_bidang')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="kode_bidang">Kode Divisi *</label>
                  <input type="text" id="kode_bidang" name="kode_bidang" class="form-control @error('kode_bidang') is-invalid @enderror" value="{{ old ('kode_bidang') }}">
                  @error('kode_bidang')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

            </div><!-- /.card-body -->
        </div><!-- /.modal-body -->

        <div class="form-group modal-footer justify-content-between">
            <a href="{{ route('divisi.index') }}" class="btn btn-secondary">Kembali</a>
            <input type="submit" value="Simpan Data Divisi" class="btn btn-primary" id="submitButton" onclick="disableButton()">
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
@endsection
