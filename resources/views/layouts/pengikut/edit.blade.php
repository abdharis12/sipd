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

          <form action="{{ route('sppd.pengikut.update', ['sppd' => $sppd, 'pengikut' => $pengikut]) }}" method="post">
            @method('PUT')
            @csrf
          <div class="card-body">

            <div class="form-group select_box">
              <label for="nip_pengikut">NIP Pengikut *</label>
              <select data-live-search="true" id="nip_pengikut" name="nip_pengikut" class="form-control @error('nip_pengikut') is-invalid @enderror">
                <option>-- Pilih Salah Satu --</option>
                @foreach ($pegawais as $item)
                    <option value="{{ $item->nip }}" {{ old('nip_pengikut', $pengikut->nip_pengikut) == $item->nip ? 'selected' : null }}>
                      {{ $item->nip }}
                    </option>
                @endforeach
              </select>
              @error('nip_pengikut')
                <div class="invalid-feedback">
                   {{ $message }}                                    
                </div>
              @enderror
            </div> 

            <div class="form-group select_box">
                <label for="nama_pengikut">Nama Pengikut *</label>
                <select data-live-search="true" id="nama_pengikut" name="nama_pengikut" class="form-control @error('nama_pengikut') is-invalid @enderror">
                  <option>-- Pilih Salah Satu --</option>
                  @foreach ($pegawais as $item)
                      <option value="{{ $item->nama }}" {{ old('nama_pengikut', $pengikut->nama_pengikut) == $item->nama ? 'selected' : null }}>
                        {{ $item->nama }}
                      </option>
                  @endforeach
                </select>
                @error('nama_pengikut')
                  <div class="invalid-feedback">
                     {{ $message }}                                    
                  </div>
                @enderror
            </div> 
  
            <div class="form-group select_box">
              <label for="jabatan_pengikut">Jabatan *</label>
              <select data-live-search="true" id="jabatan_pengikut" name="jabatan_pengikut" class="form-control @error('jabatan_pengikut') is-invalid @enderror">
                <option>-- Pilih Salah Satu --</option>
                @foreach ($pegawais as $item)
                    <option value="{{ $item->jab_nama_jabatan }}" {{ old('jabatan_pengikut', $pengikut->jabatan_pengikut) == $item->jab_nama_jabatan ? 'selected' : null }}>
                      {{ $item->jab_nama_jabatan }}
                    </option>
                @endforeach
              </select>
              @error('jabatan_pengikut')
                <div class="invalid-feedback">
                   {{ $message }}                                    
                </div>
              @enderror
            </div> 
              
              <div class="form-group justify-content-between">
                <a href="{{ route('sppd.pengikut.index', $sppd) }}" class="btn btn-secondary">Kembali</a>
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