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
    <!-- Main content -->
    <section class="content">
        <div class="container">
            <div class="row">
                <div class="col-12 mt-5">
                    <div class="card card-primary">
                        <div class="card-header c-header">
                            <h3 class="card-title">Edit Data Pegawai</h3>
                        </div>

                        <form action="{{ route('pegawai.update', $pegawai->id) }}" method="post">
                            @method('PUT')
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nip">NIP *</label>
                                    <input value="{{ old ('nip', $pegawai->nip) }}" type="text" id="nip" name="nip" class="form-control @error('nip') is-invalid @enderror" autofocus>
                                    @error('nip')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="nama">Nama Lengkap *</label>
                                    <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old ('nama', $pegawai->nama) }}">
                                    @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="pangkat_gol">Pangkat/Gol</label>
                                    <select id="pangkat_gol" name="pangkat_gol" class="form-control @error('pangkat_gol') is-invalid @enderror">
                                        <option>-- Pilih Salah Satu --</option>
                                        @foreach ($golongan_peg as $item)
                                        <option value="{{ $item->nama_golongan }} - {{ $item->golongan }}" {{ old('pangkat_gol', $pegawai->pangkat_gol) == $item->nama_golongan . ' - ' . $item->golongan ? 'selected' : null }}>
                                            {{ $item->nama_golongan }} - {{ $item->golongan }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('pangkat_gol')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="jab_nama_jabatan">Jabatan</label>
                                    <select id="jab_nama_jabatan" name="jab_nama_jabatan" class="form-control @error('jab_nama_jabatan') is-invalid @enderror">
                                        <option>-- Pilih Salah Satu --</option>
                                        @foreach ($jabatan_peg as $item)
                                        <option value="{{ $item->nama_jabatan }}" {{ old('jab_nama_jabatan', $pegawai->jab_nama_jabatan) == $item->nama_jabatan ? 'selected' : null }}>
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

                                <div class="form-group">
                                    <label for="divisi_id">Divisi/Bidang</label>
                                    <select id="divisi_id" name="divisi_id" class="form-control @error('divisi_id') is-invalid @enderror">
                                        <option>-- Pilih Salah Satu --</option>
                                        @foreach ($divisi_peg as $item)
                                        <option value="{{ $item->id }}" {{ old('divisi_id', $pegawai->divisi_id) == $item->id ? 'selected' : null }}>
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

                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old ('alamat', $pegawai->alamat) }}</textarea>
                                    @error('alamat')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="no_hp">No Handphone</label>
                                    <input type="text" id="no_hp" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old ('no_hp', $pegawai->no_hp) }}">
                                    @error('no_hp')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old ('email', $pegawai->email) }}">
                                    @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group justify-content-between">
                                    <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Kembali</a>
                                    <input type="submit" value="Simpan Data" class="btn btn-primary">
                                </div>
                            </div><!-- /.card-body -->

                    </div> <!-- /.card -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
</form>
@endsection
<!-- Development with love by Abdul Haris -->
