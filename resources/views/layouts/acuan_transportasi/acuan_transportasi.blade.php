@extends('main', ['title' => 'Data Acuan Transportasi'])
@section('main-content')
@include('partials.navbar')
@include('partials.sidebar')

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
                                <i class="bi bi-plus-circle pr-2"></i>Data Transportasi</a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Jenis Transportasi</th>
                                        <th>Kota Asal</th>
                                        <th>Provinsi/Kota Tujuan</th>
                                        <th>Biaya Transportasi (PP)</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transportasi as $transport)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $transport->jenis_transportasi }}</td>
                                        <td>{{ $transport->kota_asal }}</td>
                                        <td>{{ $transport->kota_id }}</td>
                                        <td>{{ Str::rupiah ($transport->biaya_transportasi) }}</td>
                                        <td>
                                            <a class="btn btn-info btn-sm" href="{{ route('acuan_transportasi.edit', $transport->id) }}">
                                                <i class="fas fa-pencil-alt"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('acuan_transportasi.destroy', $transport->id) }}" method="post" class="d-inline" id="delete{{ $transport->id }}">
                                                @method('DELETE')
                                                @csrf
                                                <a href="#" class="btn btn-danger btn-sm swal-confirm" data-id="{{ $transport->id }}">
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
@include('layouts.acuan_transportasi.create')
@include('partials.footer')
@endsection


<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->