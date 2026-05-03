@extends('layouts.admin')

@section('title', 'Manajemen Meja')
@section('page-title', 'Pengaturan Meja')

@section('content')
<div class="stat-card" style="padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid var(--gold);">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); margin-bottom: 0.25rem;">Daftar Meja</h2>
            <p style="color: #8c7365; font-size: 0.85rem;">Atur kapasitas dan lokasi meja untuk sistem reservasi Warkop DKI.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openModal('add')">
            <i data-lucide="plus-circle" style="width: 18px;"></i> Tambah Meja
        </button>
    </div>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th style="width: 60px; text-align: center;">#</th>
                <th>Nomor Meja</th>
                <th style="text-align: center;">Kapasitas</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tables as $table)
            <tr>
                <td style="text-align: center; color: #8c7365; font-size: 0.8rem;">{{ ($tables->currentPage() - 1) * $tables->perPage() + $loop->iteration }}</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px solid #f0ebe5; color: var(--coffee);">
                            <i data-lucide="layout-grid" style="width: 18px;"></i>
                        </div>
                        <span style="font-weight: 700; color: var(--coffee); font-size: 1rem;">Meja {{ $table->number }}</span>
                    </div>
                </td>
                <td style="text-align: center;">
                    <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: #f5f0eb; padding: 0.35rem 0.75rem; border-radius: 6px; color: var(--coffee); font-weight: 600; font-size: 0.85rem;">
                        <i data-lucide="users" style="width: 14px;"></i>
                        {{ $table->capacity }} Orang
                    </div>
                </td>
                <td>
                    <span style="background: rgba(52,152,219,0.1); color: #3498db; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 700;">
                        {{ $table->location_label }}
                    </span>
                </td>
                <td>
                    @if($table->is_active)
                        <span class="badge" style="background: #d4edda; color: #155724;">Aktif</span>
                    @else
                        <span class="badge" style="background: #f8d7da; color: #721c24;">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                        <button type="button" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #3498db;" 
                                onclick="openModal('edit', {{ json_encode($table) }})" title="Edit Meja">
                            <i data-lucide="edit-3" style="width: 16px;"></i>
                        </button>
                        <form action="{{ route('admin.meja.destroy', $table) }}" method="POST" class="delete-table-form">
                            @csrf @method('DELETE')
                            <button type="button" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #e74c3c;" 
                                    onclick="confirmDelete(this, '{{ $table->number }}')" title="Hapus Meja">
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
                        <i data-lucide="armchair" style="width: 48px; height: 48px;"></i>
                        <p>Belum ada meja yang dikonfigurasi.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem;">
    {{ $tables->links() }}
</div>

{{-- MODAL SYSTEM --}}
<div class="modal-overlay" id="tableModal" style="display: none;">
    <div class="modal-card" style="max-width: 500px; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #f0ebe5;">
            <h3 id="modalTitle" style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee);">Tambah Meja Baru</h3>
            <button type="button" onclick="closeModal()" style="background: none; border: none; color: #8c7365; cursor: pointer;">
                <i data-lucide="x" style="width: 24px;"></i>
            </button>
        </div>

        <form id="tableForm" action="{{ route('admin.meja.store') }}" method="POST">
            @csrf
            <div id="methodField"></div>
            
            <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Nomor Meja</label>
                    <input type="text" name="number" id="table_number" required placeholder="Contoh: A1" 
                           style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Kapasitas (Orang)</label>
                        <input type="number" name="capacity" id="table_capacity" required min="1" max="50" placeholder="4"
                               style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Lokasi</label>
                        <select name="location" id="table_location" required style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit; background: #fff;">
                            @foreach($locations as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">Status</label>
                    <select name="is_active" id="table_status" style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-family: inherit; background: #fff;">
                        <option value="1">Aktif (Tersedia untuk Reservasi)</option>
                        <option value="0">Nonaktif (Dalam Perbaikan/Tutup)</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 2.5rem; display: flex; gap: 1rem;">
                <button type="button" class="btn" style="flex: 1; background: #f5f0eb; color: var(--coffee);" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Simpan Konfigurasi</button>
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
        const modal = document.getElementById('tableModal');
        const form = document.getElementById('tableForm');
        const title = document.getElementById('modalTitle');
        const method = document.getElementById('methodField');

        modal.style.display = 'flex';
        
        if (mode === 'edit') {
            title.textContent = 'Edit Konfigurasi Meja';
            form.action = `/admin/meja/${data.id}`;
            method.innerHTML = '@method("PATCH")';
            
            document.getElementById('table_number').value = data.number;
            document.getElementById('table_capacity').value = data.capacity;
            document.getElementById('table_location').value = data.location;
            document.getElementById('table_status').value = data.is_active ? 1 : 0;
        } else {
            title.textContent = 'Tambah Meja Baru';
            form.action = '{{ route("admin.meja.store") }}';
            method.innerHTML = '';
            form.reset();
        }
        
        lucide.createIcons();
    }

    function closeModal() {
        document.getElementById('tableModal').style.display = 'none';
    }

    function confirmDelete(btn, number) {
        Swal.fire({
            title: 'Hapus Meja?',
            text: `Apakah Anda yakin ingin menghapus "Meja ${number}"? Tindakan ini tidak dapat dibatalkan jika ada reservasi terkait.`,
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
        const modal = document.getElementById('tableModal');
        if (event.target == modal) closeModal();
    }
</script>
@endpush
