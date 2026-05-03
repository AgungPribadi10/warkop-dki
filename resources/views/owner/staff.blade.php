@extends('layouts.admin')

@section('title', 'Monitoring Karyawan')
@section('page-title', 'Staff Monitoring')

@push('styles')
<style>
    .staff-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    .ss-card {
        background: #fff;
        border-radius: 24px;
        padding: 1.5rem 1.75rem;
        box-shadow: 0 10px 30px rgba(26, 10, 0, 0.04);
        display: flex;
        align-items: center;
        gap: 1.25rem;
        border: 1px solid #f0ebe5;
        transition: all 0.3s ease;
    }
    .ss-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(212, 168, 67, 0.12); border-color: var(--gold); }
    
    .ss-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .ss-val { font-size: 1.75rem; font-weight: 800; color: #1a0a00; line-height: 1; font-family: 'Poppins', sans-serif; }
    .ss-lbl { font-size: 0.7rem; color: #8c7365; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 700; margin-top: 0.35rem; }

    .staff-table-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(26, 10, 0, 0.04);
        border: 1px solid #f0ebe5;
        overflow: hidden;
    }
    
    .table-header {
        padding: 1.75rem 2rem;
        background: #fdfaf7;
        border-bottom: 1px solid #f0ebe5;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .badge-presence {
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .badge-present { background: rgba(46, 204, 113, 0.1); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.2); }
    .badge-late { background: rgba(241, 196, 15, 0.1); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.2); }
    .badge-absent { background: rgba(231, 76, 60, 0.1); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.2); }
    .badge-notset { background: #f5f0eb; color: #8c7365; border: 1px solid #f0ebe5; }

    .history-dots { display: flex; gap: 4px; }
    .dot { width: 12px; height: 12px; border-radius: 4px; transition: transform 0.2s; cursor: pointer; }
    .dot:hover { transform: scale(1.3); }
    .dot-present { background: #2ecc71; }
    .dot-late { background: #f1c40f; }
    .dot-absent { background: #e74c3c; }
    .dot-none { background: #f0ebe5; }
</style>
@endpush

@section('content')

<!-- Quick Stats Header -->
<div style="background: #fff; border-radius: 20px; padding: 1.25rem 2rem; margin-bottom: 2.5rem; border: 1px solid #f0ebe5; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <div style="background: rgba(107, 58, 31, 0.1); color: var(--coffee); padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.75rem; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase;">
            <i data-lucide="shield-check" style="width: 14px; vertical-align: middle; margin-right: 4px;"></i> Staff Monitor
        </div>
        <p style="font-size: 0.85rem; color: #8c7365; font-weight: 500;">Monitor kehadiran staf secara real-time. Data diperbarui setiap kali staf melakukan absensi.</p>
    </div>
    <div style="font-weight: 700; color: var(--coffee); font-size: 0.9rem;">
        <i data-lucide="calendar" style="width: 16px; vertical-align: middle; margin-right: 6px; color: var(--gold);"></i>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- Summary Cards --}}
<div class="staff-summary">
    <div class="ss-card">
        <div class="ss-icon-box" style="background: rgba(107, 58, 31, 0.05); color: var(--coffee);">
            <i data-lucide="users" style="width: 24px;"></i>
        </div>
        <div>
            <div class="ss-val">{{ $summaryStats['total_staff'] }}</div>
            <div class="ss-lbl">Total Karyawan</div>
        </div>
    </div>
    <div class="ss-card">
        <div class="ss-icon-box" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
            <i data-lucide="user-check" style="width: 24px;"></i>
        </div>
        <div>
            <div class="ss-val" style="color: #2ecc71;">{{ $summaryStats['hadir'] }}</div>
            <div class="ss-lbl">Hadir Tepat Waktu</div>
        </div>
    </div>
    <div class="ss-card">
        <div class="ss-icon-box" style="background: rgba(241, 196, 15, 0.1); color: #f1c40f;">
            <i data-lucide="clock-alert" style="width: 24px;"></i>
        </div>
        <div>
            <div class="ss-val" style="color: #f39c12;">{{ $summaryStats['terlambat'] }}</div>
            <div class="ss-lbl">Terlambat</div>
        </div>
    </div>
    <div class="ss-card">
        <div class="ss-icon-box" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">
            <i data-lucide="user-x" style="width: 24px;"></i>
        </div>
        <div>
            <div class="ss-val" style="color: #e74c3c;">{{ $summaryStats['tidak_hadir'] }}</div>
            <div class="ss-lbl">Tidak Hadir</div>
        </div>
    </div>
</div>

{{-- Staff Table --}}
<div class="staff-table-card">
    <div class="table-header">
        <div>
            <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="clipboard-list" style="width: 20px; color: var(--gold);"></i>
                Daftar Karyawan & Absensi
            </h3>
            <p style="font-size: 0.75rem; color: #8c7365; margin-top: 0.25rem;">Menampilkan status kehadiran hari ini dan riwayat 7 hari terakhir.</p>
        </div>
    </div>
    <div class="table-wrapper" style="box-shadow: none; border-radius: 0;">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th style="padding: 1.25rem 2rem; width: 60px;">#</th>
                    <th style="padding: 1.25rem 2rem;">KARYAWAN</th>
                    <th style="padding: 1.25rem 2rem;">ROLE</th>
                    <th style="padding: 1.25rem 2rem; text-align: center;">JAM MASUK</th>
                    <th style="padding: 1.25rem 2rem; text-align: center;">JAM PULANG</th>
                    <th style="padding: 1.25rem 2rem;">STATUS HARI INI</th>
                    <th style="padding: 1.25rem 2rem;">RIWAYAT 7 HARI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $i => $member)
                @php
                    $todayAtt = $todayAttendances->get($member->id);
                    $memberHistory = $history->get($member->id, collect());
                @endphp
                <tr>
                    <td style="padding: 1.25rem 2rem; color: #8c7365; font-size: 0.8rem; font-weight: 600;">{{ $i + 1 }}</td>
                    <td style="padding: 1.25rem 2rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #1a0a00, #3d200b); color: var(--gold); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                {{ substr($member->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 700; color: var(--coffee); font-size: 0.95rem;">{{ $member->name }}</div>
                                <div style="font-size: 0.75rem; color: #8c7365;">{{ $member->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 1.25rem 2rem;">
                        <span class="badge" style="background: #f5f0eb; color: var(--coffee); border-radius: 6px; font-weight: 700; font-size: 0.7rem; text-transform: uppercase;">
                            {{ $member->role }}
                        </span>
                    </td>
                    <td style="padding: 1.25rem 2rem; text-align: center; font-weight: 700; color: var(--coffee);">
                        @if($todayAtt)
                            <div style="display: inline-flex; align-items: center; gap: 0.4rem;">
                                <i data-lucide="log-in" style="width: 14px; color: #2ecc71;"></i>
                                {{ $todayAtt->clock_in }}
                            </div>
                        @else
                            <span style="color: #f0ebe5;">—</span>
                        @endif
                    </td>
                    <td style="padding: 1.25rem 2rem; text-align: center; font-weight: 700; color: var(--coffee);">
                        @if($todayAtt && $todayAtt->clock_out)
                            <div style="display: inline-flex; align-items: center; gap: 0.4rem;">
                                <i data-lucide="log-out" style="width: 14px; color: #e74c3c;"></i>
                                {{ $todayAtt->clock_out }}
                            </div>
                        @else
                            <span style="color: #f0ebe5;">—</span>
                        @endif
                    </td>
                    <td style="padding: 1.25rem 2rem;">
                        @if(!$todayAtt)
                            <span class="badge-presence badge-notset"><i data-lucide="help-circle" style="width: 14px;"></i> Belum Absen</span>
                        @elseif($todayAtt->status === 'present')
                            <span class="badge-presence badge-present"><i data-lucide="check-circle-2" style="width: 14px;"></i> Hadir</span>
                        @elseif($todayAtt->status === 'late')
                            <span class="badge-presence badge-late"><i data-lucide="clock-4" style="width: 14px;"></i> Terlambat</span>
                        @else
                            <span class="badge-presence badge-absent"><i data-lucide="x-circle" style="width: 14px;"></i> Tidak Hadir</span>
                        @endif
                    </td>
                    <td style="padding: 1.25rem 2rem;">
                        <div class="history-dots">
                            @foreach(collect(range(6,0))->map(fn($d) => today()->subDays($d)) as $day)
                                @php $dayAtt = $memberHistory->firstWhere('date', $day->toDateString()); @endphp
                                <div class="dot {{ $dayAtt ? ($dayAtt->status === 'present' ? 'dot-present' : ($dayAtt->status === 'late' ? 'dot-late' : 'dot-absent')) : 'dot-none' }}"
                                     title="{{ $day->translatedFormat('d M') }}: {{ $dayAtt ? ucfirst($dayAtt->status) : 'Tidak ada data' }}">
                                </div>
                            @endforeach
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 4rem; color: #8c7365; opacity: 0.5;">
                        <i data-lucide="users-2" style="width: 48px; height: 48px; margin-bottom: 1rem;"></i>
                        <p>Belum ada data karyawan yang terdaftar.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Legend Card --}}
<div style="margin-top: 1.5rem; background: #fff; padding: 1rem 2rem; border-radius: 16px; border: 1px solid #f0ebe5; display: flex; gap: 2rem; align-items: center; justify-content: center; flex-wrap: wrap;">
    <div style="font-size: 0.75rem; font-weight: 700; color: #8c7365; text-transform: uppercase; margin-right: 1rem;">Keterangan:</div>
    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 600; color: var(--coffee);">
        <div class="dot dot-present"></div> Hadir
    </div>
    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 600; color: var(--coffee);">
        <div class="dot dot-late"></div> Terlambat
    </div>
    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 600; color: var(--coffee);">
        <div class="dot dot-absent"></div> Tidak Hadir
    </div>
    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 600; color: var(--coffee);">
        <div class="dot dot-none"></div> Belum Ada Data
    </div>
</div>

@endsection
