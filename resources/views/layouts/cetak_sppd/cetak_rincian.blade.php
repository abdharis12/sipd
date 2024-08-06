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

                            <table class="table table-bordered mt-4">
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
                                    @php $iteration = 0; @endphp
                                    @foreach ($sppds->rincian as $item)
                                    @php $iteration++; @endphp
                                        <tr>
                                            <td>{{ $iteration }}</td>
                                            <td><b>{{ $item->nama }}</b></td>
                                            <td>{{ $item->no_rek }}</td>
                                            <td>{{ $item->pangkat_temapat_kedudukan }}</td>
                                            <td>{{ $item->gol_perjalanan_dinas }}</td>
                                            <td>{{ Str::rp($item->uang_harian) }} x {{ $item->selama_hari }} Hari</td>
                                            <td><b>{{ Str::rp($item->total_uang_harian) }}</b></td>
                                            <td></td> <!-- Assuming there's no content for the "Tanda Tangan" column in this row -->
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td colspan="5"><b>Penginapan</b></td>
                                            <td>
                                                <b>{{ Str::rp($item->total_inap) }}</b>
                                            </td>
                                        </tr>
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
                                        @endforeach
                                            @php
                                                // Menghitung total_uang_harian dari rincian
                                                $totalUangHarian = $item->sum('total_uang_harian');
                                                // Menghitung total_inap dari rincian
                                                $totalInap = $item->sum('total_inap');
                                                // Menghitung grand total
                                                $grandtotal = $totalUangHarian + $totalInap + $item->biaya_bbm;
                                            @endphp
                                        <tr>
                                            @php $iteration++; @endphp
                                            <td>{{ $iteration }}</td>
                                            <td colspan="5">Biaya Kendaraan Dinas Muara Enim - {{ $item->tujuan }}, {{ $item->literasi }} x Rp. 19.200</td>
                                            <td>{{ Str::rp($item->biaya_bbm) }}</td>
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
                                </tbody>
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
