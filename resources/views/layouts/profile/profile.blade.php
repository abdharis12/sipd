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
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="post">
                    @method('PUT')
                    @csrf
                    <div class="row justify-content-center">
                        <div class="col-xl-4">
                            <!-- Profile picture card-->
                            <div class="card mb-4 mb-xl-0">
                                <div class="card-header bg-info">Foto Profil</div>
                                <div class="card-body text-center">
                                    <!-- Profile picture image-->
                                    <img class="img-account-profile rounded-circle mb-2" src="{{ asset ('/img/user2-160x160.jpg') }}" alt="">
                                    <!-- Profile picture help block-->
                                    <div class="small font-italic text-muted mb-4">JPG atau PNG maximal ukuran 5 MB</div>
                                    <!-- Profile picture upload button-->
                                    <button class="btn btn-primary" type="button">Unggah Foto Profil</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <!-- Profile info card-->
                            <div class="card mb-4 mb-xl-0">
                                <div class="card-header bg-info">Biodata Pegawai</div>
                                <div class="card-body">
                                    <!-- Profile-->
                                    <div class="form-group">
                                        <label for="name">Nama*</label>
                                        <input value="{{ old ('name', auth()->user()->name) }}" type="text" class="form-control" name="name" id="name" placeholder="Nama Pegawai">

                                        @error('name')
                                            <div class="invalid-feedback">
                                            {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- <div class="form-group">
                                        <label for="user_name">User Name</label>

                                        <input value="{{ old ('user_name', auth()->user()->user_name) }}" type="text" class="form-control" name="user_name" id="user_name" placeholder="User Name">
                                        @error('user_name')
                                            <div class="invalid-feedback">
                                            {{ $message }}
                                            </div>
                                        @enderror
                                    </div> --}}

                                    <div class="form-group">
                                        <label for="email">Alamat Email*</label>
                                        <input value="{{ old ('email', auth()->user()->email) }}" type="email" class="form-control" name="email" id="email" placeholder="contoh@mail.com">

                                        @error('email')
                                            <div class="invalid-feedback">
                                            {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Profile edit button-->
                                    <button class="btn btn-primary" type="submit">Rubah Biodata</button>
                                </div>
                            </div>
                        </div>
                    </div>




                  </form>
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
@include('layouts.divisi.create')
@include('partials.footer')
@endsection


<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->
