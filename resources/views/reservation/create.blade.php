@extends('layouts.main')

@section('title', 'Reservasi Meja')

@section('content')
<section class="section">
<div class="section-inner" style="max-width:800px;">
    <h1 class="section-title">Reservasi Meja</h1>
    <div class="divider"></div>
    <p class="section-subtitle">Amankan meja Anda lebih awal — gratis!</p>

    <div style="background:#fff;border-radius:20px;padding:2.5rem;box-shadow:0 4px 20px rgba(26,10,0,.08);">
        <form action="{{ route('reservation.store') }}" method="POST" id="reservasiForm">
            @csrf

            <!-- Guest Info -->
            <h3 style="font-size:1rem;font-weight:700;color:var(--coffee-dark);margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:2px solid var(--coffee-cream);display:flex;align-items:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:0.5rem;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Informasi Tamu
            </h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Nama Lengkap <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}" placeholder="Nama Anda" required>
                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Nomor Telepon <span style="color:var(--danger);">*</span></label>
                    <input type="tel" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" 
                           value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" 
                           pattern="(\+62|62|0)8[0-9]{8,13}"
                           title="Gunakan format: 08xxx atau +628xxx (minimal 10 digit)"
                           required>
                    <small style="font-size:.7rem;color:var(--text-muted);display:block;margin-top:.3rem;">Contoh: 08123456789 (Min. 10 digit)</small>
                    @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email <span style="color:var(--danger);">*</span></label>
                <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" value="{{ old('email') }}" placeholder="email@anda.com" required>
                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <!-- Schedule -->
            <h3 style="font-size:1rem;font-weight:700;color:var(--coffee-dark);margin-bottom:1.25rem;margin-top:1.5rem;padding-bottom:.75rem;border-bottom:2px solid var(--coffee-cream);display:flex;align-items:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:0.5rem;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Jadwal Booking
            </h3>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Tanggal <span style="color:var(--danger);">*</span></label>
                    <input type="date" name="date" id="tanggal" class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" value="{{ old('date') }}" min="{{ date('Y-m-d') }}" required>
                    @error('date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Waktu (Sesi 2 Jam) <span style="color:var(--danger);">*</span></label>
                    <select name="time" id="waktu" class="form-control {{ $errors->has('time') ? 'is-invalid' : '' }}" required>
                        <option value="">-- Pilih Waktu --</option>
                        @foreach($timeSlots as $slot)
                            @php $end = \Carbon\Carbon::createFromFormat('H:i', $slot)->addHours(2)->format('H:i'); @endphp
                            <option value="{{ $slot }}" {{ old('time') === $slot ? 'selected' : '' }}>{{ $slot }} - {{ $end }}</option>
                        @endforeach
                    </select>
                    @error('time') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Jumlah Orang <span style="color:var(--danger);">*</span></label>
                    <input type="number" name="people_count" id="jumlahOrang" class="form-control {{ $errors->has('people_count') ? 'is-invalid' : '' }}" value="{{ old('people_count', 2) }}" min="1" max="50" required>
                    @error('people_count') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Pilih Meja -->
            <div class="form-group">
                <label class="form-label">Pilih Meja <span style="color:var(--danger);">*</span></label>
                <div id="tableStatus" style="font-size:.8rem;color:var(--text-muted);margin-bottom:.75rem;">Silakan pilih tanggal dan waktu untuk melihat meja yang tersedia.</div>
                <div id="tableGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.75rem;">
                    @foreach($tables as $table)
                    <label id="tableLbl-{{ $table->id }}" style="cursor:pointer;">
                        <input type="radio" name="table_id" value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'checked' : '' }} style="display:none;" class="table-radio" id="tbl-{{ $table->id }}">
                        <div class="table-card" id="tableCard-{{ $table->id }}" style="border:2px solid rgba(107, 58, 31, 0.1);border-radius:12px;padding:1.25rem 1rem;text-align:center;transition:all .3s cubic-bezier(0.4, 0, 0.2, 1); background: #fff;">
                            <div style="margin-bottom:.75rem; display: flex; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 4px 6px rgba(212,168,67,0.3));">
                                    <path d="M4 10h16M5 10l-2 5v5h2v-3h14v3h2v-5l-2-5M8 10V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v4"/>
                                </svg>
                            </div>
                            <div style="font-weight:800;font-size:1.05rem;color:var(--coffee-dark);margin-bottom:0.25rem;font-family:'Playfair Display',serif;">Meja {{ $table->number }}</div>
                            <div style="font-size:.75rem;color:var(--text-muted);font-weight:500;">{{ ucfirst($table->location) }} • {{ $table->capacity }} Orang</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('table_id') <span class="invalid-feedback" style="display:block;margin-top:.5rem;">{{ $message }}</span> @enderror
            </div>

            <!-- Catatan -->
            <div class="form-group">
                <label class="form-label">Permintaan Khusus (opsional)</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Perayaan ulang tahun, kursi dekat jendela, dll.">{{ old('notes') }}</textarea>
            </div>

            <!-- Duration Info -->
            <div style="background:var(--coffee-cream);border-radius:10px;padding:1rem 1.25rem;margin-bottom:1.5rem;font-size:.85rem;color:var(--coffee-main);display:flex;align-items:flex-start;gap:.6rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>Setiap sesi reservasi berlangsung selama <strong>2 jam</strong>. Satu meja per sesi tamu.</span>
            </div>

            @if(isset($cartCount) && $cartCount > 0)
                <button type="submit" class="btn btn-primary btn-full btn-lg" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    Lanjut ke Pembayaran
                </button>
            @else
                <button type="submit" class="btn btn-primary btn-full btn-lg" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Konfirmasi Reservasi
                </button>
            @endif
        </form>
    </div>
</div>
</section>
@endsection

@push('scripts')
<script>
const tanggalEl = document.getElementById('tanggal');
const waktuEl = document.getElementById('waktu');
const statusEl = document.getElementById('tableStatus');

async function checkTables() {
    const date = tanggalEl.value;
    const time = waktuEl.value;
    if (!date || !time) return;

    const currentSelected = document.querySelector('.table-radio:checked')?.value;
    statusEl.textContent = 'Memeriksa ketersediaan...';

    try {
        const resp = await fetch('{{ route("reservation.available-tables") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ date, time })
        });
        const data = await resp.json();
        const availableIds = data.tables.map(t => t.id);

        document.querySelectorAll('.table-radio').forEach(radio => {
            const id = parseInt(radio.value);
            const card = document.getElementById('tableCard-' + id);
            const lbl = document.getElementById('tableLbl-' + id);
            
            if (availableIds.includes(id)) {
                card.style.borderColor = (currentSelected == id) ? 'var(--coffee-light)' : '#e8ddd5';
                card.style.background = (currentSelected == id) ? 'var(--coffee-cream)' : '#fff';
                card.style.opacity = '1';
                lbl.style.cursor = 'pointer';
                radio.disabled = false;
            } else {
                card.style.borderColor = '#f5c6cb';
                card.style.background = '#fdf0f0';
                card.style.opacity = '.55';
                lbl.style.cursor = 'not-allowed';
                radio.disabled = true;
                if (radio.checked) radio.checked = false;
            }
        });

        statusEl.textContent = availableIds.length + ' meja tersedia untuk ' + time;
    } catch(e) {
        statusEl.textContent = 'Gagal memuat ketersediaan.';
    }
}

tanggalEl.addEventListener('change', checkTables);
waktuEl.addEventListener('change', checkTables);

// Run on page load if values exist (handles validation redirect)
if (tanggalEl.value && waktuEl.value) {
    checkTables();
}

// Highlight selected table
document.addEventListener('change', (e) => {
    if (e.target.classList.contains('table-radio')) {
        document.querySelectorAll('.table-card').forEach(c => {
            c.style.borderColor = '#e8ddd5';
            c.style.background = '#fff';
            c.style.boxShadow = 'none';
        });
        const card = document.getElementById('tableCard-' + e.target.value);
        if (card && e.target.checked) {
            card.style.borderColor = 'var(--coffee-light)';
            card.style.background = 'var(--coffee-cream)';
            card.style.boxShadow = '0 0 0 3px rgba(196,124,62,.2)';
        }
    }
});
</script>
@endpush
