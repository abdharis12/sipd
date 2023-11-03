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

  <!-- Main content -->
  <section class="content">
    <div class="container">
    <div class="row">
      <div class="col-12 mt-5">
        <div class="card card-primary">
          <div class="card-header c-header">
            <h3 class="card-title">{{ $tittle }}</h3>
          </div>

          <form action="{{ route('golongan.update', $gol->id) }}" method="post">
            @method('PUT')
            @csrf
          <div class="card-body">

            <div class="form-group">
              <label for="golongan">Golongan *</label>
              <input type="text" id="golongan" name="golongan" class="form-control @error('golongan') is-invalid @enderror" value="{{ old ('golongan', $gol->golongan) }}">
              @error('golongan')
                <div class="invalid-feedback">
                   {{ $message }}                                    
                </div>
              @enderror
            </div>

            <div class="form-group">
              <label for="nama_golongan">Nama Golongan *</label>
              <input type="text" id="nama_golongan" name="nama_golongan" class="form-control @error('nama_golongan') is-invalid @enderror" value="{{ old ('nama_golongan', $gol->nama_golongan) }}">
              @error('nama_golongan')
              <div class="invalid-feedback">
                 {{ $message }}                                    
              </div>
              @enderror
            </div>

            <div class="form-group">
              <label for="uraian">Uraian</label>
              <textarea id="uraian" name="uraian" class="form-control @error('uraian') is-invalid @enderror" rows="4" value="{{ old ('uraian') }}" required>{{ $gol->uraian }}</textarea>
              @error('uraian')
              <div class="invalid-feedback">
                 {{ $message }}                                    
              </div>
              @enderror
            </div> 

              <div class="form-group justify-content-between">
                <a href="{{ route('golongan.index') }}" class="btn btn-secondary">Kembali</a>
                <input type="submit" value="Simpan Data" class="btn btn-primary">
              </div>

          </div><!-- /.card-body -->   
          </form>

        </div>  <!-- /.card -->
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container -->
  </section><!-- /.content -->
</div><!-- /.content-wrapper -->

@endsection


<!-- Development with love by Abdul Haris -->