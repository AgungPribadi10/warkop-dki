@extends('layouts.admin')

@section('title', 'Tambah Meja')
@section('page-title', 'Tambah Meja')

@section('content')
<a href="{{ route('admin.meja.index') }}" style="font-size:.875rem;color:var(--coffee);text-decoration:none;display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1.5rem;">← Kembali</a>
<div class="form-card" style="max-width:500px;">
    <form action="{{ route('admin.meja.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Nomor Meja *</label>
            <input type="text" name="number" class="form-control {{ $errors->has('number') ? 'is-invalid' : '' }}" value="{{ old('number') }}" placeholder="Contoh: A1, B3, VIP1" required>
            @error('number') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Kapasitas (orang) *</label>
            <input type="number" name="capacity" class="form-control {{ $errors->has('capacity') ? 'is-invalid' : '' }}" value="{{ old('capacity', 4) }}" min="1" max="50" required>
            @error('capacity') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Lokasi *</label>
            <select name="location" class="form-control" required>
                @foreach($locations as $key => $label)
                <option value="{{ $key }}" {{ old('location') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <span class="form-label" style="margin:0;">Meja Aktif</span>
            </label>
        </div>
        <div style="display:flex;gap:.75rem;margin-top:1rem;">
            <button type="submit" class="btn btn-primary">Simpan Meja</button>
            <a href="{{ route('admin.meja.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
