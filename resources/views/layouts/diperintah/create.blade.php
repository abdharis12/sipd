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
  <!-- Content Header (Page header) -->

  <!-- Main content -->
  <section class="content">
    <div >
    <div class="row ml-3">
      <div class="col-12 mt-5">
        <div class="card card-primary" style="width: 100rem;">
          <div class="card-header c-header">
            <h3 class="card-title">{{ $tittle }}</h3>
          </div>

          <form action="{{ route('sppd.diperintah.store', $sppd->id) }}" method="post">
            @csrf
          <div class="card-body">

            <div class="row p-2">
                <div class="form-group col-md-3 select_box">
                  <label for="nama_diperintah">Pegawai yang Diperintah *</label>
                  <select data-live-search="true" id="nama_diperintah" name="nama_diperintah" class="form-control @error('nama_diperintah') is-invalid @enderror">
                    <option>-- Pilih Salah Satu --</option>
                    @foreach ($pegawai as $item)
                        <option value="{{ $item->nama }}" data-nip="{{ $item->nip }}" data-jabatan="{{ $item->jab_nama_jabatan }}" data-pangkat="{{ $item->pangkat_gol }}" {{ old('nama_diperintah') == $item->nama ? 'selected' : null }}>
                          {{ $item->nama }}
                        </option>
                    @endforeach
                  </select>
                  @error('nama_diperintah')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group col-md-3 ">
                    <label class="form-label">NIP</label>
                    <input name="nip_diperintah" id="nip_diperintah" class="form-control form-control-md input" type="text" readonly> <!-- Tambahkan atribut readonly -->
                </div>

                <div class="form-group col-md-3 ">
                    <label class="form-label">Jabatan</label>
                    <input name="jabatan_diperintah" id="jabatan_diperintah" class="form-control form-control-md input" type="text" readonly> <!-- Tambahkan atribut readonly -->
                </div>

                <div class="form-group col-md-3 ">
                    <label class="form-label">Pangkat/Golongan</label>
                    <input name="pangkat_gol_diperintah" id="pangkat_gol_diperintah" class="form-control form-control-md input" type="text" readonly> <!-- Tambahkan atribut readonly -->
                </div>
            </div>

            <div class="row p-2">
                <div class="form-group col-md-3 select_box">
                  <label for="gol_perjalanan_dinas">Golongan Perjalanan Dinas *</label>
                  <select id="gol_perjalanan_dinas"
                            name="gol_perjalanan_dinas"
                            class="form-control @error('gol_perjalanan_dinas') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        <option value="C1" {{ old('gol_perjalanan_dinas') == 'C1' ? 'selected' : '' }}>C1</option>
                        <option value="C2" {{ old('gol_perjalanan_dinas') == 'C2' ? 'selected' : '' }}>C2</option>
                        <option value="C3" {{ old('gol_perjalanan_dinas') == 'C3' ? 'selected' : '' }}>C3</option>
                  </select>
                  @error('gol_perjalanan_dinas')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group col-md-3">
                    <label for="uang_harian">Uang Harian *</label>
                    <input
                    type="text"
                    id="uang_harian"
                    name="uang_harian"
                    class="form-control @error('uang_harian') is-invalid @enderror"
                    value="{{ old ('uang_harian') }}"
                    autocomplete="off"
                    onkeypress="return number(event)"
                    data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true "
                    onkeyup="sum();">

                    @error('uang_harian')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group col-md-3 select_box">
                    <label for="selama_hari">Lama Perjalanan *</label>
                    <div class="d-flex">
                        @foreach ($diperintah as $item)
                            <input
                            value="{{ $item->sppd->lama_perjalanan }}"
                            name="selama_hari"
                            id="selama_hari"
                            class="form-control form-control-md input"
                            type="text"
                            aria-describedby="basic-addon2"
                            onkeyup="sum();"
                            readonly>
                        @endforeach
                        <div class="input-group-append">
                            <span class="input-group-text" id="basic-addon2">Hari</span>
                        </div>
                    </div>
                </div>

                <div class="form-group col-md-3">
                    <label for="total_uang_harian">Total Uang Harian *</label>
                    <input
                    type="text"
                    id="total_uang_harian"
                    name="total_uang_harian"
                    class="form-control @error('total_uang_harian') is-invalid @enderror"
                    value="{{ old ('total_uang_harian') }}"
                    autocomplete="off"
                    onkeypress="return number(event)"
                    data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true "
                    readonly>

                    @error('total_uang_harian')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="row p-2">
                <div class="form-group col-md-3 select_box">
                  <label for="transport_diperintah">Transportasi *</label>
                  <select id="transport_diperintah"
                            name="transport_diperintah"
                            class="form-control @error('transport_diperintah') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        <option value="Transportasi Udara" {{ old('transport_diperintah') == 'Transportasi Udara' ? 'selected' : '' }}>Transportasi Udara</option>
                        <option value="Transportasi Darat" {{ old('transport_diperintah') == 'Transportasi Darat' ? 'selected' : '' }}>Transportasi Darat</option>
                        <option value="Transportasi Laut" {{ old('transport_diperintah') == 'Transportasi Laut' ? 'selected' : '' }}>Transportasi Laut</option>
                  </select>
                  @error('transport_diperintah')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group col-md-3 select_box">
                  <label for="diperintah_kota_asal">Kota Asal *</label>
                  <select id="diperintah_kota_asal"
                            name="diperintah_kota_asal"
                            class="form-control @error('diperintah_kota_asal') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        <option value="Muara Enim" {{ old('diperintah_kota_asal') == 'Muara Enim' ? 'selected' : '' }}>Muara Enim</option>
                        <option value="Palembang" {{ old('diperintah_kota_asal') == 'Palembang' ? 'selected' : '' }}>Palembang</option>
                  </select>
                  <span class="form-text">* Kota asal dimana dilakukan perjalanan dinas menggunakan pesawat dan kapal</span>
                  @error('diperintah_kota_asal')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group col-md-3 select_box">
                  <label for="diperintah_kota_tujuan">Kota Tujuan *</label>
                  <select id="diperintah_kota_tujuan"
                            name="diperintah_kota_tujuan"
                            class="form-control @error('diperintah_kota_tujuan') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        @foreach ($transkot as $item)
                            <option value="{{ $item->kota_tujuan }}" data-transport="{{ $item->biaya_transportasi }}" {{ old('diperintah_kota_tujuan') == $item->kota_tujuan ? 'selected' : '' }}>
                                {{ $item->kota_tujuan }}
                            </option>
                        @endforeach
                  </select>
                  @error('diperintah_kota_tujuan')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group col-md-3">
                    <label for="acuan_biaya_biaya_transportasi">Biaya Transportasi *</label>
                    <input
                    type="text"
                    id="acuan_biaya_biaya_transportasi"
                    name="acuan_biaya_biaya_transportasi"
                    class="form-control @error('acuan_biaya_biaya_transportasi') is-invalid @enderror"
                    value="{{ old ('acuan_biaya_biaya_transportasi') }}"
                    autocomplete="off"
                    onkeypress="return number(event)"
                    data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true "
                    readonly>

                    @error('acuan_biaya_biaya_transportasi')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                    @enderror
                </div>

            </div>

            <div class="row p-2">
                <div class="form-group col-md-3 select_box">
                  <label for="tingkat_struktural_diperintah">Tingkat Struktural *</label>
                  <select id="tingkat_struktural_diperintah"
                            name="tingkat_struktural_diperintah"
                            class="form-control @error('tingkat_struktural_diperintah') is-invalid @enderror"
                            data-live-search="true">
                        <option value="">-- Pilih Salah Satu --</option>
                        @foreach ($tingkat as $item)
                            <option value="{{ $item->tingkat_jabatan_struktural }}" data-penginapan="{{ $item->biaya_penginapan }}" {{ old('tingkat_struktural_diperintah') == $item->tingkat_jabatan_struktural ? 'selected' : '' }}>
                                {{ $item->tingkat_jabatan_struktural }}
                            </option>
                        @endforeach
                  </select>
                  @error('tingkat_struktural_diperintah')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>

                <div class="form-group col-md-3">
                    <label for="acuan_biaya_penginapan">Biaya Penginapan *</label>
                    <input
                    type="text"
                    id="acuan_biaya_penginapan"
                    name="acuan_biaya_penginapan"
                    class="form-control @error('acuan_biaya_penginapan') is-invalid @enderror"
                    value="{{ old ('acuan_biaya_penginapan') }}"
                    autocomplete="off"
                    onkeypress="return number(event)"
                    data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true "
                    readonly>

                    @error('acuan_biaya_penginapan')
                    <div class="invalid-feedback">
                       {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group col-md-3 select_box">
                    <label for="malam_inap">Inap Per Malam *</label>
                    <div class="d-flex">

                            <input
                            name="malam_inap"
                            id="malam_inap"
                            class="form-control form-control-md input"
                            type="text"
                            aria-describedby="basic-addon2"
                            onkeyup="hitungTotalInap();">

                        <div class="input-group-append">
                            <span class="input-group-text" id="basic-addon2">Malam</span>
                        </div>
                    </div>
                </div>

                <div class="form-group col-md-3 select_box">
                    <label for="total_inap">Total Biaya Penginapan *</label>
                    <div class="d-flex">
                        <input
                        name="total_inap"
                        id="total_inap"
                        class="form-control form-control-md input"
                        type="text"
                        autocomplete="off"
                        onkeypress="return number(event)"
                        data-inputmask="'alias': 'numeric', 'prefix': 'Rp. ', 'digits': 2, 'groupSeparator': '.', 'autoGroup': true, 'digitsOptional': false, 'removeMaskOnSubmit': true, 'autoUnmask': true "
                        readonly>
                    </div>
                </div>

            </div>

          </div><!-- /.card-body -->
          <div class="card-footer">
            <div class="row justify-content-between">
                <div class="form-group">
                    <a href="{{ route('sppd.diperintah.index', $sppd->id) }}" class="btn btn-secondary">Kembali</a>
                    <input type="submit" value="Simpan Data" class="btn btn-primary">
                </div>
            </div>
           </div>
          </form>

        </div>  <!-- /.card -->
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container -->
  </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@endsection

@section('script')
{{-- Input mask uang harian --}}
<script>
    $(document).ready(function(){
        $('#uang_harian').inputmask()
        $('#total_inap').inputmask()
        $('#total_uang_harian').inputmask()
        $('#jumlah_diperintah').inputmask()
        $('#acuan_biaya_biaya_transportasi').inputmask()
        $('#acuan_biaya_penginapan').inputmask()
    });
</script>

{{-- function sum --}}
<script>
   function sum() {
    var uangHarian = parseInt(document.getElementById('uang_harian').value);
    var selamaHari = parseInt(document.getElementById('selama_hari').value);

    // Hitung total hanya jika uangHarian bukan 0
    var result = uangHarian !== 0 ? uangHarian * selamaHari : 0;

        if (!isNaN(result)) {
            document.getElementById('total_uang_harian').value = result;
        } else {
            alert("Terjadi kesalahan saat menghitung total uang harian.");
        }
    }
</script>

{{-- Lama inap --}}
{{-- <script>
        var txtFirstNumberValue = document.getElementById('selama_hari').value;
        var txtSecondNumberValue = 1;
        var result = parseInt(txtFirstNumberValue) - parseInt(txtSecondNumberValue);
        if (!isNaN(result)) {
            document.getElementById('malam_inap').value = result;
        }else {
            alert("Terjadi kesalahan saat menghitung inap per malam.");
        }
</script> --}}

{{-- total inap --}}
<script>
    // Fungsi untuk melakukan perkalian dan menampilkan hasil
    function hitungTotalInap() {
        var tingkatStruktural = document.getElementById('tingkat_struktural_diperintah');
        var acuanBiayaPenginapan = document.getElementById('acuan_biaya_penginapan');
        var malamInap = document.getElementById('malam_inap');
        var totalInap = document.getElementById('total_inap');

       var total = parseInt(acuanBiayaPenginapan.value) * parseInt(malamInap.value);

       if (!isNaN(total)) {
           document.getElementById('total_inap').value = total;
       }
    }
</script>


{{-- Inputan Otomatis kota tujuan --}}
<script>
    $(document).ready(function () {
        // Fungsi ini akan dipanggil saat pengguna memilih nama pengikut
        $('#diperintah_kota_tujuan').on('change', function () {
            // Dapatkan nilai yang dipilih oleh pengguna
            var selectedOption = $(this).find('option:selected');

            // Ambil nilai NIP, pangkat dan Jabatan dari atribut data
            var transport = selectedOption.data('transport');

            // Isi nilai NIP dan Jabatan ke input sesuai
            $('#acuan_biaya_biaya_transportasi').val(transport);
        });
    });
</script>

{{-- Inputan Otomatis biaya penginapan --}}
<script>
    $(document).ready(function () {
        // Fungsi ini akan dipanggil saat pengguna memilih nama pengikut
        $('#tingkat_struktural_diperintah').on('change', function () {
            // Dapatkan nilai yang dipilih oleh pengguna
            var selectedOption = $(this).find('option:selected');

            // Ambil nilai NIP, pangkat dan Jabatan dari atribut data
            var penginapan = selectedOption.data('penginapan');

            // Isi nilai NIP dan Jabatan ke input sesuai
            $('#acuan_biaya_penginapan').val(penginapan);
        });
    });
</script>
@endsection

<!-- Development with love by Abdul Haris -->

