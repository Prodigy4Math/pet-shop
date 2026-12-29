@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="auth-wrapper">
    <section class="auth-card">
        <span class="eyebrow">Selamat Datang Kembali</span>
        <h1>Masuk ke MIONG</h1>
        <p class="muted">Masuk untuk melanjutkan belanja dan melihat pesanan Anda.</p>

        <form method="POST" action="{{ route('login.store') }}" class="stack-form">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}"
                    autocomplete="email" required autofocus placeholder="nama@email.com">
            </label>
            <label>Kata sandi
                <input type="password" name="password"
                    autocomplete="current-password" required placeholder="••••••••">
            </label>
            <label class="check-row">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
            <button class="button button-block" type="submit">Masuk ke akun</button>
        </form>
        <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </section>
</div>
@endsection
