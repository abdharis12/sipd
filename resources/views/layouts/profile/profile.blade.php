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
                            <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf
                                <div class="row justify-content-center">
                                    <div class="col-xl-4">
                                        <!-- Profile picture card-->
                                        <div class="card mb-4 mb-xl-0">
                                            <div class="card-header bg-info">Foto Profil</div>
                                            <div class="card-body text-center">

                                                <!-- Profile picture image preview-->
                                                @if(auth()->user()->avatar && Storage::exists(auth()->user()->avatar))
                                                <img id="avatar-preview" class="img-account-profile rounded-circle mb-2" src="{{ asset('storage/' . auth()->user()->avatar) }}" height="160px" width="160px">
                                                @else
                                                <img id="avatar-preview" class="img-account-profile rounded-circle mb-2" style="width: 200px; heigth: 200px;" src="{{ asset(auth()->user()->avatar) }}">
                                                @endif

                                                <!-- Profile picture help block-->
                                                <div class="small font-italic text-muted mb-4">JPG atau PNG maximal ukuran 3 MB</div>

                                                <!-- Profile picture upload button-->
                                                <div class="form-group">
                                                    <label for="avatar" class="upload-avatar"><i class="bi bi-cloud-plus-fill"></i>Unggah Foto
                                                        <input value="{{ old ('avatar', auth()->user()->avatar) }}" type="file" class="form-control @error('avatar') is-invalid @enderror" name="avatar" id="avatar" accept="image/*" onchange="previewAvatar()">
                                                    </label>
                                                    @error('avatar')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>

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
                                        </div>
                                        <div class="card-footer">
                                            <div class="d-flex justify-content-between">
                                                <button class="btn btn-primary" type="submit">Rubah Biodata</button>
                            </form>

                            <form action="{{ route('user.destroy', auth()->user()->id) }}" method="POST" enctype="multipart/form-data" id="delete{{ auth()->user()->id }}">
                                @csrf
                                @method('DELETE')

                                <a href="#" class="btn btn-danger swal-confirm" data-id="{{ auth()->user()->id }}">Hapus Akun</a>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const avatarInput = document.getElementById('avatar');
        const avatarPreview = document.getElementById('avatar-preview');

        avatarInput.addEventListener('change', () => {
            const file = avatarInput.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onloadend = () => {
                    avatarPreview.src = reader.result;
                };

                reader.onerror = (error) => {
                    console.error('Gagal membaca file!', error);
                    avatarPreview.src = "";
                };

                reader.readAsDataURL(file);
            } else {
                avatarPreview.src = "";
            }
        });
    });
</script>

<!-- Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id -->