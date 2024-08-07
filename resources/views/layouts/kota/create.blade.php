<div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Kota</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('kota.store') }}" method="post">
                    @csrf
                    <div class="card-body">

                        <div class="form-group">
                            <label for="kota">Kota *</label>
                            <input type="text" id="kota" name="kota" class="form-control @error('kota') is-invalid @enderror" value="{{ old ('kota') }}" autofocus>
                            @error('kota')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                    </div><!-- /.card-body -->
            </div><!-- /.modal-body -->

            <div class="form-group modal-footer justify-content-between">
                <a href="{{ route('kota.index') }}" class="btn btn-secondary">Kembali</a>
                <input type="submit" value="Simpan Data Kota" class="btn btn-primary">
            </div>

        </div>
        </form>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
