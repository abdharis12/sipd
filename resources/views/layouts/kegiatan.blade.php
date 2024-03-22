@extends('main', ['title' => 'Input Kegiatan'])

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
              {{-- <a href="{{ route('kegiatan.create') }}" class="btn btn-primary float-right"><i class="bi bi-plus-circle pr-2"></i>Tambah Data Kegiatan</a> --}}

              <a href="{{ route('kegiatan.create') }}" type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal-kegiatan">
                <i class="bi bi-plus-circle pr-2"></i>Data Anggaran Kegiatan</a>

            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="table1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                      <th>#</th>
                      <th>Kode Rekening Kegiatan *</th>
                      <th>Nama Kegiatan *</th>
                      <th>Nama PPTK *</th>
                      <th>Bendahara *</th>
                      <th>Jumlah Anggaran *</th>
                      <th>Sisa Anggaran *</th>
                      <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kegiatan as $item)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_rek }}</td>
                        <td>{{ $item->nama_kegiatan}}</td>
                        <td>{{ $item->pegawai_nama  }}<br><span class="badge rounded-pill text-dark bg-success px-2 py-1">{{ $item->pegawai_jab_nama_jabatan }}</span></td>
                        <td>{{ $item->ben_pegawai_nama }}<br><span class="badge rounded-pill text-dark bg-warning px-2 py-1">{{ $item->ben_pegawai_jab_nama_jabatan }}</span></td>
                        <td>{{ Str::rupiah($item->jumlah) }}</td>
                        <td>
                            @php
                                $totalJumlah = $item->jumlah;
                                $totalSppdNilai = $item->sppds->sum('kegiatan_nilai');
                            @endphp

                            @if ($item->sppds->isNotEmpty())
                                @php
                                    try {
                                        DB::beginTransaction();

                                        // Lakukan pengurangan dengan transaksi
                                        $totalJumlah -= $totalSppdNilai;

                                        // Pengecekan apakah nilai setelah pengurangan negatif
                                        if ($totalJumlah < 0) {
                                            // throw new \Exception("Melebihi Anggaran");
                                            throw ValidationException::withMessages(['error' => 'Melebihi Anggaran']);

                                        }
                                        DB::commit();

                                    } catch (\Exception $e) {
                                        // Rollback jika terjadi exception
                                        DB::rollBack();

                                        // Tangani exception sesuai kebutuhan Anda
                                        if ($e instanceof QueryException) {
                                            // Tangani exception yang terkait dengan query
                                            echo "Database error: " . $e->getMessage();
                                        } else {
                                            // Tangani exception umum
                                            echo "Opps! : " . $e->getMessage();
                                        }
                                    }
                                @endphp

                                {{ Str::rupiah($totalJumlah) }}
                            @else
                                Anggaran Full
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-info btn-sm mb-1" href="{{ route('kegiatan.edit', $item->id) }}">
                              <i class="fas fa-pencil-alt">
                              </i>
                              Edit
                            </a>

                            <form action="{{ route('kegiatan.destroy', $item->id) }}" method="post" class="d-inline" id="delete{{ $item->id }}">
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
@include('layouts.kegiatan.create')
@include('partials.footer')
@endsection

<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->
