@extends('layouts.app')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')

<div class="breadcrumbs">
    <a href="{{ route('admin.products.index') }}">Produk</a>
    <span>/</span>
    <span>{{ $product->exists ? 'Ubah: '.$product->name : 'Tambah Produk Baru' }}</span>
</div>

<div class="narrow-card">
    <section class="form-card">
        <div style="margin-bottom:28px">
            <span class="eyebrow">{{ $product->exists ? 'Edit Produk' : 'Produk Baru' }}</span>
            <h1 style="margin:8px 0 4px">{{ $product->exists ? 'Ubah produk' : 'Tambah produk' }}</h1>
            <p class="muted">{{ $product->exists ? 'Perbarui informasi produk yang ada.' : 'Tambahkan produk baru ke katalog toko.' }}</p>
        </div>

        <form class="stack-form" method="POST" enctype="multipart/form-data"
            action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if($product->exists)@method('PUT')@endif

            <label>
                Kategori
                <select name="category_id" required>
                    <option value="">Pilih kategori...</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Nama produk
                <input name="name" value="{{ old('name', $product->name) }}"
                       required maxlength="255" placeholder="Nama produk">
            </label>

            <label>
                Slug
                <span class="muted" style="font-weight:400">(opsional, dibuat otomatis dari nama)</span>
                <input name="slug" value="{{ old('slug', $product->slug) }}"
                       maxlength="255" placeholder="nama-produk-slug">
            </label>

            <label>
                Deskripsi
                <textarea name="description" rows="5" maxlength="5000"
                          placeholder="Deskripsi lengkap produk, bahan, cara pakai, dll...">{{ old('description', $product->description) }}</textarea>
            </label>

            <div class="form-row">
                <label>
                    Harga (Rp)
                    <input type="number" name="price"
                           value="{{ old('price', $product->price) }}"
                           min="0" step="0.01" required placeholder="50000">
                </label>
                <label>
                    Stok
                    <input type="number" name="stock"
                           value="{{ old('stock', $product->stock ?? 0) }}"
                           min="0" required placeholder="0">
                </label>
            </div>

            <label>
                Berat (gram)
                <input type="number" name="weight_gram"
                       value="{{ old('weight_gram', $product->weight_gram ?? 0) }}"
                       min="0" placeholder="0">
            </label>

            <label>
                Foto produk
                <span class="muted" style="font-weight:400">(JPG/PNG/WebP, maks. 4 MB)</span>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       id="image_input">
            </label>

            {{-- Image preview --}}
            <div id="image_preview_wrap" style="{{ $product->image ? '' : 'display:none' }};margin-top:-8px">
                <p class="muted" style="margin-bottom:8px;font-size:12px">
                    {{ $product->image ? 'Foto saat ini:' : 'Preview foto baru:' }}
                </p>
                <img class="form-preview" id="image_preview"
                     src="{{ $product->image ? $product->image_url : '' }}"
                     alt="Preview foto">
            </div>

            <label class="check-row">
                <input type="checkbox" name="is_active" value="1"
                    @checked(old('is_active', $product->is_active ?? true))>
                Produk aktif dan terlihat di toko
            </label>

            <div class="form-actions">
                <a class="button button-light" href="{{ route('admin.products.index') }}">Batal</a>
                <button class="button" type="submit">💾 Simpan Produk</button>
            </div>
        </form>
    </section>
</div>

<script>
document.getElementById('image_input').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function(ev) {
        var wrap = document.getElementById('image_preview_wrap');
        var img  = document.getElementById('image_preview');
        img.src  = ev.target.result;
        wrap.style.display = '';
        wrap.querySelector('p').textContent = 'Preview foto baru:';
    };
    reader.readAsDataURL(file);
});
</script>

@endsection
