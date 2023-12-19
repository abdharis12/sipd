@extends('main')

@section('main-content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="row justify-content-center border rounded-5 p-4 bg-white shadow box-area">

        <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box" style="background: #33658A;">
            <div class="featured-image mb-3">
            <img src="{{ asset('img/me.png') }}" class="img-fluid" style="width: 250px;">
            </div>
            <p class="text-white fs-2" style="font-family: 'Courier New', Courier, monospace; font-weight: 600;">Bapenda Muara Enim | E-SPPD</p>
            <small class="text-white text-wrap text-center mb-4" style="width: 17rem;font-family: 'Courier New', Courier, monospace;">Aplikasi E-SPPD adalah aplikasi Elektronik Surat Perintah Perjalanan Dinas Berbasis Web menggunakan bahasa Pemograman PHP (Laravel V8)</small>
        </div>

        <div class="col-md-6 right-box">
            <div class="row align-items-center">
                <div class="header-text mb-4">
                     <p style="font-size: 13px">Silahkan masukan email aktif anda untuk mengatur ulang kata sandi</p>
                </div>


                    <div class="row">
                        <div class="col-12">


                                <div class="col">
                                    @if (session('status'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('status') }}
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('password.email') }}">
                                        @csrf

                                        <div class="row">
                                            <label for="email" class="col-12 col-form-label text-md-end">{{ __('Email Address') }}</label>

                                            <div class="col-12">
                                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-12 ">
                                                <button type="submit" class="btn btn-primary text-sm">
                                                    {{ __('Send Password Reset Link') }}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                        </div>
                    </div>


                <div class="col-12">
                    <small>Belum ada akun? <a href="{{ route('register') }}">Daftar</a></small>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

