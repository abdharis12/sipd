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

          <form action="{{ route('sppd.dasar.store', $sppd) }}" method="post">
            @csrf
          <div class="card-body">

            <div class="form-group select_box">
                <label for="dasar">Dasar *</label>
                <select data-live-search="true" id="dasar" name="dasar" class="form-control @error('dasar') is-invalid @enderror">
                  <option value="">-- Pilih Salah Satu --</option>
                  @foreach ($dasarhukums as $item)
                          <option value="{{ $item->dasar_hukum }}" {{ old('dasar') == $item->dasar_hukum ? 'selected' : null }}>
                              {{ $item->dasar_hukum }}
                          </option>
                  @endforeach
                </select>
                @error('dasar')
                  <div class="invalid-feedback">
                     {{ $message }}                                    
                  </div>
                @enderror
            </div> 

            <div class="form-group justify-content-between">
              <a href="{{ route('sppd.dasar.index', $sppd) }}" class="btn btn-secondary">Kembali</a>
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

