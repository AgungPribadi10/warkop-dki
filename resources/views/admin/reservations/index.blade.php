@extends('layouts.admin')

@section('title', 'Manajemen Reservasi')
@section('page-title', 'Manajemen Reservasi')

@section('content')
<!-- Professional Filter Bar -->
<div class="stat-card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <form action="{{ route('admin.reservations.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #8c7365; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Cari Reservasi</label>
            <div style="position: relative;">
                <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; color: #8c7365;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama / Kode / HP..." 
                       style="width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-size: 0.85rem;">
            </div>
        </div>
        
        <div class="form-group" style="margin-bottom: 0;">
            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #8c7365; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Status</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-size: 0.85rem; background: #fff;">
                <option value="">Semua Status</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #8c7365; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Pilih Tanggal</label>
            <input type="date" name="date" value="{{ request('date') }}" 
                   style="width: 100%; padding: 0.75rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-size: 0.85rem;">
        </div>

        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex: 2; padding: 0.75rem;">
                <i data-lucide="filter" style="width: 16px;"></i> Filter
            </button>
            <a href="{{ route('admin.reservations.index') }}" class="btn" style="flex: 1; padding: 0.75rem; background: #f5f0eb; color: var(--coffee);">
                <i data-lucide="rotate-ccw" style="width: 16px;"></i>
            </a>
        </div>
    </form>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Waktu Kunjungan</th>
                <th style="text-align: center;">Meja & Pax</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $r)
            <tr>
                <td>
                    <span style="font-family: monospace; font-weight: 700; color: var(--coffee); background: #fdfaf7; padding: 0.35rem 0.65rem; border-radius: 6px; border: 1px solid #f0ebe5;">
                        {{ $r->reservation_code }}
                    </span>
                </td>
                <td>
                    <div style="font-weight: 700; color: var(--coffee);">{{ $r->name }}</div>
                    <div style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.75rem; color: #8c7365; margin-top: 0.2rem;">
                        <i data-lucide="phone" style="width: 12px;"></i> {{ $r->phone }}
                    </div>
                </td>
                <td>
                    <div style="font-weight: 700; color: var(--coffee);">{{ $r->date->translatedFormat('d M Y') }}</div>
                    <div style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.75rem; color: #8c7365; margin-top: 0.2rem;">
                        <i data-lucide="clock" style="width: 12px;"></i> {{ substr($r->time, 0, 5) }} WIB
                    </div>
                </td>
                <td style="text-align: center;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 0.4rem;">
                        <span style="font-weight: 700; background: #f5f0eb; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.85rem;">{{ $r->meja?->number ?? '-' }}</span>
                        <span style="font-size: 0.7rem; color: #8c7365;">{{ $r->people_count }} Orang</span>
                    </div>
                </td>
                <td>
                    <span class="badge {{ $r->status_badge_class }}" style="padding: 0.5rem 0.8rem; border-radius: 50px;">
                        {{ $r->status_label }}
                    </span>
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                        <a href="{{ route('admin.reservations.show', $r) }}" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #3498db;" title="Lihat Detail">
                            <i data-lucide="eye" style="width: 16px;"></i>
                        </a>
                        @if($r->status === 'pending')
                            <form action="{{ route('admin.reservations.updateStatus', $r) }}" method="POST" style="display: inline;">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="confirmed">
                                <button type="button" class="btn" style="background: #d4edda; border: 1px solid #c3e6cb; padding: 0.5rem; color: #155724;" 
                                        onclick="confirmAction(this, 'Konfirmasi', 'Apakah Anda ingin mengkonfirmasi reservasi ini?')">
                                    <i data-lucide="check-circle" style="width: 16px;"></i>
                                </button>
                            </form>
                        @endif
                        @if($r->status === 'confirmed')
                            <form action="{{ route('admin.reservations.updateStatus', $r) }}" method="POST" style="display: inline;">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="button" class="btn" style="background: #e1f5fe; border: 1px solid #b3e5fc; padding: 0.5rem; color: #01579b;" 
                                        onclick="confirmAction(this, 'Selesai', 'Selesaikan reservasi ini?')">
                                    <i data-lucide="award" style="width: 16px;"></i>
                                </button>
                            </form>
                        @endif
                        @if(in_array($r->status, ['pending', 'confirmed']))
                            <form action="{{ route('admin.reservations.updateStatus', $r) }}" method="POST" style="display: inline;">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="button" class="btn" style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 0.5rem; color: #721c24;" 
                                        onclick="confirmAction(this, 'Batalkan', 'Batalkan reservasi ini?')">
                                    <i data-lucide="x-circle" style="width: 16px;"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 5rem; color: #8c7365;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; opacity: 0.5;">
                        <i data-lucide="calendar-x" style="width: 48px; height: 48px;"></i>
                        <p>Tidak ada data reservasi yang ditemukan.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 2rem;">
    {{ $reservations->links() }}
</div>
@endsection

@push('scripts')
<script>
    function confirmAction(btn, action, message) {
        Swal.fire({
            title: action + ' Reservasi?',
            text: message,
            icon: action === 'Batalkan' ? 'error' : 'question',
            showCancelButton: true,
            confirmButtonColor: action === 'Batalkan' ? '#e74c3c' : '#27ae60',
            cancelButtonColor: '#8c7365',
            confirmButtonText: 'Ya, ' + action + '!',
            cancelButtonText: 'Kembali',
            borderRadius: '20px'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.closest('form').submit();
            }
        })
    }
</script>
@endpush
