@extends('main', ['title' => 'Login'])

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
                     <h3>Hallo, Selamat Datang</h3>
                     <p style="font-size: 13px">Senang bisa melihat anda kembali | Selamat bertugas.</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row">
                            <div class="col-12">
                                <label for="email" class="col col-form-label text-md-end">{{ __('Alamat Email') }}</label>

                                <div class="col">
                                    <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="password" class="col col-form-label text-md-end">{{ __('Password') }}</label>

                                <div class="col">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="col">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Login') }}
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 my-2">
                                <div class="col">
                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link btn-sm text-left btn-log" href="{{ route('password.request') }}">
                                            {{ __('Forgot Your Password?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                </form>

                <div class="col-12">
                    <small>Belum ada akun? <a href="{{ route('register') }}">Daftar</a></small>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
