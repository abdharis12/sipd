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

                            <a href="{{ route('surat_keluar.create') }}" type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal-suratKeluar">
                                <i class="bi bi-plus-circle pr-2"></i>
                                Data Surat Keluar
                            </a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nomor Surat</th>
                                        <th>Tanggal</th>
                                        <th>Pengirim</th>
                                        <th>Perihal</th>
                                        <th>Status</th>
                                        <th>Lampiran</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($surat_keluar as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nomor_surat }}</td>
                                        <td>{{ Carbon\Carbon::parse($item->tanggal_surat)->translatedFormat('d-m-Y') }}</td>
                                        <td>{{ $item->penerima }}</td>
                                        <td>{{ $item->perihal }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td>
                                            @php
                                            // Mendapatkan ekstensi file
                                            $fileExtension = pathinfo($item->lampiran, PATHINFO_EXTENSION);
                                            @endphp
                                            @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                                            <a href="{{ asset('storage/' . $item->lampiran) }}" download="gambar"><span class="badge rounded-pill text-dark bg-success px-2 py-1"><i class="fa fa-download mr-1"></i> Download Foto</span></a>
                                            @elseif($fileExtension === 'pdf')
                                            <a href="{{ asset('storage/' . $item->lampiran) }}" download="dokumen"><span class="badge rounded-pill text-dark bg-warning px-2 py-1"><i class="fa fa-download mr-1"></i> Download PDF</span></a>
                                            @else
                                            File tidak diupload / kosong
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-info btn-sm mb-1" href="{{ route('surat_keluar.edit', $item->id) }}">
                                                <i class="fas fa-pencil-alt">
                                                </i>
                                                Edit
                                            </a>

                                            <form action="{{ route('surat_keluar.destroy', $item->id) }}" method="post" class="d-inline" id="delete{{ $item->id }}">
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
@include('layouts.surat_keluar.create')
@include('partials.footer')
@endsection

<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->
