@extends('layouts.admin')

@section('title', 'Detail Reservasi')
@section('page-title', 'Detail Reservasi')

@section('content')
<a href="{{ route('admin.reservations.index') }}" class="btn" style="background: #f5f0eb; color: var(--coffee); padding: 0.6rem 1.2rem; margin-bottom: 2rem; border-radius: 10px;">
    <i data-lucide="arrow-left" style="width: 16px;"></i> Kembali ke Daftar
</a>

<div style="display: grid; grid-template-columns: 1fr 340px; gap: 2rem; align-items: start;">
    <!-- Main Info -->
    <div>
        <div class="stat-card" style="padding: 2.5rem; border-radius: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #f0ebe5;">
                <div>
                    <div style="font-size: 0.75rem; color: #8c7365; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Informasi Reservasi</div>
                    <h2 style="font-family: 'Poppins', sans-serif; font-weight: 800; color: var(--coffee); font-size: 1.75rem; display: flex; align-items: center; gap: 1rem;">
                        {{ $reservation->reservation_code }}
                        <span style="font-size: 0.8rem; background: #fdfaf7; color: #8c7365; padding: 0.35rem 0.75rem; border-radius: 8px; border: 1px solid #f0ebe5; font-family: monospace;">#RSV</span>
                    </h2>
                </div>
                <span class="badge {{ $reservation->status_badge_class }}" style="padding: 0.6rem 1.2rem; border-radius: 50px; font-size: 0.85rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    {{ $reservation->status_label }}
                </span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Column 1 -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="user" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Nama Pelanggan</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $reservation->name }}</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="phone" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Nomor Telepon</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $reservation->phone }}</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="mail" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Alamat Email</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $reservation->email ?? '-' }}</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="armchair" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Meja</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">Meja {{ $reservation->meja?->number ?? '-' }} ({{ $reservation->meja?->location_label ?? '-' }})</div>
                        </div>
                    </div>
                </div>

                <!-- Column 2 -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="calendar" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Tanggal</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $reservation->date->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="clock" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Waktu</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $reservation->time }} - {{ $reservation->end_time }} WIB</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="users" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Jumlah Orang</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $reservation->people_count }} Orang</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="history" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Waktu Reservasi</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $reservation->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            @if($reservation->notes)
            <div style="background: #fffaf5; border-radius: 16px; padding: 1.5rem; margin-top: 2.5rem; border: 1px dashed var(--gold);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                    <i data-lucide="sticky-note" style="width: 18px; color: var(--gold);"></i>
                    <div style="font-size: 0.8rem; font-weight: 800; color: var(--coffee); text-transform: uppercase; letter-spacing: 0.1em;">Catatan Tambahan</div>
                </div>
                <p style="font-size: 0.95rem; line-height: 1.6; color: #4a3a30; margin: 0;">{{ $reservation->notes }}</p>
            </div>
            @endif
        </div>

        @if($reservation->order)
        <div class="stat-card" style="margin-top: 1.5rem; border-radius: 20px; padding: 1.5rem 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="width: 50px; height: 50px; background: rgba(52,152,219,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #3498db;">
                        <i data-lucide="receipt" style="width: 24px;"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #8c7365; font-weight: 700; text-transform: uppercase;">Pesanan Terkait</div>
                        <div style="font-weight: 800; color: var(--coffee); font-size: 1.1rem;">{{ $reservation->order->order_code }}</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span class="badge {{ $reservation->order->status_badge_class }}" style="padding: 0.4rem 1rem; border-radius: 50px;">{{ $reservation->order->status_label }}</span>
                    <a href="{{ route('admin.orders.show', $reservation->order) }}" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.8rem;">Lihat Rincian Pesanan</a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar Actions -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="stat-card" style="padding: 2rem; border-radius: 24px;">
            <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="refresh-cw" style="width: 20px; color: var(--gold);"></i>
                Update Status
            </h3>
            
            <form action="{{ route('admin.reservations.updateStatus', $reservation) }}" method="POST">
                @csrf @method('PATCH')
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #8c7365; margin-bottom: 0.5rem; text-transform: uppercase;">Status Baru</label>
                    <select name="status" style="width: 100%; padding: 0.85rem; border: 1.5px solid #e5e0da; border-radius: 12px; font-family: inherit; font-weight: 600; color: var(--coffee); background: #fff;">
                        @foreach(config('warkop.reservation_statuses') as $key => $label)
                            <option value="{{ $key }}" {{ $reservation->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 0.9rem;">
                    <i data-lucide="save" style="width: 18px;"></i> Simpan Perubahan
                </button>
            </form>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #f0ebe5;">
                <a href="{{ 'https://wa.me/'.$reservation->phone }}" target="_blank" class="btn" style="width: 100%; padding: 0.85rem; background: #2ecc71; color: #fff; font-size: 0.85rem;">
                    <i data-lucide="message-circle" style="width: 18px;"></i> Chat WhatsApp Pelanggan
                </a>
            </div>
        </div>

        <div class="stat-card" style="padding: 1.5rem; border-radius: 20px; background: #fdfaf7; border-color: #f0ebe5;">
            <div style="display: flex; flex-direction: column; gap: 0.75rem; text-align: center; opacity: 0.7;">
                <i data-lucide="info" style="width: 24px; color: var(--gold); margin: 0 auto;"></i>
                <p style="font-size: 0.75rem; color: #8c7365; line-height: 1.5;">Pastikan data sudah sesuai sebelum melakukan konfirmasi kehadiran pelanggan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
