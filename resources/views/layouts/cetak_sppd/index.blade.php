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
                    <h1>{{ $tittle }}</h1>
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
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Badan Pendapatan Daerah Kab. Muara Enim</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nomor SPPD *</th>
                                        <th>Perihal Kegiatan *</th>
                                        <th>Tahun *</th>
                                        <th>Tempat Kegiatan *</th>
                                        <th>Kode Rekening *</th>
                                        <th>Data *</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sppds as $sppd)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $sppd->full_no_sppd }}</td>
                                        <td>{{ $sppd->maksud }}</td>
                                        <td>{{ \Carbon\Carbon::parse($sppd->tgl_berangkat)->format('Y') }}</td>
                                        <td>{{ $sppd->tempat_tujuan }}</td>
                                        <td>{{ $sppd->kegiatan_kode_rek }}</td>
                                        <td>
                                            <a href="{{ route('cetak_spt', $sppd->id) }}" class="btn btn-xs btn-success mb-1"><i class="fa fa-print mr-1"></i> Cetak SPT</a><br>
                                            <a href="{{ route('cetak_sppd', $sppd->id) }}" class="btn btn-xs btn-warning mb-1 text-dark"><i class="fa fa-print mr-1"></i> Cetak SPPD</a>
                                            <a href="{{ route('cetak_lampiran', $sppd->id) }}" class="btn btn-xs btn-danger mb-1"><i class="fa fa-print mr-1"></i> Cetak Lampiran</a>
                                            <a href="{{ route('cetak_rincian', $sppd->id) }}" class="btn btn-xs btn-info mb-1"><i class="fa fa-print mr-1"></i> Cetak Rincian</a>
                                            <a href="{{ route('cetak_rincianprov', $sppd->id) }}" class="btn btn-xs bg-primary mb-1"><i class="fa fa-print mr-1"></i> Cetak Rincian Provinsi</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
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
@include('partials.footer')
@endsection
<!-- Development with love by Abdul Haris -->
