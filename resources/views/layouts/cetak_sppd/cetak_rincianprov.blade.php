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
                        Cetak - Simpan Rincian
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

                            <table class="table table-borderless mt-4">
                                <tr>
                                    <td colspan="3" style="text-align: center"><b>RINCIAN PERJALANAN DINAS</b></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td style="width: 6%">Nomor : </td>
                                    <td style="width: 40%">
                                        Biaya Perjalanan Dinas an. @foreach ($sppds->diperintahs as $item)
                                        {{ $item->nama_diperintah }}
                                        @endforeach dan Pengikut, Sesuai dengan Surat Perintah Perjalanan Dinas Kepala Badan Pendapatan Daerah Kabupaten Muara Enim Nomor :
                                        {{ $sppds->full_no_sppd }} Tanggal {{ $sppds->tgl_surat->translatedFormat('d F Y') }} yang akan dipertangungjawabkan kemudian.
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td>Perjalanan Dinas - Dalam Kabupaten - Luar Kabupaten - Luar Provinsi</td>
                                </tr>
                            </table>


                            <!-- table with border -->
                            <table class="table table-bordered mt-4">
                                <thead>
                                    <tr>
                                        <td style="width: 2%"><b>No</b></td>
                                        <td style="width: 15%"><b>Yang Berpergian / NIP</b></td>
                                        <td style="width: 8%"><b>No Rek Bank</b></td>
                                        <td style="width: 15%"><b>Pangkat/Tempat Kedudukan</b></td>
                                        <td style="width: 15%"><b>Golongan Perjalanan Dinas</b></td>
                                        <td style="width: 15%"><b>Uang Harian Selama /Hari</b></td>
                                        <td><b>Jumlah (Rp)</b></td>
                                        <td><b>Tanda Tangan</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($sppds->rincianProv->isEmpty())
                                        <tr>
                                            <td colspan="8" style="text-align: center">Tidak ada rincian perjalanan dinas yang tersedia.</td>
                                        </tr>
                                    @else
                                    @php
                                        $iteration = 0;
                                        $grandtotal = 0;
                                    @endphp
                                    @foreach ($sppds->rincianProv as $item)
                                    @php $iteration++; @endphp
                                    <tr>
                                        <td>{{ $iteration }}</td>
                                        <td><b>{{ $item->nama }}</b></td>
                                        <td>{{ $item->no_rek }}</td>
                                        <td>{{ $item->golongan }}</td>
                                        <td>{{ $item->gol_perjalanan_dinas }}</td>
                                        <td>{{ Str::rp($item->uang_harian) }} x {{ $item->selama_hari }} Hari</td>
                                        <td><b>{{ Str::rp($item->total_uang_harian) }}</b></td>
                                        <td>
                                            {{ $iteration }}
                                            <span class="signature-line"></span>
                                        </td>
                                    </tr>

                                    <!-- Row Penginapan -->
                                    <tr>
                                        <td></td>
                                        <td colspan="5"><b>Penginapan</b></td>
                                        <td>
                                            <b>{{ Str::rp($item->total_inap) }}</b>
                                        </td>
                                    </tr>

                                    <!-- Row Transportasi -->
                                    <tr></tr>
                                        <td></td>
                                        <td colspan="5">
                                            Biaya {{ $item->transport->jenis_transportasi }} {{ $item->transport->kota_asal }} - {{ $item->transport->kota_id }} (PP) x 1 (Satu) Orang x {{ Str::rp($item->transport->biaya_transportasi) }},-
                                        </td>
                                        <td>
                                            <b>{{ Str::rp($item->transport->biaya_transportasi) }}</b>
                                        </td>
                                    </tr>

                                    <!-- Row jumlah malam -->
                                    @foreach ($item->inaps as $inap)
                                    <tr>
                                        <td></td>
                                        <td colspan="5">
                                            <ul class="no-bullets">
                                                <li>
                                                    {{ $inap->permalam }} Malam x 1 Orang x {{ Str::rp($item->uang_malam) }}
                                                    @if ($inap->inap == 1.00)

                                                    @elseif ($inap->inap == 0.30)
                                                    x 30%
                                                    @else
                                                    {{ $inap->inap }}
                                                    @endif
                                                </li>
                                            </ul>
                                        </td>
                                        <td>
                                            @php
                                            // Mendapatkan nilai dari variabel
                                            $permalam = $inap->permalam;
                                            $uangmalam = $item->uang_malam;
                                            $inap= $inap->inap;

                                            // Menghitung total
                                            $total = $permalam * $uangmalam * $inap;
                                            @endphp

                                            {{ Str::rp($total) }}
                                        </td>
                                        <td></td>
                                    </tr>
                                    @endforeach
                                    <!-- Row BBM -->
                                    <tr>
                                        <td></td>
                                        <td colspan="5"><b>Jumlah</b></td>
                                        <td>
                                            <b>{{ Str::rp($item->jumlah) }}</b>
                                        </td>
                                    </tr>
                                    @php
                                    // Menghitung total jumlah
                                    $totalJum = $item->sum('jumlah');

                                    // Menghitung grand total
                                    $grandtotal = $totalJum + $sppds->bbm->biaya;
                                    @endphp
                                    @endforeach
                                    <tr>
                                        @php $iteration++; @endphp
                                        <td>{{ $iteration }}</td>
                                        <td colspan="5">Biaya Kendaraan Dinas Muara Enim - {{ $sppds->bbm->kota_tujuan }}, {{ $sppds->bbm->liter }} x {{ Str::rp($sppds->bbm->harga_bbm) }}</td>
                                        <td><b>{{ Str::rp($sppds->bbm->biaya) }}</b></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        @php $iteration++; @endphp
                                        <td>{{ $iteration }}</td>
                                        <td colspan="5" style="text-align: center"><b>Jumlah Keseluruhan</b></td>
                                        <td>
                                            <b>{{ Str::rp($grandtotal) }}</b>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td>
                                                Telah dibayar UM / UP sejumlah :<br>
                                                Rp. <br>
                                                <br>
                                                Bendahara Pengeluaran,<br>
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                @foreach ($bendahara as $item)
                                                <strong><b><u>{{ $item->nama }}</u></b></strong><br>
                                                {{ $item->pangkat_gol }}<br>
                                                NIP : {{ $item->nip }} <br>
                                                @endforeach
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Perhitungan Biaya Rampung :<br>
                                                Ditetapkan Semula <br>
                                                Yang Telah Dibayar <br>
                                                Sisa Kurang / Lebih
                                            </td>
                                            <td>
                                                <br>
                                                Rp. .............. <br>
                                                Rp. .............. <br>
                                                Rp. ..............
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="col-md-4">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td>
                                                Setuju dibayar<br>
                                                <b>Kepala Badan Pendapatan Daerah</b><br>
                                                <b>Kabupaten Muara Enim</b><br>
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
                                <div class="col-md-4">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td>
                                                Muara Enim, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                                                telah diterima UM / UP sejumlah :<br>
                                                Rp. <br>
                                                Yang Menerima,
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                @foreach ($sppds->diperintahs as $item)
                                                <strong><b><u>{{ $item->nama_diperintah }}</u></b></strong><br>
                                                {{ $item->pangkat_gol_diperintah }}<br>
                                                NIP : {{ $item->nip_diperintah }} <br> <br>
                                                @endforeach

                                                Telah di Verifikasi oleh,<br>
                                                Analis Keuangan Pusat dan Daerah <br>
                                                Jumlah Rp. <br>
                                                Tanggal : <br>
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                @foreach ($verifikator as $item)
                                                <strong><b><u>{{ $item->nama }}</u></b></strong><br>
                                                {{ $item->pangkat_gol }}<br>
                                                NIP : {{ $item->nip }}
                                                @endforeach
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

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
