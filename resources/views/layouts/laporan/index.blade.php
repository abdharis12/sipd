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

                            <form action="{{ route('cari_laporan') }}" method="get">
                                @csrf
                                <div class="row justify-content-md-center align-items-end mb-4">
                                    <div class="form-group col-md-5">
                                        <label for="tgl_awal">Tanggal Awal *</label>

                                        <div class="input-group" id="tgl_awal">
                                            <input type="teks" id="tgl_awal" name="tgl_awal" class="form-control">

                                            <div class="input-group-append">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-5">
                                        <label for="tgl_akhir">Tanggal Akhir *</label>
                                        <div class="input-group">
                                            <input type="teks" id="input_tgl_akhir" name="tgl_akhir" class="form-control">

                                            <div class="input-group-append">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <input type="submit" value="Cari Laporan Bulanan" class="btn btn-primary">
                                    </div>
                                </div>
                            </form>

                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nomor SPPD *</th>
                                        <th>Perihal Kegiatan *</th>
                                        <th>Tempat Kegiatan *</th>
                                        <th>Tanggal Kegiatan *</th>
                                        <th>Pegawai Dinas Luar *</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($laporan_sppd as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->full_no_sppd }}</td>
                                        <td>{{ $item->maksud }}</td>
                                        <td>{{ $item->tempat_tujuan }}</td>
                                        <td>{{ $item->tgl_berangkat->translatedFormat('d F Y') }}</td>
                                        <td>
                                            <span class="badge badge-success">{{ $item->diperintahs->pluck('nama_diperintah')->implode('<br>') }}</span><br>
                                            @foreach ($item->pengikuts as $pengikut)
                                            <span class="badge badge-warning">{{ $pengikut->nama_pengikut }}</span><br>
                                            @endforeach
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

<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->