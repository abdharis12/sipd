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
                <a href="{{ route('sppd.rincian_biaya.create', $index_sppd->id) }}" type="button" class="btn btn-primary float-right">
                    <i class="bi bi-plus-circle pr-2"></i>
                    Data Rincian Biaya
                </a>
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
                      <th>Biaya Penginapan *</th>
                      <th>Uang Harian *</th>
                      <th>Hari *</th>
                      <th>Jumlah *</th>
                      <th>Bendahara Pengeluaran *</th>
                      <th>Verifikator *</th>
                      <th>Action</th>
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
