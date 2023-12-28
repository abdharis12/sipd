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
                            <form action="{{ route('sppd.rincian_biaya.store', $sppd->id) }}" method="post">
                              @csrf
                              <div class="card-body row g-3">

                                  <div class="form-group col-md-12">
                                      <label for="acuan_gol_pd">Golongan Perjalanan Dinas *</label>

                                      <select id="acuan_gol_pd" name="acuan_gol_pd" class="form-control @error('acuan_gol_pd') is-invalid @enderror">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          @foreach ($acuan_biaya as $item)
                                              <option value="{{ $item->gol_perjalanan_dinas }}" {{ old('acuan_gol_pd') == $item->gol_perjalanan_dinas ? 'selected' : null }} data-biaya_penginapan="{{ $item->biaya_penginapan }}">
                                                  {{ $item->gol_perjalanan_dinas}}
                                              </option>
                                          @endforeach
                                      </select>

                                      @error('acuan_gol_pd')
                                          <div class="invalid-feedback">
                                          {{ $message }}
                                          </div>
                                      @enderror
                                  </div>

                                  <div class="form-group">
                                      <label class="form-label">Biaya Penginapan</label>
                                      <input name="biaya_inap" id="biaya_inap" class="form-control form-control-lg input" type="text" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true " readonly> <!-- Tambahkan atribut readonly -->
                                  </div>

                                  <div class="form-group col-md-12">
                                      <label for="uang_harian">Uang Harian *</label>
                                      <input type="text" id="uang_harian" name="uang_harian" class="form-control @error('uang_harian') is-invalid @enderror" value="{{ old ('uang_harian') }}">
                                      @error('uang_harian')
                                      <div class="invalid-feedback">
                                      {{ $message }}
                                      </div>
                                      @enderror
                                  </div>

                                  <div class="form-group col-md-12">
                                      <label for="hari">Hari *</label>
                                      <input type="text" id="hari" name="hari" class="form-control @error('hari') is-invalid @enderror" value="{{ old ('hari') }}">
                                          @error('hari')
                                          <div class="invalid-feedback">
                                          {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                                  <div class="form-group col-md-12">
                                      <label for="persen">Persentase *</label>
                                      <input type="text" id="persen" name="persen" class="form-control @error('persen') is-invalid @enderror" value="{{ old ('persen') }}">
                                          @error('persen')
                                          <div class="invalid-feedback">
                                          {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                                  <div class="form-group col-md-12">
                                      <label for="jumlah">Jumlah</label>
                                      <input type="text" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old ('jumlah') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                                      @error('jumlah')
                                      <div class="invalid-feedback">
                                          {{ $message }}
                                      </div>
                                      @enderror
                                  </div>

                                  <div class="form-group col-md-12">
                                      <label for="biaya_kendaraan">Biaya Kendaraan</label>
                                      <input type="text" id="biaya_kendaraan" name="biaya_kendaraan" class="form-control @error('biaya_kendaraan') is-invalid @enderror" value="{{ old ('biaya_kendaraan') }}" autocomplete="off" onkeypress="return number(event)" data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true ">
                                      @error('biaya_kendaraan')
                                      <div class="invalid-feedback">
                                          {{ $message }}
                                      </div>
                                      @enderror
                                  </div>

                                  <div class="form-group col-md-6">
                                      <label for="nama_yang_berpergian">Pegawai Yang Berpergian *</label>

                                      <select id="nama_yang_berpergian" name="nama_yang_berpergian" class="form-control @error('nama_yang_berpergian') is-invalid @enderror">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          @foreach ($pegawai as $item)
                                              <option value="{{ $item->nama }}" {{ old('nama_yang_berpergian') == $item->nama ? 'selected' : null }}>
                                                  {{ $item->nama}}
                                              </option>
                                          @endforeach
                                      </select>

                                          @error('nama_yang_berpergian')
                                          <div class="invalid-feedback">
                                              {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                                  <div class="form-group col-md-6">
                                      <label for="pangkat_yang_berpergian">Pangkat / Tempat Kedudukan *</label>

                                      <select id="pangkat_yang_berpergian" name="pangkat_yang_berpergian" class="form-control @error('pangkat_yang_berpergian') is-invalid @enderror">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          @foreach ($golongan as $item)
                                              <option value="{{ $item->nama_golongan }}" {{ old('pangkat_yang_berpergian') == $item->nama_golongan ? 'selected' : null }}>
                                                  {{ $item->nama_golongan}}
                                              </option>
                                          @endforeach
                                      </select>

                                          @error('pangkat_yang_berpergian')
                                          <div class="invalid-feedback">
                                              {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                                  <div class="form-group col-md-6">
                                      <label for="nama_menyetujui">Pegawai Menyetujui *</label>

                                      <select id="nama_menyetujui" name="nama_menyetujui" class="form-control @error('nama_menyetujui') is-invalid @enderror">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          @foreach ($pegawai as $item)
                                              <option value="{{ $item->nama }}" {{ old('nama_menyetujui') == $item->nama ? 'selected' : null }}>
                                                  {{ $item->nama}}
                                              </option>
                                          @endforeach
                                      </select>

                                          @error('nama_menyetujui')
                                          <div class="invalid-feedback">
                                              {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                                  <div class="form-group col-md-6">
                                      <label for="nama_menerima">Pegawai Menerima *</label>

                                      <select id="nama_menerima" name="nama_menerima" class="form-control @error('nama_menerima') is-invalid @enderror">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          @foreach ($pegawai as $item)
                                              <option value="{{ $item->nama }}" {{ old('nama_menerima') == $item->nama ? 'selected' : null }}>
                                                  {{ $item->nama}}
                                              </option>
                                          @endforeach
                                      </select>

                                          @error('nama_menerima')
                                          <div class="invalid-feedback">
                                              {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                                  <div class="form-group col-md-6">
                                      <label for="nama_bendahara">Bendahara Pengeluaran *</label>

                                      <select id="nama_bendahara" name="nama_bendahara" class="form-control @error('nama_bendahara') is-invalid @enderror">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          @foreach ($pegawai as $item)
                                              <option value="{{ $item->nama }}" {{ old('nama_bendahara') == $item->nama ? 'selected' : null }}>
                                                  {{ $item->nama}}
                                              </option>
                                          @endforeach
                                      </select>

                                          @error('nama_bendahara')
                                          <div class="invalid-feedback">
                                              {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                                  <div class="form-group col-md-6">
                                      <label for="nama_verifikator">Pegawai Verifikasi *</label>

                                      <select id="nama_verifikator" name="nama_verifikator" class="form-control @error('nama_verifikator') is-invalid @enderror">
                                          <option value="">-- Pilih Salah Satu --</option>
                                          @foreach ($pegawai as $item)
                                              <option value="{{ $item->nama }}" {{ old('nama_verifikator') == $item->nama ? 'selected' : null }}>
                                                  {{ $item->nama}}
                                              </option>
                                          @endforeach
                                      </select>

                                          @error('nama_verifikator')
                                          <div class="invalid-feedback">
                                              {{ $message }}
                                          </div>
                                          @enderror
                                  </div>

                              </div><!-- /.card-body -->

                            <div class="form-group modal-footer justify-content-between">
                              <a href="{{ route('sppd.rincian_biaya.index', $sppd->id) }}" class="btn btn-secondary">Kembali</a>
                              <input type="submit" value="Tambah Data" class="btn btn-primary">
                            </div>
                            </form>
                        </div>
                    </div>  <!-- /.card -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@endsection

@section('script')
    <script>
        $(document).ready(function () {
            // Fungsi ini akan dipanggil saat pengguna memilih nama pengikut
            $('#acuan_gol_pd').on('change', function () {
                // Dapatkan nilai yang dipilih oleh pengguna
                var selectedOption = $(this).find('option:selected');

                // Ambil nilai dari atribut data
                var biaya_penginapan = selectedOption.data('biaya_penginapan');

                // Isi nilai ke input sesuai
                $('#biaya_inap').val(biaya_penginapan);
            });
        });
    </script>
@endsection

  <!-- Development with love by Abdul Haris -->

