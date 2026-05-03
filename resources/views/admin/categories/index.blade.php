@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="stat-card" style="padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid var(--gold);">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); margin-bottom: 0.25rem;">Daftar Kategori</h2>
            <p style="color: #8c7365; font-size: 0.85rem;">Kelola kategori menu untuk mengorganisir hidangan Warkop DKI Anda.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openModal('add')">
            <i data-lucide="plus-circle" style="width: 18px;"></i> Tambah Kategori
        </button>
    </div>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th style="width: 60px; text-align: center;">#</th>
                <th>Kategori</th>
                <th>Slug</th>
                <th style="text-align: center;">Jumlah Menu</th>
                <th>Status</th>
                <th style="text-align: center;">Urutan</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
            <tr>
                <td style="text-align: center; color: #8c7365; font-size: 0.8rem;">{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #f5f0eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #e5e0da;">
                            @if($cat->image)
                                <img src="{{ asset('storage/' . $cat->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i data-lucide="image" style="width: 18px; color: #c47c3e; opacity: 0.5;"></i>
                            @endif
                        </div>
                        <span style="font-weight: 700; color: var(--coffee);">{{ $cat->name }}</span>
                    </div>
                </td>
                <td style="font-family: monospace; font-size: 0.8rem; color: #8c7365;">{{ $cat->slug }}</td>
                <td style="text-align: center;">
                    <span style="background: #fdfaf7; border: 1px solid #f0ebe5; padding: 0.25rem 0.75rem; border-radius: 50px; font-weight: 700; color: var(--coffee); font-size: 0.8rem;">
                        {{ $cat->menus_count }} Menu
                    </span>
                </td>
                <td>
                    @if($cat->is_active)
                        <span class="badge" style="background: #d4edda; color: #155724;">Aktif</span>
                    @else
                        <span class="badge" style="background: #f8d7da; color: #721c24;">Nonaktif</span>
                    @endif
                </td>
                <td style="text-align: center; font-weight: 700;">{{ $cat->sort_order }}</td>
                <td>
                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                        <button type="button" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #3498db;" 
                                onclick="openModal('edit', {{ json_encode($cat) }})" title="Edit Kategori">
                            <i data-lucide="edit-3" style="width: 16px;"></i>
                        </button>
                        <form action="{{ route('admin.kategori.destroy', $cat) }}" method="POST" class="delete-category-form">
                            @csrf @method('DELETE')
                            <button type="button" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #e74c3c;" 
                                    onclick="confirmDelete(this, '{{ $cat->name }}')" title="Hapus Kategori">
                                <i data-lucide="trash-2" style="width: 16px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 4rem; color: #8c7365;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; opacity: 0.5;">
                        <i data-lucide="folder-open" style="width: 48px; height: 48px;"></i>
                        <p>Belum ada kategori tersedia.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem;">
    {{ $categories->links() }}
</div>

{{-- MODAL SYSTEM --}}
<div class="modal-overlay" id="categoryModal" style="display: none;">
    <div class="modal-card" style="max-width: 550px; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #f0ebe5;">
            <h3 id="modalTitle" style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee);">Tambah Kategori</h3>
            <button type="button" onclick="closeModal()" style="background: none; border: none; color: #8c7365; cursor: pointer;">
                <i data-lucide="x" style="width: 24px;"></i>
            </button>
        </div>

        <form id="categoryForm" action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="methodField"></div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                <div style="grid-column: span 2;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Nama Kategori</label>
                    <input type="text" name="name" id="cat_name" required placeholder="Contoh: Kopi Panas" 
                           style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Urutan Tampil</label>
                    <input type="number" name="sort_order" id="cat_order" value="0" min="0"
                           style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Status</label>
                    <select name="is_active" id="cat_status" style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit; background: #fff;">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <div style="grid-column: span 2;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Deskripsi (Opsional)</label>
                    <textarea name="description" id="cat_desc" rows="3" placeholder="Jelaskan kategori ini..."
                              style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <div style="grid-column: span 2;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Gambar Kategori</label>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <div id="image_preview" style="width: 60px; height: 60px; background: #f5f0eb; border-radius: 8px; border: 1px solid #e5e0da; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <i data-lucide="image" style="width: 24px; opacity: 0.3;"></i>
                        </div>
                        <input type="file" name="image" accept="image/*" onchange="previewImage(this)"
                               style="font-size: 0.8rem; flex: 1;">
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="button" class="btn" style="flex: 1; background: #f5f0eb; color: var(--coffee);" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .modal-overlay {
        position: fixed; inset: 0; background: rgba(15,6,0,0.7); backdrop-filter: blur(5px);
        z-index: 1000; display: flex; align-items: center; justify-content: center;
        animation: fadeIn 0.3s ease;
    }
    .modal-card {
        background: #fff; border-radius: 24px; padding: 2rem; width: 95%; 
        box-shadow: 0 25px 50px rgba(0,0,0,0.3); animation: slideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    
    .pagination nav { display: flex; gap: 0.5rem; justify-content: center; }
    .pagination span, .pagination a { 
        padding: 0.5rem 1rem; border-radius: 10px; background: #fff; border: 1px solid #e5e0da;
        color: var(--coffee); text-decoration: none; font-weight: 600; font-size: 0.85rem;
    }
    .pagination .active { background: var(--coffee); color: #fff; border-color: var(--coffee); }
</style>
@endpush

@push('scripts')
<script>
    function openModal(mode, data = null) {
        const modal = document.getElementById('categoryModal');
        const form = document.getElementById('categoryForm');
        const title = document.getElementById('modalTitle');
        const method = document.getElementById('methodField');
        const preview = document.getElementById('image_preview');

        modal.style.display = 'flex';
        
        if (mode === 'edit') {
            title.textContent = 'Edit Kategori';
            form.action = `/admin/kategori/${data.id}`;
            method.innerHTML = '@method("PATCH")';
            
            document.getElementById('cat_name').value = data.name;
            document.getElementById('cat_order').value = data.sort_order;
            document.getElementById('cat_status').value = data.is_active ? 1 : 0;
            document.getElementById('cat_desc').value = data.description || '';
            
            if (data.image) {
                preview.innerHTML = `<img src="/storage/${data.image}" style="width:100%; height:100%; object-fit:cover;">`;
            } else {
                preview.innerHTML = '<i data-lucide="image" style="width: 24px; opacity: 0.3;"></i>';
                lucide.createIcons();
            }
        } else {
            title.textContent = 'Tambah Kategori';
            form.action = '{{ route("admin.kategori.store") }}';
            method.innerHTML = '';
            form.reset();
            preview.innerHTML = '<i data-lucide="image" style="width: 24px; opacity: 0.3;"></i>';
            lucide.createIcons();
        }
        
        lucide.createIcons();
    }

    function closeModal() {
        document.getElementById('categoryModal').style.display = 'none';
    }

    function previewImage(input) {
        const preview = document.getElementById('image_preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function confirmDelete(btn, name) {
        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Apakah Anda yakin ingin menghapus "${name}"? Semua menu dalam kategori ini akan terpengaruh.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#8c7365',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            borderRadius: '20px'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.closest('form').submit();
            }
        })
    }

    // Close modal on click outside
    window.onclick = function(event) {
        const modal = document.getElementById('categoryModal');
        if (event.target == modal) closeModal();
    }
</script>
@endpush
