@extends('layouts.smartroom-guest')

@section('title', 'Masuk')

@section('content')
<div class="login-screen">
    <div class="login-brand">
        <a href="{{ url('/') }}" aria-label="Kembali ke halaman depan SmartRoom"><img class="login-logo" src="{{ asset('img/logo.png') }}" alt="SmartRoom — Ruang Cerdas, Hidup Lebih Nyaman" width="900" height="233"></a>
        <h1 class="sr-only">SmartRoom</h1>
        <span>Masuk dengan akun yang sudah terdaftar.</span>
    </div>

    <form class="login-form" method="POST" action="{{ route('login') }}" novalidate data-submit-busy>
        @csrf

        <label>
            Alamat email
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" inputmode="email" autofocus
                   @error('email') aria-invalid="true" @enderror>
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </label>

        <label>
            Kata sandi
            <input type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password"
                   @error('password') aria-invalid="true" @enderror>
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </label>

        @if (Route::has('password.request'))
            <a class="forgot-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        @endif

        @if (session('status'))
            <p class="auth-message success" role="status">{{ session('status') }}</p>
        @endif

        <button class="login-button" type="submit">Masuk</button>
    </form>

    <a class="register-link" href="{{ route('register') }}">Belum punya akun? <strong>Buat akun</strong></a>
</div>
@endsection
