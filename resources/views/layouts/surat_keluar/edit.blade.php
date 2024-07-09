@extends('main')
@section('main-content')
@include('partials.navbar')
@include('partials.sidebar')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="container">
            <div class="row">
                <div class="col-12 mt-5">
                    <div class="card card-primary">
                        <div class="card-header c-header">
                            <h3 class="card-title">{{ $tittle }}</h3>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('surat_masuk.update', $surat_masuk->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="nomor_surat">No. Surat *</label>
                                            <input type="text" id="nomor_surat" name="nomor_surat" class="form-control @error('nomor_surat') is-invalid @enderror" value="{{ old ('nomor_surat', $surat_masuk->nomor_surat) }}" autofocus>
                                            @error('nomor_surat')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="tanggal_surat">Tanggal *</label>
                                            <div class="input-group">
                                                <input type="text" id="tanggal_surat" name="tanggal_surat" class="my-form-control @error('tanggal_surat') is-invalid @enderror" value="{{ old ('tanggal_surat', $surat_masuk->tanggal_surat) }}">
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
                                            <input type="text" id="pengirim" name="pengirim" class="form-control @error('pengirim') is-invalid @enderror" value="{{ old ('pengirim', $surat_masuk->pengirim) }}">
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
                                                <option value="Penting" {{ old('status', $surat_masuk->status) == 'Penting' ? 'selected' : '' }}>Penting</option>
                                                <option value="Biasa" {{ old('status', $surat_masuk->status) == 'Biasa' ? 'selected' : '' }}>Biasa</option>
                                                <option value="Pengumuman" {{ old('status', $surat_masuk->status) == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                                <option value="Memo" {{ old('status', $surat_masuk->status) == 'Memo' ? 'selected' : '' }}>Memo</option>
                                                <option value="Nota Dinas" {{ old('status', $surat_masuk->status) == 'Nota Dinas' ? 'selected' : '' }}>Nota Dinas</option>
                                                <option value="Edaran" {{ old('status') == 'Edaran' ? 'selected' : '' }}>Edaran</option>
                                                <option value="Risalah Rapat" {{ old('status', $surat_masuk->status) == 'Risalah Rapat' ? 'selected' : '' }}>Risalah Rapat</option>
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
                                        <textarea type="text" id="perihal" name="perihal" class="form-control @error('perihal') is-invalid @enderror">{{ old('perihal', $surat_masuk->perihal) }}</textarea>
                                        @error('perihal')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div>
                                        <div class="form-group">
                                            <label for="lampiran" class="upload-lampiran"><i class="bi bi-cloud-plus-fill"></i>Unggah Lampiran
                                                <input type="file" class="form-control @error('lampiran') is-invalid @enderror" name="lampiran" id="lampiran" accept="image/*, application/pdf">
                                            </label>
                                            @error('lampiran')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror

                                            <div id="preview-container" class="mt-3">
                                                @if($surat_masuk->lampiran)
                                                @if(Str::endsWith($surat_masuk->lampiran, ['.jpg', '.jpeg', '.png']))
                                                <img src="{{ asset('storage/' . $surat_masuk->lampiran) }}" class="img-fluid img-thumbnail mt-2">
                                                @elseif(Str::endsWith($surat_masuk->lampiran, '.pdf'))
                                                <iframe src="{{ asset('storage/' . $surat_masuk->lampiran) }}" width="100%" height="500px"></iframe>
                                                @endif
                                                @endif
                                            </div>
                                        </div> <!-- /.form-group -->
                                        <div class="small font-italic text-muted">JPG atau PNG maximal ukuran 10 MB</div>
                                    </div>
                                </div><!-- /.card-body -->

                                <div class="form-group modal-footer justify-content-between">
                                    <a href="{{ route('surat_masuk.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Simpan Data Surat Masuk" class="btn btn-primary">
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
@endsection

@section('script')
<!-- Preview Image -->
<x-scriptEditPreview />
@endsection

<!-- Development with love by Abdul Haris -->