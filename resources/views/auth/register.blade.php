@extends('main', ['title' => 'Register'])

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
                     <h2>Hallo, Selamat Datang</h2>
                     <p>Silahkan melakukan pendaftaran akun.</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                <div class="row">
                    <div class="col-12">
                        <label for="name" class="col col-form-label text-md-end">{{ __('Name') }}</label>

                        <div class="col">
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="email" class="col col-form-label text-md-end">{{ __('Email Address') }}</label>

                        <div class="col">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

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
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="password-confirm" class="col col-form-label">{{ __('Confirm Password') }}</label>

                        <div class="col">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">

                            @error('password-confirm')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            {{ __('Register') }}
                        </button>
                    </div>
                </form>
            </div>

            <div class="row pt-4 pl-2">
                <small>sudah punya akun? <a href="{{ route('login') }}">Login</a></small>
            </div>
        </div>

    </div>
</div>
@endsection
