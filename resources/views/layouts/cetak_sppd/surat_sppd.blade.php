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
                        Cetak - Simpan SPPD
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
                            <table class="table table-borderless">
                                <tr>
                                    <td style="width: 30%">
                                        <center>
                                            <img src="{{ asset ('/img/me.png') }}" alt="Bepanda-ME" height="150" width="200">
                                        </center>
                                    </td>
                                    <td style="width: 70%">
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

                            <table class="table table-borderless">
                                <tr>
                                    <td style="width: 50%"></td>
                                    <td style="width: 12%">Lembar Ke</td>
                                    <td style="width: 1%">:</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Nomor</td>
                                    <td>:</td>
                                    <td>{{ $sppds->full_no_sppd }}</td>
                                </tr>
                            </table>

                            <table class="table table-borderless">
                                <tr>
                                    <td colspan="2" class="judul_sppd">
                                        <u>SURAT PERINTAH PERJALANAN DINAS</u><br>
                                        (SPPD)
                                    </td>
                                </tr>
                            </table>

                            {{-- table with border --}}
                            <table class="table table-bordered mt-2">
                                <tr>
                                    <td style="width: 1%">1.</td>
                                    <td colspan="2">Pegawai yang memberi perintah</td>
                                    <td style="width: 52%">{{ $sppds->memerintah_pegawai_nama }}</td>
                                </tr>

                                <tr>
                                    <td style="width: 1%">2.</td>
                                    <td colspan="2">Nama / NIP Pegawai yang diperintah</td>
                                    @foreach ($sppds->diperintahs as $item)
                                    <td style="width: 52%">{{ $item->nama_diperintah }} <br> {{ $item->nip_diperintah }}</td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <td style="width: 1%">3.</td>
                                    <td style="width: 1%">
                                        a. <br>
                                        b. <br>
                                        c.
                                    </td>
                                    <td>
                                        Pangkat dan Golongan Menurut PP No. 6 Tahun 1977 <br>
                                        Jabatan <br>
                                        Tingkat menurut peraturan Perjalanan Dinas
                                    </td>
                                    <td style="width: 52%">
                                        {{ $sppds->diperintahs->pluck('pangkat_gol_diperintah')->implode('<br>') }}<br>
                                        {{ $sppds->diperintahs->pluck('jabatan_diperintah')->implode('<br>') }}<br>
                                        {{ $sppds->tingkat_perjalanan_dinas }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 1%">4.</td>
                                    <td colspan="2">Maksud Perjalanan Dinas</td>
                                    <td style="width: 52%">{{ $sppds->maksud }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 1%">5.</td>
                                    <td colspan="2">Alat angkut yang digunakan</td>
                                    <td style="width: 52%">Kendaraan Dinas {{ $sppds->kendaraan }}</td>
                                </tr>

                                <tr>
                                    <td style="width: 1%">6.</td>
                                    <td style="width: 1%">
                                        a. <br>
                                        b.
                                    </td>
                                    <td>
                                        Tempat berangkat <br>
                                        Tempat tujuan <br>
                                    </td>
                                    <td style="width: 52%">
                                        {{ $sppds->tempat_berangkat }} <br>
                                        {{ $sppds->tempat_tujuan }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 1%">7.</td>
                                    <td style="width: 1%">
                                        a. <br>
                                        b. <br>
                                        c.
                                    </td>
                                    <td>
                                        Lamanya Perjalanan Dinas <br>
                                        Tanggal berangkat <br>
                                        Tanggal harus kembali
                                    </td>
                                    <td style="width: 52%">
                                        {{ $sppds->lama_perjalanan }} Hari<br>
                                        {{ $sppds->tgl_berangkat->translatedFormat('d F Y') }} <br>
                                        {{ $sppds->tgl_kembali->translatedFormat('d F Y') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 1%">
                                        8.
                                    </td>
                                    <td colspan="2">
                                        <center>Pengikut/Nama</center>
                                    </td>
                                    <td style="width: 52%">
                                        <center>Jabatan</center>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 1%"></td>
                                    <td colspan="2" class="pengikut_alert">
                                        @foreach ($sppds->pengikuts as $key => $item)
                                        {{ chr($key + 97) }}. {{ $item->nama_pengikut }}<br>
                                        @endforeach
                                    </td>
                                    <td style="width: 52%">
                                        @foreach ($sppds->pengikuts as $item)
                                        {{ $item->jabatan_pengikut }}<br>
                                        @endforeach
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 3%">
                                        9.
                                    </td>
                                    <td colspan="2">
                                        <center>Pembebanan Anggaran</center>
                                    </td>
                                    <td style="width: 50%"></td>
                                </tr>

                                <tr>
                                    <td style="width: 1%"></td>
                                    <td>
                                        a. <br>
                                        b.
                                    </td>
                                    <td>
                                        Instansi<br>
                                        Kode Rekening
                                    </td>
                                    <td style="width: 52%">
                                        Bapenda Kabupaten Muara Enim <br>
                                        {{ $sppds->kegiatan_kode_rek }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 3%">
                                        10.
                                    </td>
                                    <td style="width: 45%" colspan="2">
                                        Keterangan lain-lain
                                    </td>
                                    <td style="width: 49%">
                                        {{ $sppds->ket }}
                                    </td>
                                </tr>
                            </table>
                            {{-- end table with border --}}

                            <table class="table table-borderless">
                                <tr>
                                    <td></td>
                                    <td style="width: 40%">
                                        Dikeluarkan di Muara Enim <br>
                                        Pada Tanggal {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }} <br>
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