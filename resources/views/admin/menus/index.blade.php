@extends('layouts.admin')

@section('title', 'Produk Menu')
@section('page-title', 'Manajemen Menu')

@section('content')
<div class="stat-card" style="padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid var(--gold);">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); margin-bottom: 0.25rem;">Daftar Menu</h2>
            <p style="color: #8c7365; font-size: 0.85rem;">Kelola hidangan dan minuman terbaik Warkop DKI Anda di sini.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openModal('add')">
            <i data-lucide="plus-circle" style="width: 18px;"></i> Tambah Menu
        </button>
    </div>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th style="width: 60px; text-align: center;">#</th>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
            <tr>
                <td style="text-align: center; color: #8c7365; font-size: 0.8rem;">{{ ($menus->currentPage() - 1) * $menus->perPage() + $loop->iteration }}</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 50px; height: 50px; background: #f5f0eb; border-radius: 10px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #e5e0da;">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i data-lucide="coffee" style="width: 20px; color: #c47c3e; opacity: 0.4;"></i>
                            @endif
                        </div>
                        <div>
                            <div style="font-weight: 700; color: var(--coffee);">{{ $menu->name }}</div>
                            <div style="font-size: 0.75rem; color: #8c7365;">{{ $menu->slug }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="background: rgba(212,168,67,0.1); color: var(--gold); padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 700;">
                        {{ $menu->category->name }}
                    </span>
                </td>
                <td style="font-weight: 700; color: var(--coffee);">{{ $menu->formatted_price }}</td>
                <td>
                    @if($menu->is_available)
                        <span class="badge" style="background: #d4edda; color: #155724;">Tersedia</span>
                    @else
                        <span class="badge" style="background: #f8d7da; color: #721c24;">Habis</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                        <button type="button" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #3498db;" 
                                onclick="openModal('edit', {{ json_encode($menu) }})" title="Edit Menu">
                            <i data-lucide="edit-3" style="width: 16px;"></i>
                        </button>
                        <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="delete-menu-form">
                            @csrf @method('DELETE')
                            <button type="button" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #e74c3c;" 
                                    onclick="confirmDelete(this, '{{ $menu->name }}')" title="Hapus Menu">
                                <i data-lucide="trash-2" style="width: 16px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 4rem; color: #8c7365;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; opacity: 0.5;">
                        <i data-lucide="utensils" style="width: 48px; height: 48px;"></i>
                        <p>Belum ada menu yang didaftarkan.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem;">
    {{ $menus->links() }}
</div>

{{-- MODAL SYSTEM --}}
<div class="modal-overlay" id="menuModal" style="display: none;">
    <div class="modal-card" style="max-width: 650px; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #f0ebe5;">
            <h3 id="modalTitle" style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee);">Tambah Menu Baru</h3>
            <button type="button" onclick="closeModal()" style="background: none; border: none; color: #8c7365; cursor: pointer;">
                <i data-lucide="x" style="width: 24px;"></i>
            </button>
        </div>

        <form id="menuForm" action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="methodField"></div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                <div style="grid-column: span 2;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Nama Menu</label>
                    <input type="text" name="name" id="menu_name" required placeholder="Contoh: Es Kopi Susu Aren" 
                           style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Kategori</label>
                    <select name="category_id" id="menu_category" required style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit; background: #fff;">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Harga (Rp)</label>
                    <input type="number" name="price" id="menu_price" required min="0" placeholder="15000"
                           style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit;">
                </div>

                <div style="grid-column: span 2;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Deskripsi Singkat</label>
                    <textarea name="description" id="menu_desc" rows="3" placeholder="Jelaskan kelezatan menu ini..."
                              style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Status Ketersediaan</label>
                    <select name="is_available" id="menu_status" style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit; background: #fff;">
                        <option value="1">Tersedia</option>
                        <option value="0">Stok Habis</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Foto Menu</label>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <div id="image_preview" style="width: 50px; height: 50px; background: #f5f0eb; border-radius: 8px; border: 1px solid #e5e0da; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <i data-lucide="image" style="width: 20px; opacity: 0.3;"></i>
                        </div>
                        <input type="file" name="image" accept="image/*" onchange="previewImage(this)"
                               style="font-size: 0.75rem; flex: 1;">
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="button" class="btn" style="flex: 1; background: #f5f0eb; color: var(--coffee);" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Simpan Produk</button>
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
        background: #fff; border-radius: 24px; padding: 2.5rem; width: 95%; 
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
        const modal = document.getElementById('menuModal');
        const form = document.getElementById('menuForm');
        const title = document.getElementById('modalTitle');
        const method = document.getElementById('methodField');
        const preview = document.getElementById('image_preview');

        modal.style.display = 'flex';
        
        if (mode === 'edit') {
            title.textContent = 'Edit Produk Menu';
            form.action = `/admin/menu/${data.id}`;
            method.innerHTML = '@method("PATCH")';
            
            document.getElementById('menu_name').value = data.name;
            document.getElementById('menu_category').value = data.category_id;
            document.getElementById('menu_price').value = data.price;
            document.getElementById('menu_status').value = data.is_available ? 1 : 0;
            document.getElementById('menu_desc').value = data.description || '';
            
            if (data.image) {
                preview.innerHTML = `<img src="/storage/${data.image}" style="width:100%; height:100%; object-fit:cover;">`;
            } else {
                preview.innerHTML = '<i data-lucide="image" style="width: 20px; opacity: 0.3;"></i>';
                lucide.createIcons();
            }
        } else {
            title.textContent = 'Tambah Menu Baru';
            form.action = '{{ route("admin.menu.store") }}';
            method.innerHTML = '';
            form.reset();
            preview.innerHTML = '<i data-lucide="image" style="width: 20px; opacity: 0.3;"></i>';
            lucide.createIcons();
        }
        
        lucide.createIcons();
    }

    function closeModal() {
        document.getElementById('menuModal').style.display = 'none';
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
            title: 'Hapus Menu?',
            text: `Apakah Anda yakin ingin menghapus "${name}" dari daftar menu?`,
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
        const modal = document.getElementById('menuModal');
        if (event.target == modal) closeModal();
    }
</script>
@endpush
