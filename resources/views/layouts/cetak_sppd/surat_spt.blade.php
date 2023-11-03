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
            Cetak - Simpan SPT
          </button>
          <a href="{{ route('cetak_sppd.index') }}" type="button" class="btn btn-outline-primary float-right mr-2">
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
                <table class="table table-borderless">
                  <tr>
                    <td style="width: 30%">
                      <center>
                          <img src="{{ asset ('/img/me.png') }}" alt="Bepanda-ME" height="150" width="200">
                      </center>
                    </td>
                    <td  style="width: 70%">
                        <center>
                            <font size="5"><b>PEMERINTAH KABUPATEN MUARA ENIM</b></font><br>
                            <font size="6"><b>BADAN PENDAPATAN DAERAH</b></font><br>
                            <font size="3">Jl. Tjiek Agoes Kiemas No. 456 Komp. Perkantoran</font><br>
                            <font size="3">Tlp : 0211-586488 Fax : 20455-5244</font><br>
                        </center>
                    </td>
                  </tr>
                  <tr>
                      <td colspan="2">
                        <hr class="garis">
                        <hr class="garis2">
                      </td>
                  </tr>
                </table>

                <table class="table table-borderless mb-4">
                  <tr>
                    <td colspan="2" class="judul_sppd">SURAT PERINTAH TUGAS<br>Nomor : {{ $sppds->no_sppd }}</td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td style="width: 9%">Dasar</td>
                    <td style="width: 1%">:</td>
                    <td style="width: 90%" class="dasar_alert">
                        @foreach ($sppds->dasar as $item)
                          <table class="table no-gap-table">
                            <tr>
                                <td style="width: 1%">
                                  {{ $loop->iteration }}. <br>
                                </td>
                                <td style="width: 99%" class="dasar_alert">
                                  {{ $item->dasar }}<br>
                                </td>
                            </tr>
                          </table>
                        @endforeach                      
                    </td>
                  </tr>
                </table>

                {{-- <table class="table table-borderless">
                  <tr>
                    <td style="width: 9%">Dasar</td>
                    <td style="width: 1%">:</td>
                    <td style="width: 90%">
                      @php
                        $isEmpty = true; // Inisialisasi variabel untuk mengecek data dasar kosong
                      @endphp
                      @foreach ($sppds->dasar as $item)
                        <table class="table no-gap-table">
                          <tr>
                            <td style="width: 1%">
                              {{ $loop->iteration }}. <br>
                            </td>
                            <td style="width: 99%">
                              {{ $item->dasar }}<br>
                            </td>
                          </tr>
                        </table>
                        @php
                          if (!empty(trim($item->dasar))) {
                            $isEmpty = false; // Ubah variabel jika ada data dasar yang tidak kosong
                          }
                        @endphp
                      @endforeach
                
                      @if ($isEmpty)
                        <script>
                          document.addEventListener("DOMContentLoaded", function() {
                            Swal.fire({
                              icon: 'warning', // Ubah ikon menjadi 'warning'
                              title: 'Peringatan!', // Ubah judul menjadi 'Peringatan!'
                              text: 'Dasar SPT tidak boleh kosong.'
                            }).then(function() {
                                window.location.href = '/sppd'; // Pengalihan ke halaman setelah alert ditutup
                              });
                          });
                        </script>
                      @endif
                    </td>
                  </tr>
                </table> --}}

                <table class="table table-borderless">
                  <tr>
                    <td colspan="2" class="judul_sppd">MEMERINTAHKAN</td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td style="width: 9%">Kepada</td>
                    <td style="width: 1%">:</td>
                    <td>
                      <table class="table no-gap-table">
                        <td style="width: 9%">
                          Nama <br>
                          Pangkat/Gol <br>
                          Jabatan
                        </td>
                     
                        <td style="width: 1%">
                          : <br>
                          : <br>
                          :
                        </td>
                     
                        <td style="width: 90%">
                          {{ $sppds->diperintah_pegawai_nama }}<br>
                          {{ $pegawais->pangkat_gol }} <br>
                          {{ $pegawais->jab_nama_jabatan }}
                        </td>
                      </table>
                    </td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td colspan="2"></td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td style="width: 9%">Untuk</td>
                    <td style="width: 1%">:</td>
                    <td style="width: 90%" class="pl-3">{{ $sppds->maksud }}</td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td colspan="2"></td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td style="width: 23%">Lama Perjalanan Dinas</td>
                    <td style="width: 1%">:</td>
                    <td style="width: 76%">{{ $sppds->lama_perjalanan }} tanggal, {{ $sppds->tgl_berangkat->translatedFormat('d') }}-{{ $sppds->tgl_kembali->translatedFormat('d F Y') }}</td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td colspan="2"></td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td style="width: 8%">Pengikut</td>
                    <td style="width: 1%">:</td>
                    <td>
                      @foreach ($sppds->pengikuts as $item)
                      <table class="table no-gap-table">
                        <tr>
                          <td style="width: 13%">
                              Nama <br> 
                              NIP <br> 
                              Jabatan
                          </td>
                          <td style="width: 1%">
                              : <br>
                              : <br>
                              :  
                          </td>
                          <td style="width: 85%">
                              {{ $item->nama_pengikut }} <br>
                              {{ $item->nip_pengikut }} <br>
                              {{ $item->jabatan_pengikut }}
                          </td>
                        </tr>
                      </table>
                      @endforeach
                    </td>
                  </tr>
                </table>  

                <table class="table table-borderless">
                  <tr>
                    <td style="width: 65%"></td>
                    <td style="width: 15%">
                      Ditetapkan di <br>
                      Pada tanggal
                    </td>
                    <td style="width: 20%">
                      : Muara Enim <br>
                      : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </td>
                  </tr>
                </table>

                <table class="table table-borderless">
                  <tr>
                    <td></td>
                    <td style="width: 35%">
                      <b>Kepala Badan Pendapatan Daerah</b> <br>
                      <b>Kabupaten Muara Enim</b> <br>
                      <br>
                      <br>
                      <br>
                      <br>
                      <br>
                      <strong><b><u>{{ $kabans->nama }}</u></b></strong><br>
                      {{ $kabans->pangkat_gol }}<br>
                      NIP : {{ $kabans->nip }}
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