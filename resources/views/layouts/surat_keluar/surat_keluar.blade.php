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
                                        <th>Tempat Kegiatan *</th>
                                        <th>Tanggal Kegiatan *</th>
                                        <th>Pegawai Dinas Luar *</th>
                                    </tr>
                                </thead>
                                <tbody>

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