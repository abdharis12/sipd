@extends('main', ['title' => 'Data Pegawai Diperintah'])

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
        <div class="col">
          <h3>{{ $tittle }}</h3>
          <div class="mr-4 mt-2">NO. SPPD : {{ $sppd_index->no_sppd }}</div>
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
              <a href="{{ route('sppd.diperintah.create', $sppd_index->id) }}" type="button" class="btn btn-primary float-right" id="createButton">
                <i class="bi bi-plus-circle pr-2"></i>
                Data Pegawai Diperintah
              </a>
              <a href="{{ route('sppd.index') }}" type="button" class="btn btn-outline-primary float-right mr-2">
                <i class="bi bi-arrow-left-circle pr-2"></i>
                Kembali ke SPPD
              </a>
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table id="tablediperintah" class="table table-bordered table-striped">
                <thead>
                    <tr>
                      <th>#</th>
                      <th>Pegawai yang Diperintah</th>
                      <th>Jabatan</th>
                      <th>Pangkat / Golongan</th>
                      <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                  @foreach ($diperintah as $item)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_diperintah }}</td>
                        <td>{{ $item->jabatan_diperintah }}</td>
                        <td>{{ $item->pangkat_gol_diperintah }}</td>

                        <td>
                          <a href="{{ route('sppd.diperintah.edit', [$sppd_index->id, $item->id]) }}" class="btn btn-info btn-sm mb-1">
                            <i class="fas fa-pencil-alt">
                            </i>
                            Edit
                          </a>

                          <form action="{{ route('sppd.diperintah.destroy', [$sppd_index->id, $item->id]) }}" method="post" class="d-inline" id="delete{{ $item->id }}">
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
@include('partials.footer')
@endsection


@section('script')
<script>
    // Memperoleh tombol "Data Pengikut"
    const createButton = document.getElementById('createButton');

    // Memperoleh tabel
    const table = document.getElementById('tablediperintah');

    // Memeriksa jumlah baris dalam tabel
    if (table && table.rows.length > 1) {
        createButton.classList.add('disabled');
        createButton.onclick = function(event) {
            event.preventDefault();
        };
    }
</script>
@endsection

<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->
