<style>
    .timeline-wrapper { padding: 8px 0 24px 0; }
    .timeline-heading {
        font-size: 1rem; font-weight: 700; color: #1e293b;
        margin-bottom: 32px; display: flex; align-items: center; gap: 8px;
    }
    .timeline-heading i { color: #b11217; font-size: 1.1rem; }

    .tl-steps {
        display: flex; align-items: flex-start;
        justify-content: space-between;
        position: relative; margin-bottom: 36px;
    }
    .tl-steps::before {
        content: ''; position: absolute;
        top: 21px; left: 8%; right: 8%;
        height: 3px; background: #e2e8f0; z-index: 0;
    }
    .tl-step { flex: 1; display: flex; flex-direction: column; align-items: center; position: relative; z-index: 1; }
    .tl-step-icon {
        width: 44px; height: 44px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.05rem; border: 3px solid #e2e8f0;
        background: #f8fafc; color: #94a3b8;
        transition: all 0.3s ease; position: relative; z-index: 2;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }
    .tl-step-icon.state-done       { border-color:#22c55e; background:linear-gradient(135deg,#22c55e,#16a34a); color:#fff; box-shadow:0 4px 14px rgba(34,197,94,0.3); }
    .tl-step-icon.state-processing { border-color:#f59e0b; background:linear-gradient(135deg,#fbbf24,#f59e0b); color:#fff; box-shadow:0 4px 14px rgba(245,158,11,0.3); }
    .tl-step-icon.state-rejected   { border-color:#ef4444; background:linear-gradient(135deg,#f87171,#dc2626); color:#fff; box-shadow:0 4px 14px rgba(239,68,68,0.3); }
    .tl-step-icon.state-pending    { border-color:#e2e8f0; background:#f1f5f9; color:#94a3b8; }

    .tl-step-body { margin-top: 10px; text-align: center; max-width: 120px; }
    .tl-step-label { font-size: 0.78rem; font-weight: 700; color: #374151; margin-bottom: 4px; line-height: 1.3; }
    .tl-step-badge { font-size: 0.68rem; font-weight: 600; padding: 2px 8px; border-radius: 20px; display: inline-block; margin-bottom: 3px; }
    .tl-step-badge.badge-done       { background: #dcfce7; color: #15803d; }
    .tl-step-badge.badge-processing { background: #fef3c7; color: #92400e; }
    .tl-step-badge.badge-rejected   { background: #fee2e2; color: #b91c1c; }
    .tl-step-badge.badge-pending    { background: #f1f5f9; color: #64748b; }
    .tl-step-date { font-size: 0.68rem; color: #94a3b8; line-height: 1.5; }

    .tl-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; }
    .tl-card { border-radius: 14px; padding: 18px; border: 1.5px solid #e2e8f0; background: #fff; transition: box-shadow 0.2s; }
    .tl-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
    .tl-card.card-done       { border-color: #bbf7d0; background: linear-gradient(135deg,#f0fdf4,#fff); }
    .tl-card.card-processing { border-color: #fde68a; background: linear-gradient(135deg,#fffbeb,#fff); }
    .tl-card.card-rejected   { border-color: #fecaca; background: linear-gradient(135deg,#fff5f5,#fff); }
    .tl-card.card-pending    { border-color: #e2e8f0; background: #f8fafc; }

    .tl-card-header { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
    .tl-card-ico { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; flex-shrink: 0; }
    .tl-card-ico.ico-done       { background: #dcfce7; color: #16a34a; }
    .tl-card-ico.ico-processing { background: #fef3c7; color: #d97706; }
    .tl-card-ico.ico-rejected   { background: #fee2e2; color: #dc2626; }
    .tl-card-ico.ico-pending    { background: #f1f5f9; color: #94a3b8; }
    .tl-card-title    { font-size: 0.82rem; font-weight: 700; color: #1e293b; }
    .tl-card-subtitle { font-size: 0.7rem; color: #94a3b8; }

    .tl-card-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 5px 0; border-bottom: 1px solid rgba(0,0,0,0.04); gap: 8px; }
    .tl-card-row:last-child { border-bottom: none; }
    .tl-card-key { font-size: 0.73rem; color: #64748b; font-weight: 500; flex-shrink: 0; }
    .tl-card-val { font-size: 0.73rem; color: #1e293b; font-weight: 600; text-align: right; }

    .tl-card-note {
        margin-top: 8px; padding: 9px 11px;
        border-radius: 8px; font-size: 0.75rem;
        line-height: 1.5; font-style: normal;
        border-left: 3px solid;
    }
    .tl-card-note.note-blue  { background: #eff6ff; color: #1e3a5f; border-left-color: #3b82f6; }
    .tl-card-note.note-green { background: #dcfce7; color: #14532d; border-left-color: #16a34a; }

    .tl-history { margin-top: 28px; }
    .tl-history-title { font-size: 0.85rem; font-weight: 700; color: #374151; margin-bottom: 14px; display: flex; align-items: center; gap: 6px; }
    .tl-history-list { position: relative; padding-left: 28px; }
    .tl-history-list::before { content: ''; position: absolute; left: 10px; top: 0; bottom: 0; width: 2px; background: #e2e8f0; }
    .tl-history-item { position: relative; margin-bottom: 14px; }
    .tl-history-item::before { content: ''; position: absolute; left: -22px; top: 6px; width: 10px; height: 10px; border-radius: 50%; background: #b11217; border: 2px solid #fff; box-shadow: 0 0 0 2px #fecaca; }
    .tl-history-event { font-size: 0.78rem; font-weight: 700; color: #1e293b; }
    .tl-history-time  { font-size: 0.7rem; color: #94a3b8; margin-top: 1px; }
</style>

@php
    $verStatus    = $laporan->status_verifikasi  ?? null;
    $inspStatus   = $laporan->status_inspektorat ?? null;
    $showKomentar = $showKomentar ?? true;  // false = sembunyikan komentar (untuk user)
    $showHistory  = $showHistory  ?? true;  // false = sembunyikan riwayat aktivitas (untuk user)

    $stateFor = function($status) {
        if (!$status || $status === 'Diproses') return 'processing';
        if (str_contains(strtolower($status), 'tolak')) return 'rejected';
        return 'done';
    };

    $step1State = 'done';
    $step2State = $stateFor($verStatus);
    $step3State = $inspStatus ? $stateFor($inspStatus) : 'pending';

    $badgeMap = [
        'done'       => 'badge-done',
        'processing' => 'badge-processing',
        'rejected'   => 'badge-rejected',
        'pending'    => 'badge-pending',
    ];
    $iconMap = [
        'done'       => 'bi-check-lg',
        'processing' => 'bi-hourglass-split',
        'rejected'   => 'bi-x-lg',
        'pending'    => 'bi-clock',
    ];

    $fmt = 'd M Y, H:i';
@endphp

<div class="timeline-wrapper">
    <div class="timeline-heading">
        <i class="bi bi-activity"></i>
        Timeline Status Laporan
    </div>

    {{-- STEP INDICATORS --}}
    <div class="tl-steps">

        <div class="tl-step">
            <div class="tl-step-icon state-done">
                <i class="bi bi-file-earmark-check"></i>
            </div>
            <div class="tl-step-body">
                <div class="tl-step-label">Laporan Masuk</div>
                <span class="tl-step-badge badge-done">Diterima</span>
                <div class="tl-step-date">
                    {{ \Carbon\Carbon::parse($laporan->created_at)->format('d M Y') }}<br>
                    <span style="color:#b0bec5;font-size:0.65rem;">
                        {{ \Carbon\Carbon::parse($laporan->created_at)->format('H:i') }} WIB
                    </span>
                </div>
            </div>
        </div>

        <div class="tl-step">
            <div class="tl-step-icon state-{{ $step2State }}">
                <i class="bi {{ $iconMap[$step2State] }}"></i>
            </div>
            <div class="tl-step-body">
                <div class="tl-step-label">Verifikasi Verifikator</div>
                <span class="tl-step-badge {{ $badgeMap[$step2State] }}">{{ $verStatus ?? 'Diproses' }}</span>
                <div class="tl-step-date">
                    @if($laporan->tanggal_verifikasi)
                        {{ \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d M Y') }}<br>
                        <span style="color:#b0bec5;font-size:0.65rem;">
                            {{ \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('H:i') }} WIB
                        </span>
                    @else
                        -
                    @endif
                </div>
            </div>
        </div>

        <div class="tl-step">
            <div class="tl-step-icon state-{{ $step3State }}">
                <i class="bi {{ $iconMap[$step3State] }}"></i>
            </div>
            <div class="tl-step-body">
                <div class="tl-step-label">Verifikasi Inspektorat</div>
                <span class="tl-step-badge {{ $badgeMap[$step3State] }}">{{ $inspStatus ?? 'Menunggu' }}</span>
                <div class="tl-step-date">
                    @if(!empty($laporan->tanggal_inspektorat))
                        {{ \Carbon\Carbon::parse($laporan->tanggal_inspektorat)->format('d M Y') }}<br>
                        <span style="color:#b0bec5;font-size:0.65rem;">
                            {{ \Carbon\Carbon::parse($laporan->tanggal_inspektorat)->format('H:i') }} WIB
                        </span>
                    @else
                        -
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- DETAIL CARDS --}}
    <div class="tl-cards">

        {{-- Card 1: Laporan Masuk --}}
        <div class="tl-card card-done">
            <div class="tl-card-header">
                <div class="tl-card-ico ico-done"><i class="bi bi-file-earmark-text"></i></div>
                <div>
                    <div class="tl-card-title">Laporan Masuk</div>
                    <div class="tl-card-subtitle">Pelaporan diterima sistem</div>
                </div>
            </div>
            <div class="tl-card-row">
                <span class="tl-card-key">Pelapor</span>
                <span class="tl-card-val">{{ $laporan->nama_pelapor ?? '-' }}</span>
            </div>
            <div class="tl-card-row">
                <span class="tl-card-key">Tanggal</span>
                <span class="tl-card-val">{{ \Carbon\Carbon::parse($laporan->created_at)->format($fmt) }} WIB</span>
            </div>
            <div class="tl-card-row">
                <span class="tl-card-key">Status</span>
                <span class="tl-card-val" style="color:#16a34a;">Diterima</span>
            </div>
        </div>

        {{-- Card 2: Verifikator --}}
        @php
            $c2 = $step2State;
            $icoVerSymbol = $c2 === 'done' ? 'bi-patch-check' : ($c2 === 'rejected' ? 'bi-patch-exclamation' : 'bi-hourglass-split');
        @endphp
        <div class="tl-card card-{{ $c2 }}">
            <div class="tl-card-header">
                <div class="tl-card-ico ico-{{ $c2 }}"><i class="bi {{ $icoVerSymbol }}"></i></div>
                <div>
                    <div class="tl-card-title">Verifikasi Verifikator</div>
                    <div class="tl-card-subtitle">Pemeriksaan laporan</div>
                </div>
            </div>
            <div class="tl-card-row">
                <span class="tl-card-key">Status</span>
                <span class="tl-card-val">{{ $verStatus ?? 'Belum diproses' }}</span>
            </div>
            <div class="tl-card-row">
                <span class="tl-card-key">Tanggal</span>
                <span class="tl-card-val">
                    {{ $laporan->tanggal_verifikasi ? \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format($fmt).' WIB' : '-' }}
                </span>
            </div>
            @if($showKomentar && !empty($laporan->komentar_verifikasi))
            <div class="tl-card-note note-blue">
                <i class="bi bi-chat-left-quote me-1"></i>
                <strong>Komentar:</strong> {{ $laporan->komentar_verifikasi }}
            </div>
            @endif
        </div>

        {{-- Card 3: Inspektorat --}}
        @php
            $c3 = $step3State;
            $icoInspSymbol = $c3 === 'done' ? 'bi-shield-check' : ($c3 === 'rejected' ? 'bi-shield-x' : 'bi-shield');
        @endphp
        <div class="tl-card card-{{ $c3 }}">
            <div class="tl-card-header">
                <div class="tl-card-ico ico-{{ $c3 }}"><i class="bi {{ $icoInspSymbol }}"></i></div>
                <div>
                    <div class="tl-card-title">Verifikasi Inspektorat</div>
                    <div class="tl-card-subtitle">Keputusan akhir</div>
                </div>
            </div>
            <div class="tl-card-row">
                <span class="tl-card-key">Status</span>
                <span class="tl-card-val">{{ $inspStatus ?? 'Menunggu' }}</span>
            </div>
            <div class="tl-card-row">
                <span class="tl-card-key">Tanggal</span>
                <span class="tl-card-val">
                    {{ !empty($laporan->tanggal_inspektorat) ? \Carbon\Carbon::parse($laporan->tanggal_inspektorat)->format($fmt).' WIB' : '-' }}
                </span>
            </div>
            @if($showKomentar && !empty($laporan->komentar_inspektorat))
            <div class="tl-card-note note-blue">
                <i class="bi bi-chat-left-quote me-1"></i>
                <strong>Komentar:</strong> {{ $laporan->komentar_inspektorat }}
            </div>
            @endif
            @if(!empty($laporan->rekomendasi_inspektorat))
            <div class="tl-card-note note-green">
                <i class="bi bi-lightbulb me-1"></i>
                <strong>Rekomendasi:</strong> {{ $laporan->rekomendasi_inspektorat }}
            </div>
            @endif
        </div>

    </div>

    {{-- RIWAYAT AKTIVITAS — hanya tampil jika $showHistory true (verifikator & inspektorat) --}}
    @if($showHistory && !empty($timeline) && count($timeline) > 0)
    <div class="tl-history">
        <div class="tl-history-title">
            <i class="bi bi-clock-history text-danger"></i>
            Riwayat Aktivitas
        </div>
        <div class="tl-history-list">
            @foreach($timeline as $h)
            <div class="tl-history-item">
                <div class="tl-history-event">{{ $h->event }}</div>
                <div class="tl-history-time">{{ \Carbon\Carbon::parse($h->created_at)->format('d M Y, H:i') }} WIB</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>