@extends('main', ['title' => 'Input Pegawai'])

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
                            {{-- <a href="{{ route('user.create') }}" class="btn btn-primary float-right"><i class="bi bi-plus-circle pr-2"></i> Tambah Data Pegawai</a> --}}

                            <a href="{{ route('pegawai.create') }}" type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal-pegawai">
                                <i class="bi bi-plus-circle pr-2"></i>Data Pegawai</a>

                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>NIP *</th>
                                        <th>Nama Lengkap *</th>
                                        <th>Pangkat/Golongan *</th>
                                        <th>Jabatan *</th>
                                        <th>Divisi *</th>
                                        <th>No. Handphone * /<br>Email *</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pegawai as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nip }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->pangkat_gol }}</td>
                                        <td>{{ $item->jab_nama_jabatan }}</td>
                                        <td>{{ $item->getDivisi->kode_bidang }}</td>
                                        <td>0{{ $item->no_hp }} / <br> <span class="badge rounded-pill bg-success text-dark px-2 py-1">{{ $item->email }}</span></td>
                                        {{-- <td><span class="badge rounded-pill bg-info text-dark">{{ $item->role_akun }}</span></td> --}}
                                        <td>
                                            <a class="btn btn-info btn-sm mb-1" href="{{ route('pegawai.edit', $item->id) }}">
                                                <i class="fas fa-pencil-alt">
                                                </i>
                                                Edit
                                            </a>

                                            <form action="{{ route('pegawai.destroy', $item->id) }}" method="post" class="d-inline" id="delete{{ $item->id }}">
                                                @method('DELETE')
                                                @csrf
                                                <a href="#" class="btn btn-danger btn-sm mb-1 swal-confirm" data-id="{{ $item->id }}">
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
@include('layouts.pegawai.create')
@include('partials.footer')
@endsection

<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->
