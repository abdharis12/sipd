<div class="modal fade" id="modal-suratMasuk" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Surat Masuk</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('surat_masuk.store') }}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="nomor_surat">No. Surat *</label>
                                <input type="text" id="nomor_surat" name="nomor_surat" class="form-control @error('nomor_surat') is-invalid @enderror" value="{{ old ('nomor_surat') }}" autofocus>
                                @error('nomor_surat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="tanggal_surat">Tanggal *</label>
                                <div class="input-group">
                                    <input type="text" id="tanggal_surat" name="tanggal_surat" class="my-form-control @error('tanggal_surat') is-invalid @enderror" value="{{ old ('tanggal_surat') }}">
                                    <div class="input-group-append">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                                @error('tanggal_surat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="pengirim">Pengirim</label>
                                <input type="text" id="pengirim" name="pengirim" class="form-control @error('pengirim') is-invalid @enderror" value="{{ old ('pengirim') }}">
                                @error('pengirim')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="">-- Pilih Salah Satu --</option>
                                    <option value="Penting" {{ old('status') == 'Penting' ? 'selected' : '' }}>Penting</option>
                                    <option value="Biasa" {{ old('status') == 'Biasa' ? 'selected' : '' }}>Biasa</option>
                                    <option value="Pengumuman" {{ old('status') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                    <option value="Memo" {{ old('status') == 'Memo' ? 'selected' : '' }}>Memo</option>
                                    <option value="Nota Dinas" {{ old('status') == 'Nota Dinas' ? 'selected' : '' }}>Nota Dinas</option>
                                    <option value="Edaran" {{ old('status') == 'Edaran' ? 'selected' : '' }}>Edaran</option>
                                    <option value="Risalah Rapat" {{ old('status') == 'Risalah Rapat' ? 'selected' : '' }}>Risalah Rapat</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="perihal">Perihal</label>
                            <textarea type="text" id="perihal" name="perihal" class="form-control @error('perihal') is-invalid @enderror" value="{{ old ('perihal') }}"></textarea>
                            @error('perihal')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div>
                            <div class="form-group">
                                <label for="lampiran" class="upload-lampiran"><i class="bi bi-cloud-plus-fill"></i>Unggah Lampiran
                                    <input value="{{ old ('lampiran') }}" type="file" class="form-control @error('lampiran') is-invalid @enderror" name="lampiran" id="lampiran" accept="image/*, application/pdf">
                                </label>
                                @error('lampiran')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div id="preview-container" class="mt-3"></div>
                            <div class="small font-italic text-muted">JPG atau PNG maximal ukuran 10 MB</div>
                        </div>

                    </div><!-- /.card-body -->
            </div><!-- /.modal-body -->

            <div class="form-group modal-footer justify-content-between">
                <a href="{{ route('surat_masuk.index') }}" class="btn btn-outline-primary"><i class="fas fa-undo"></i> Kembali</a>
                <input type="submit" value="Simpan Data Surat Masuk" class="btn btn-primary">
            </div>

        </div>
        </form>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

@section('script')
<script>
     document.getElementById('lampiran').addEventListener('change', function() {
        const file = this.files[0];
        const previewContainer = document.getElementById('preview-container');

        previewContainer.innerHTML = '';

        if (file) {
            const fileType = file.type;
            const reader = new FileReader();

            reader.onload = function(e) {
                if (fileType.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('img-thumbnail', 'mt-2');
                    previewContainer.appendChild(img);
                } else if (fileType === 'application/pdf') {
                    const embed = document.createElement('embed');
                    embed.src = e.target.result;
                    embed.type = 'application/pdf';
                    embed.width = '100%';
                    embed.height = '500px';
                    previewContainer.appendChild(embed);
                }
            };

            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
