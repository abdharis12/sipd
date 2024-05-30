{{-- Modal Boostrap --}}
<div class="modal fade" id="modal-pegawai" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header c-header">
                <h4 class="modal-title">Tambah Data Pegawai</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="{{ route('pegawai.store') }}" method="post">
                    @csrf
                    <div class="card-body row g-3">

                        <div class="form-group col-md-12">
                            <label for="nip">NIP *</label>
                            <input type="text" id="nip" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old ('nip') }}" autofocus>
                            @error('nip')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label for="nama">Nama Lengkap *</label>
                            <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old ('nama') }}">
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="pangkat_gol">Pangkat/Gol</label>
                            <select id="pangkat_gol" name="pangkat_gol" class="form-control @error('pangkat_gol') is-invalid @enderror">
                                <option value="">-- Pilih Salah Satu --</option>
                                @foreach ($gol_pegawai as $item)
                                <option value="{{ $item->nama_golongan }} - {{ $item->golongan }}" {{ old('pangkat_gol') == $item->nama_golongan ? 'selected' : null }}>
                                    {{ $item->nama_golongan }} - ({{ $item->golongan }})
                                </option>
                                @endforeach
                            </select>
                            @error('pangkat_gol')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="jab_nama_jabatan">Jabatan</label>
                            <select id="jab_nama_jabatan" name="jab_nama_jabatan" class="form-control @error('jab_nama_jabatan') is-invalid @enderror">
                                <option value="">-- Pilih Salah Satu --</option>
                                @foreach ($jab_pegawai as $item)
                                <option value="{{ $item->nama_jabatan }}" {{ old('jab_nama_jabatan') == $item->nama_jabatan ? 'selected' : null }}>
                                    {{ $item->nama_jabatan }}
                                </option>
                                @endforeach
                            </select>
                            @error('jab_nama_jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label for="divisi_id">Divisi/Bidang</label>
                            <select id="divisi_id" name="divisi_id" class="form-control @error('divisi_id') is-invalid @enderror">
                                <option value="">-- Pilih Salah Satu --</option>
                                @foreach ($divisi as $item)
                                <option value="{{ $item->id }}" {{ old('divisi_id') == $item->kode_bidang ? 'selected' : null }}>
                                    {{ $item->kode_bidang }}
                                </option>
                                @endforeach
                            </select>
                            @error('divisi_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old ('alamat') }}</textarea>
                            @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label for="no_hp">No Handphone</label>
                            <input type="text" id="no_hp" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old ('no_hp') }}">
                            @error('no_hp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label for="email">Email</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">@</div>
                                </div>
                                <input type="text" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old ('email') }}">
                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                    </div><!-- /.card-body -->
                    <div class="form-group modal-footer justify-content-between">
                        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Kembali</a>
                        <input type="submit" value="Simpan Data Pegawai" class="btn btn-primary">
                    </div>
                </form>
            </div><!-- /.modal-body -->
        </div> <!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal-fade -->
<!-- Development with love by Abdul Haris -->
