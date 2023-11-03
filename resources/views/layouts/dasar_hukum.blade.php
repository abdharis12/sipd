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
        <div class="col">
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
              <a href="{{ route('dasar_hukum.create') }}" type="button" class="btn btn-primary float-right">
                <i class="bi bi-plus-circle pr-2"></i> 
                Master Dasar Hukum
              </a>   
            </div>
      
            <!-- /.card-header -->
            <div class="card-body">
              <table id="table1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                      <th>#</th>
                      <th>Dasar Hukum</th>
                      <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach ($dasarhukums as $dasarhukum)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $dasarhukum->dasar_hukum }}</td>

                        <td>
                          <a href="{{ route('dasar_hukum.edit', $dasarhukum->id) }}" class="btn btn-info btn-sm mb-1">
                            <i class="fas fa-pencil-alt">
                            </i>
                            Edit
                          </a>
               
                          <form action="{{ route('dasar_hukum.destroy', $dasarhukum->id) }}" method="post" class="d-inline" id="delete{{ $dasarhukum->id }}">
                              @method('DELETE')
                              @csrf
                              <a href="#" class="btn btn-danger btn-sm mb-1 swal-confirm" data-id="{{ $dasarhukum->id }}">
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
<!-- Development with love by Abdul Haris -->