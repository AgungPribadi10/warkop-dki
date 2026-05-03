@extends('layouts.admin')

@section('title', 'Absensi Karyawan')
@section('page-title', 'Absensi Karyawan')

@section('content')
<div class="stat-grid" style="grid-template-columns: 1fr; margin-bottom: 2rem;">
    <div class="stat-card" style="display: flex; justify-content: space-between; align-items: center; padding: 2rem;">
        <div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--coffee);">Halo, {{ auth()->user()->name }}! 👋</h3>
            <p style="color: #7a6052; font-size: 0.9rem;">
                @if(!$activeAttendance)
                    Anda belum memulai shift hari ini. Silakan klik tombol di samping untuk mencatat kehadiran.
                @else
                    Anda sedang dalam masa kerja sejak pukul <strong>{{ \Carbon\Carbon::parse($activeAttendance->clock_in)->format('H:i') }}</strong>. Klik tombol jika shift sudah selesai.
                @endif
            </p>
        </div>
        
        <div>
            @if(!$activeAttendance)
                <form action="{{ route('admin.attendance.clock-in') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1rem; border-radius: 14px; box-shadow: 0 4px 15px rgba(212,168,67,0.3);">
                        📍 Absen Masuk Sekarang
                    </button>
                </form>
            @else
                <form action="{{ route('admin.attendance.clock-out') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger" style="padding: 1rem 2.5rem; font-size: 1rem; border-radius: 14px; background: #c0392b; border: none; box-shadow: 0 4px 15px rgba(192,57,43,0.3);">
                        ✅ Shift Selesai
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="page-header">
    <h2>Riwayat Kehadiran</h2>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nama Karyawan</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
                <th>Durasi Kerja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td style="font-weight: 600;">{{ $attendance->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</td>
                    <td style="color: #2d7a4f; font-weight: 600;">{{ \Carbon\Carbon::parse($attendance->clock_in)->format('H:i') }}</td>
                    <td style="color: #c0392b; font-weight: 600;">
                        {{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i') : '-' }}
                    </td>
                    <td>
                        <span class="badge {{ $attendance->status === 'present' ? 'badge-success' : 'badge-warning' }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </td>
                    <td>
                        @if($attendance->clock_out)
                            @php
                                $in = \Carbon\Carbon::parse($attendance->clock_in);
                                $out = \Carbon\Carbon::parse($attendance->clock_out);
                                $diff = $in->diffInMinutes($out);
                                $hours = floor($diff / 60);
                                $mins = $diff % 60;
                            @endphp
                            {{ $hours }} Jam {{ $mins }} Menit
                        @else
                            <span style="color: #7a6052; font-style: italic;">Sedang bekerja...</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 3rem; color: #7a6052;">
                        Belum ada data absensi tercatat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem;">
    {{ $attendances->links() }}
</div>
@endsection
