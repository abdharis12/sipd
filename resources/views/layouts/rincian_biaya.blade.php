@extends('main', ['title' => 'Rincian Biaya'])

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
                            @if($rincian->isEmpty())
                            <a href="{{ route('sppd.rincian_biaya.create', $sppd->id) }}" type="button" class="btn btn-primary float-right">
                                <i class="bi bi-plus-circle pr-2"></i>
                                Data Rincian Biaya
                            </a>
                            @endif
                            <a href="{{ route('sppd.index') }}" type="button" class="btn btn-outline-primary float-right mr-2">
                                <i class="bi bi-arrow-left-circle pr-2"></i>
                                Kembali ke SPPD
                            </a>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>No SPPD *</th>
                                        <th>Nama Berpergian *</th>
                                        <th>Golongan Perjalanan *</th>
                                        <th>Uang Harian *</th>
                                        <th>Hari *</th>
                                        <th>Jumlah *</th>
                                        <!-- <th>Bendahara Pengeluaran *</th>
                                        <th>Verifikator *</th> -->
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rincian as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->sppd->full_no_sppd }}</td>
                                        <td>{{ $item->sppd->no_sppd }}</td>
                                        <td>{{ $item->sppd->tingkat_perjalanan_dinas }}</td>
                                        <td>{{ Str::rupiah ($item->uang_harian) }}</td>
                                        <td>{{ $item->selama_hari }}</td>
                                        <td>{{ Str::rupiah ($item->total_uang_harian) }}</td>
                                        <td>
                                            <a class="btn btn-info btn-sm mb-1" href="{{ route('sppd.rincian_biaya.edit', ['sppd' => $sppd, 'rincian_biaya' => $item]) }}">
                                              <i class="fas fa-pencil-alt">
                                              </i>
                                              Edit
                                            </a>

                                            <form action="{{ route('sppd.rincian_biaya.destroy', ['sppd' => $sppd, 'rincian_biaya' => $item]) }}" method="post" class="d-inline" id="delete{{ $item->id }}">
                                              @method('DELETE')
                                              @csrf
                                                <a href="#" class="btn btn-danger btn-sm mb-1 swal-confirm" data-id="{{ $item->id }}">
                                                  <i class="fas fa-trash"></i>
                                                  Hapus
                                                </a>
                                          </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Rincian biaya belum di input</td>
                                    </tr>
                                    @endforelse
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
