@extends('layouts.admin')

@section('title', 'Edit Meja')
@section('page-title', 'Edit Meja')

@section('content')
<a href="{{ route('admin.meja.index') }}" style="font-size:.875rem;color:var(--coffee);text-decoration:none;display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1.5rem;">← Kembali</a>
<div class="form-card" style="max-width:500px;">
    <form action="{{ route('admin.meja.update', $table) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Nomor Meja *</label>
            <input type="text" name="number" class="form-control" value="{{ old('number', $table->number) }}" required>
        </div>
        <div class="form-group">
            <label class="form-label">Kapasitas (orang) *</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $table->capacity) }}" min="1" max="50" required>
        </div>
        <div class="form-group">
            <label class="form-label">Lokasi *</label>
            <select name="location" class="form-control" required>
                @foreach($locations as $key => $label)
                <option value="{{ $key }}" {{ old('location', $table->location) === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $table->is_active) ? 'checked' : '' }}>
                <span class="form-label" style="margin:0;">Meja Aktif</span>
            </label>
        </div>
        <div style="display:flex;gap:.75rem;margin-top:1rem;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.meja.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
