@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<a href="{{ route('admin.kategori.index') }}" style="font-size:.875rem;color:var(--coffee);text-decoration:none;display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1.5rem;">← Kembali</a>
<div class="form-card">
    <form action="{{ route('admin.kategori.update', $category) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Nama Kategori *</label>
                <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name', $category->name) }}" required>
                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Gambar Baru (kosongkan jika tidak berubah)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if($category->image)
                <div style="margin-top:.5rem;font-size:.8rem;color:#7a6052;">Gambar saat ini: {{ basename($category->image) }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $category->sort_order) }}" min="0">
            </div>
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                <span class="form-label" style="margin:0;">Aktif</span>
            </label>
        </div>
        <div style="display:flex;gap:.75rem;margin-top:1rem;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
