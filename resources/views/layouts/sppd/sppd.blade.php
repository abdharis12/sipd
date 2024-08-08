@extends('main', ['title' => 'Surat Perintah Perjalanan Dinas'])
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
                    <h3>{{ $tittle }}</h3>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <!-- error handle all validations -->
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif
                    <!-- error handle all validations -->

                    <!-- /.card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Badan Pendapatan Daerah Kab. Muara Enim</h3>
                            <a href="{{ route('sppd.create') }}" type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal-sppd">
                                <i class="bi bi-plus-circle pr-2"></i>Data Surat Perintah Perjalanan Dinas
                            </a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nomor SPPD *</th>
                                        <th>Maksud *</th>
                                        <th>Tgl Berangkat *</th>
                                        <th>Tempat Kegiatan *</th>
                                        <th>Kode Rekening *</th>
                                        <th>Data *</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sppds as $sppd)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $sppd->full_no_sppd }}</td>
                                        <td>{{ $sppd->maksud }}</td>
                                        <td>{{ $sppd->tgl_berangkat->translatedFormat('d F Y') }}</td>
                                        <td>{{ $sppd->tempat_tujuan }}</td>
                                        <td>{{ $sppd->kegiatan_kode_rek }}</td>

                                        <td>
                                            <a href="{{ route('sppd.dasar.index', $sppd) }}" class="btn btn-xs btn-success mb-1"><i class="fa fa-bookmark mr-1"></i> Dasar</a>
                                            <a href="{{ route('sppd.diperintah.index', $sppd) }}" class="btn btn-xs btn-primary mb-1"><i class="fa fa-user mr-1"></i> Diperintah</a>
                                            <a href="{{ route('sppd.pengikut.index', $sppd) }}" class="btn btn-xs btn-dark mb-1"><i class="fa fa-users mr-1"></i> Pengikut</a><br>
                                            <a href="{{ route('sppd.rincian_biaya.index', $sppd) }}" class="btn btn-xs btn-warning mb-1"><i class="fa fa-list mr-1"></i> Rincian</a>
                                            <a href="{{ route('sppd.rincian_prov.index', $sppd) }}" class="btn btn-xs bg-purple-600 mb-1 text-white"><i class="fa fa-list mr-1"></i> Rincian Luar Prov</a>
                                        </td>

                                        <td>
                                            <a href="{{ route('sppd.edit', $sppd->id) }}" class="btn btn-info btn-sm mb-1">
                                                <i class="fas fa-pencil-alt mr-1">
                                                </i>
                                                Edit
                                            </a>

                                            <form action="{{ route('sppd.destroy', $sppd->id) }}" method="post" class="d-inline" id="delete{{ $sppd->id }}">
                                                @method('DELETE')
                                                @csrf
                                                <a href="#" class="btn btn-danger btn-sm mb-1 swal-confirm" data-id="{{ $sppd->id }}">
                                                    <i class="fas fa-trash mr-1"></i>
                                                    Hapus
                                                </a>
                                            </form>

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

@include('layouts.sppd.create')
@include('partials.footer')
@endsection

<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->