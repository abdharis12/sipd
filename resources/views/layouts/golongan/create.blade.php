<div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Golongan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        <div class="modal-body">

            <form action="{{ route('golongan.store') }}" method="post">
                @csrf
            <div class="card-body">
                <div class="form-group">
                  <label for="golongan">Golongan *</label>
                  <input type="text" id="golongan" name="golongan" class="form-control @error('golongan') is-invalid @enderror" value="{{ old ('golongan') }}" autofocus>
                  @error('golongan')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="nama_golongan">Nama Golongan *</label>
                  <input type="text" id="nama_golongan" name="nama_golongan" class="form-control @error('nama_golongan') is-invalid @enderror" value="{{ old ('nama_golongan') }}">
                  @error('nama_golongan')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="uraian">Uraian</label>
                  <input type="text" id="uraian" name="uraian" class="form-control @error('uraian') is-invalid @enderror" value="{{ old ('uraian') }}">
                  @error('uraian')
                  <div class="invalid-feedback">
                     {{ $message }}
                  </div>
                  @enderror
                </div>

            </div><!-- /.card-body -->
        </div><!-- /.modal-body -->

        <div class="form-group modal-footer justify-content-between">
            <a href="{{ route('golongan.index') }}" class="btn btn-secondary">Kembali</a>
            <input type="submit" value="Simpan Data Golongan" class="btn btn-primary">
        </div>

        </div>
        </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

