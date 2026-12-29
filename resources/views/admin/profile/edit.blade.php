@extends('layouts.app')
@section('title', 'Profil Admin')
@section('content')

<section class="page-heading">
    <span class="eyebrow">Akun Admin</span>
    <h1>Edit profil</h1>
    <p>Perbarui informasi akun admin Anda.</p>
</section>

<nav class="admin-nav">
    <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('admin.categories.index') }}">🗂️ Kategori</a>
    <a href="{{ route('admin.products.index') }}">📦 Produk</a>
    <a href="{{ route('admin.orders.index') }}">🛒 Pesanan</a>
    <a href="{{ route('admin.reports.index') }}">📈 Laporan</a>
    <a class="active" href="{{ route('admin.profile.edit') }}">👤 Profil</a>
</nav>

<div class="auth-wrapper">
    <section class="auth-card">
        <form class="stack-form" method="POST" action="{{ route('admin.profile.update') }}">
            @csrf
            @method('PUT')
            <label>Nama
                <input name="name" type="text" value="{{ old('name', $admin->name) }}" required maxlength="255" autocomplete="name">
            </label>
            <label>Email
                <input name="email" type="email" value="{{ old('email', $admin->email) }}" required maxlength="255" autocomplete="email">
            </label>
            <label>Nomor telepon
                <input name="phone" type="tel" value="{{ old('phone', $admin->phone) }}" maxlength="20" autocomplete="tel">
            </label>
            <label>Alamat
                <textarea name="address" rows="3" maxlength="2000" autocomplete="street-address">{{ old('address', $admin->address) }}</textarea>
            </label>
            <p class="muted">Kosongkan kata sandi jika tidak ingin mengubahnya.</p>
            <label>Kata sandi baru
                <input name="password" type="password" minlength="8" autocomplete="new-password">
            </label>
            <label>Konfirmasi kata sandi baru
                <input name="password_confirmation" type="password" minlength="8" autocomplete="new-password">
            </label>
            <button class="button button-block" type="submit">Simpan profil</button>
        </form>
    </section>
</div>

@endsection
