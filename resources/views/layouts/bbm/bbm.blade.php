@extends('main', ['title' => 'Data Biaya BBM'])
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

                    <!-- /.card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Badan Pendapatan Daerah Kab. Muara Enim</h3>
                            <a href="{{ route('acuan_biaya.create') }}" type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal-lg">
                                <i class="bi bi-plus-circle pr-2"></i>Data Biaya Bahan Bakar Minyak</a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Kota Tujuan</th>
                                        <th>Jenis BBM</th>
                                        <th>Konsumsi BBM</th>
                                        <th>Harga /Liter</th>
                                        <th>Biaya</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($biayabbms as $bbm)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $bbm->kota_tujuan }}</td>
                                        <td>{{ $bbm->jenis_bbm }}</td>
                                        <td>{{ $bbm->liter }}</td>
                                        <td>{{ Str::rupiah ($bbm->harga_bbm) }}</td>
                                        <td>{{ Str::rupiah ($bbm->biaya) }}</td>
                                        <td>
                                            <a class="btn btn-info btn-sm" href="{{ route('bbm.edit', $bbm->id) }}">
                                                <i class="fas fa-pencil-alt"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('bbm.destroy', $bbm->id) }}" method="post" class="d-inline" id="delete{{ $bbm->id }}">
                                                @method('DELETE')
                                                @csrf
                                                <a href="#" class="btn btn-danger btn-sm swal-confirm" data-id="{{ $bbm->id }}">
                                                    <i class="fas fa-trash"></i>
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
@include('layouts.bbm.create')
@include('partials.footer')
@endsection


<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->