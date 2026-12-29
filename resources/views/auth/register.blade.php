@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="auth-wrapper">
    <section class="auth-card">
        <span class="eyebrow">Bergabung Bersama MIONG</span>
        <h1>Buat akun pelanggan</h1>
        <p class="muted">Data Anda membantu kami mengelola pesanan dengan lebih baik.</p>

        <form method="POST" action="{{ route('register.store') }}" class="stack-form">
            @csrf
            <label>Nama lengkap
                <input type="text" name="name" value="{{ old('name') }}"
                    autocomplete="name" required placeholder="Nama Anda">
            </label>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}"
                    autocomplete="email" required placeholder="nama@email.com">
            </label>
            <label>Nomor telepon <span class="muted">(opsional)</span>
                <input type="tel" name="phone" value="{{ old('phone') }}"
                    autocomplete="tel" placeholder="08xx-xxxx-xxxx">
            </label>
            <label>Kata sandi
                <input type="password" name="password"
                    autocomplete="new-password" minlength="8" required placeholder="Min. 8 karakter">
            </label>
            <label>Konfirmasi kata sandi
                <input type="password" name="password_confirmation"
                    autocomplete="new-password" minlength="8" required placeholder="Ulangi kata sandi">
            </label>
            <button class="button button-block" type="submit">Buat akun &rarr;</button>
        </form>
        <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </section>
</div>
@endsection
