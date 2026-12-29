@extends('layouts.app')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('content')

<div class="breadcrumbs">
    <a href="{{ route('admin.categories.index') }}">Kategori</a>
    <span>/</span>
    <span>{{ $category->exists ? 'Ubah' : 'Tambah' }}</span>
</div>

<div class="narrow-card">
    <section class="form-card">
        <div style="margin-bottom:24px">
            <span class="eyebrow">{{ $category->exists ? 'Edit Kategori' : 'Kategori Baru' }}</span>
            <h1 style="margin:8px 0 4px">{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h1>
            <p class="muted">{{ $category->exists ? 'Perbarui informasi kategori produk.' : 'Buat kategori baru untuk mengorganisir produk.' }}</p>
        </div>

        <form class="stack-form" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if($category->exists)@method('PUT')@endif

            <label>Nama kategori
                <input name="name" value="{{ old('name', $category->name) }}" required maxlength="100" placeholder="Contoh: Makanan Kucing">
            </label>
            <label>Slug
                <span class="muted" style="font-weight:400">(opsional, dibuat otomatis jika kosong)</span>
                <input name="slug" value="{{ old('slug', $category->slug) }}" maxlength="120" placeholder="contoh-kategori">
            </label>
            <label>Deskripsi
                <textarea name="description" rows="4" maxlength="2000" placeholder="Deskripsi singkat tentang kategori ini...">{{ old('description', $category->description) }}</textarea>
            </label>
            <div class="form-actions">
                <a class="button button-light" href="{{ route('admin.categories.index') }}">Batal</a>
                <button class="button" type="submit">Simpan kategori</button>
            </div>
        </form>
    </section>
</div>

@endsection
