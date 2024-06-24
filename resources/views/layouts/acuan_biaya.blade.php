@extends('main', ['title' => 'Data Acuan Biaya Penginapan'])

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
                                <i class="bi bi-plus-circle pr-2"></i>Data Acuan Biaya Penginapan</a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Tingkat Jabatan Struktural</th>
                                        <th>Biaya Penginapan</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($acuan_biayas as $acuan_biaya)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $acuan_biaya->tingkat_jabatan_struktural }}</td>
                                        <td>{{ Str::rupiah ($acuan_biaya->biaya_harian) }}</td>
                                        <td>
                                            <a class="btn btn-info btn-sm" href="{{ route('acuan_biaya.edit', $acuan_biaya->id) }}">
                                                <i class="fas fa-pencil-alt"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('acuan_biaya.destroy', $acuan_biaya->id) }}" method="post" class="d-inline" id="delete{{ $acuan_biaya->id }}">
                                                @method('DELETE')
                                                @csrf
                                                <a href="#" class="btn btn-danger btn-sm swal-confirm" data-id="{{ $acuan_biaya->id }}">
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
@include('layouts.acuan_biaya.create')
@include('partials.footer')
@endsection


<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->