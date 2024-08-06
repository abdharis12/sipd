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
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h4>{{ $tittle }}</h4>
        </div>
        <div class="col-sm-6">
          <button class="btn btn-info float-right mr-2" onclick="printData()">
            <i class="bi bi-printer-fill pr-2"></i>
            Cetak - Simpan Lampiran
          </button>
          <a href="{{ route('cetak_surat.index') }}" type="button" class="btn btn-outline-primary float-right mr-2">
            <i class="bi bi-arrow-left-circle pr-2"></i>
            Kembali
          </a>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <!-- /.card -->
          <div class="card" id="dataToPrint">
            <!-- /.card-header -->
            <div class="card-body">

                <table class="table table-borderless lam">
                  <tr>
                    <td style="width: 50%"></td>
                    <td style="width: 20%">SPPD No.</td>
                    <td style="width: 1%">:</td>
                    <td>{{ $sppds->full_no_sppd }}</td>
                  </tr>
                  <tr>
                    <td></td>
                    <td>
                        Berangkat dari <br>
                        (tempat kedudukan)
                    </td>
                    <td class="align-bottom">:</td>
                    <td class="align-bottom">{{ $sppds->tempat_berangkat }}</td>
                  </tr>
                  <tr>
                    <td></td>
                    <td>Pada tanggal</td>
                    <td>:</td>
                    <td>{{ $sppds->tgl_berangkat->translatedFormat('d F Y') }}</td>
                  </tr>
                  <tr>
                    <td></td>
                    <td>Ke.</td>
                    <td>:</td>
                    <td>{{ $sppds->tempat_tujuan }}</td>
                  </tr>
                </table>


                {{-- table with border --}}
                <table class="table table-bordered mt-4">
                  <tr>
                    <td style="width: 2%">I</td>
                    <td style="width: 15%">Tiba di</td>
                    <td style="width: 1%">:</td>
                    <td></td>
                    <td style="width: 20%">Berangkat dari</td>
                    <td style="width: 1%">:</td>
                    <td></td>
                  </tr>
                  <tr>
                    <td></td>
                    <td>Pada tanggal</td>
                    <td>:</td>
                    <td></td>
                    <td>Ke</td>
                    <td>:</td>
                    <td></td>
                  </tr>
                  <tr>
                    <td></td>
                    <td>Kepala</td>
                    <td>:</td>
                    <td></td>
                    <td>Pada tanggal</td>
                    <td>:</td>
                    <td></td>
                  </tr>
                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>Kepala</td>
                    <td>:</td>
                    <td></td>
                  </tr>
                  <tr>
                    <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                  </tr>
                  <tr>
                    <td></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                  </tr>
                  <tr>
                    <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                  </tr>
                  <tr>
                    <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                  </tr>
                </table>

                <table class="table table-bordered mt-2">
                    <tr>
                      <td style="width: 2%">II</td>
                      <td style="width: 15%">Tiba di</td>
                      <td style="width: 1%">:</td>
                      <td></td>
                      <td style="width: 20%">Berangkat dari</td>
                      <td style="width: 1%">:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>Pada tanggal</td>
                      <td>:</td>
                      <td></td>
                      <td>Ke</td>
                      <td>:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>Kepala</td>
                      <td>:</td>
                      <td></td>
                      <td>Pada tanggal</td>
                      <td>:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td>Kepala</td>
                      <td>:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                    <tr>
                      <td></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                    <tr>
                      <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                    <tr>
                      <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                </table>

                <table class="table table-bordered mt-2">
                    <tr>
                      <td style="width: 2%">III</td>
                      <td style="width: 15%">Tiba di</td>
                      <td style="width: 1%">:</td>
                      <td></td>
                      <td style="width: 20%">Berangkat dari</td>
                      <td style="width: 1%">:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>Pada tanggal</td>
                      <td>:</td>
                      <td></td>
                      <td>Ke</td>
                      <td>:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>Kepala</td>
                      <td>:</td>
                      <td></td>
                      <td>Pada tanggal</td>
                      <td>:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td>Kepala</td>
                      <td>:</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                    <tr>
                      <td></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                    <tr>
                      <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                    <tr>
                      <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td>
                    </tr>
                </table>
                {{-- end table with border --}}

                <table class="table table-borderless mt-4 ttd">
                    <tr>
                        <td style="width: 50%"></td>
                        <td style="width: 2%">IV</td>
                        <td style="width: 15%">Tiba kembali di</td>
                        <td style="width: 1%">:</td>
                        <td>Muara Enim</td>
                      </tr>
                      <tr>
                        <td></td>
                        <td></td>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
                      </tr>
                      <tr>
                        <td></td>
                        <td></td>
                        <td colspan="3">
                            Telah diperiksa. dengan keterangan bahwa perjalanan tersebut diatas<br>
                            benar dilakukan atas perintahnya dan semata-mata untuk kepentingan<br>
                            jabatan dalam waktu yang sesingkat-singkatnya.
                        </td>
                      </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td style="width: 55%"></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                      <b>Kepala Badan Pendapatan Daerah</b> <br>
                      <b>Kabupaten Muara Enim</b> <br>
                      <br>
                      <br>
                      <br>
                      <br>
                      <br>
                      <strong><b><u>{{ $kabans->memerintahPegawai->nama }}</u></b></strong><br>
                      {{ $kabans->memerintahPegawai->pangkat_gol }}<br>
                      NIP : {{ $kabans->memerintahPegawai->nip }}

                    </td>
                  </tr>
                </table>

                <table class="table table-bordered">
                    <tr>
                        <td style="width: 2%">V</td>
                        <td>CATATAN LAIN-LAIN</td>
                    </tr>
                </table>

                <table class="table table-borderless">
                    <tr>
                        <td style="width: 2%">VI</td>
                        <td>PERHATIAN</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td style="text-align: justify">
                            Pejabat yang berwenang menerbitkan SPPD. pegawai yang melakukan perjalanan dinas. para
                            pejabat yang mengesahkan tanggal berangkat/tiba serta Bendaharawan bertanggung jawab
                            berdasarkan peraturan-peraturan Keuangan Negara apabila Negara mendapat rugi akibat
                            kesalahan, kealpaannya.
                        </td>
                    </tr>
                </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
  function printData() {
      var printContents = document.getElementById("dataToPrint").innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      window.print();
      document.body.innerHTML = originalContents;
  }
</script>

@endsection
<!-- Development with love by Abdul Haris -->


