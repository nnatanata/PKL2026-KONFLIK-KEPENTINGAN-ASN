<div id="verifikasi-tab" class="tab-pane">
    <div class="detail-card">

        <style>
            .verifikator-info-card {
                background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
                border: 1.5px solid #bae6fd;
                border-radius: 14px;
                padding: 20px 24px;
                margin-bottom: 24px;
            }
            .verifikator-info-header { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
            .verifikator-info-icon {
                width: 38px; height: 38px; border-radius: 10px;
                background: #0284c7; color: #fff;
                display: flex; align-items: center; justify-content: center;
                font-size: 1rem; flex-shrink: 0;
            }
            .verifikator-info-title   { font-size: 0.9rem;  font-weight: 700; color: #0c4a6e; }
            .verifikator-info-subtitle{ font-size: 0.75rem; color: #0284c7; }
            .verifikator-status-row   { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
            .verifikator-status-badge {
                display: inline-flex; align-items: center; gap: 6px;
                padding: 5px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 700;
            }
            .verifikator-status-badge.approved   { background: #dcfce7; color: #15803d; }
            .verifikator-status-badge.rejected   { background: #fee2e2; color: #b91c1c; }
            .verifikator-status-badge.processing { background: #fef3c7; color: #92400e; }
            .verifikator-komentar-label {
                font-size: 0.72rem; font-weight: 700; color: #0284c7;
                text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;
            }
            .verifikator-komentar-box {
                background: rgba(255,255,255,0.7); border-radius: 10px;
                padding: 14px 16px; font-size: 0.82rem; color: #0c4a6e;
                line-height: 1.6; border-left: 3px solid #0284c7; margin-top: 8px;
            }
            .inspektorat-decision-section { margin-bottom: 24px; }
            .section-divider { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
            .section-divider-line  { flex: 1; height: 1px; background: #e2e8f0; }
            .section-divider-label {
                font-size: 0.75rem; font-weight: 700; color: #94a3b8;
                text-transform: uppercase; letter-spacing: 0.8px; white-space: nowrap;
            }
            .current-decision {
                display: flex; align-items: center; gap: 10px;
                padding: 12px 16px; border-radius: 10px; font-size: 0.82rem; font-weight: 600;
            }
            .current-decision.approved { background: #dcfce7; color: #15803d; border-left: 4px solid #22c55e; }
            .current-decision.rejected { background: #fee2e2; color: #b91c1c; border-left: 4px solid #ef4444; }
            .form-section-card {
                background: #f8fafc; border: 1.5px solid #e2e8f0;
                border-radius: 14px; padding: 20px 24px; margin-bottom: 16px;
            }
            .form-section-card-header { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
            .form-section-card-icon {
                width: 34px; height: 34px; border-radius: 9px;
                display: flex; align-items: center; justify-content: center;
                font-size: 0.9rem; flex-shrink: 0;
            }
            .form-section-card-icon.blue  { background: #dbeafe; color: #1d4ed8; }
            .form-section-card-icon.green { background: #dcfce7; color: #15803d; }
            .form-section-card-title    { font-size: 0.88rem; font-weight: 700; color: #1e293b; }
            .form-section-card-subtitle { font-size: 0.72rem; color: #94a3b8; }
        </style>

        @php
            $verStatus = $laporan->status_verifikasi ?? null;
            $isLockedByInspektorat = in_array($laporan->status_potensial,
                ['Disetujui Inspektorat', 'Ditolak Inspektorat']);

            if (!$verStatus || $verStatus === 'Diproses') {
                $verBadgeClass = 'processing';
                $verBadgeIcon  = 'bi-hourglass-split';
            } elseif (str_contains(strtolower($verStatus), 'tolak')) {
                $verBadgeClass = 'rejected';
                $verBadgeIcon  = 'bi-x-circle-fill';
            } else {
                $verBadgeClass = 'approved';
                $verBadgeIcon  = 'bi-check-circle-fill';
            }
        @endphp

        {{-- BAGIAN 1: INFO DARI VERIFIKATOR --}}
        <div class="verifikator-info-card">
            <div class="verifikator-info-header">
                <div class="verifikator-info-icon">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <div class="verifikator-info-title">Hasil Verifikasi Verifikator</div>
                    <div class="verifikator-info-subtitle">Review awal sebelum keputusan inspektorat</div>
                </div>
            </div>

            <div class="verifikator-status-row">
                <span class="verifikator-status-badge {{ $verBadgeClass }}">
                    <i class="bi {{ $verBadgeIcon }}"></i>
                    {{ $verStatus ?? 'Belum diproses' }}
                </span>
                @if($laporan->tanggal_verifikasi)
                <small style="color:#64748b; font-size:0.75rem;">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d M Y, H:i') }}
                </small>
                @endif
            </div>

            @if($laporan->komentar_verifikasi)
                <div class="verifikator-komentar-label">
                    <i class="bi bi-chat-left-quote me-1"></i>Komentar Verifikator
                </div>
                <div class="verifikator-komentar-box">{{ $laporan->komentar_verifikasi }}</div>
            @else
                <div style="font-size:0.78rem; color:#94a3b8; font-style:italic;">
                    Belum ada komentar dari verifikator.
                </div>
            @endif
        </div>

        {{-- BAGIAN 2: KEPUTUSAN INSPEKTORAT — pakai btn-verify sama seperti verifikator --}}
        <div class="inspektorat-decision-section">
            <div class="section-divider">
                <div class="section-divider-line"></div>
                <span class="section-divider-label">Keputusan Inspektorat</span>
                <div class="section-divider-line"></div>
            </div>

            <div class="verification-buttons">
                <button type="button"
                        class="btn-verify btn-approve"
                        onclick="handleVerification('Disetujui')"
                        {{ $laporan->status_potensial == 'Disetujui Inspektorat' ? 'disabled' : '' }}>
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Setujui Laporan</span>
                </button>
                <button type="button"
                        class="btn-verify btn-reject"
                        onclick="handleVerification('Ditolak')"
                        {{ $laporan->status_potensial == 'Ditolak Inspektorat' ? 'disabled' : '' }}>
                    <i class="bi bi-x-circle-fill"></i>
                    <span>Tolak Laporan</span>
                </button>
            </div>

            @if($isLockedByInspektorat)
            <div class="current-decision {{ $laporan->status_potensial == 'Ditolak Inspektorat' ? 'rejected' : 'approved' }}" style="margin-top:12px;">
                <i class="bi {{ $laporan->status_potensial == 'Ditolak Inspektorat' ? 'bi-x-circle-fill' : 'bi-check-circle-fill' }}"></i>
                Laporan telah diputuskan: <strong>{{ $laporan->status_potensial }}</strong>
            </div>
            @endif
        </div>

        {{-- BAGIAN 3: FORM KOMENTAR --}}
        <form id="komentarForm"
              action="{{ route('inspektorat.konflik-potensial.komentar.update', $laporan->id) }}"
              method="POST">
            @csrf
            @method('PUT')
            <div class="form-section-card">
                <div class="form-section-card-header">
                    <div class="form-section-card-icon blue"><i class="bi bi-chat-left-text"></i></div>
                    <div>
                        <div class="form-section-card-title">Komentar Inspektorat</div>
                        <div class="form-section-card-subtitle">Dapat diedit dan dikirim ulang kapanpun</div>
                    </div>
                </div>
                <textarea class="form-textarea-modern" name="komentar" id="komentarText"
                          rows="5" placeholder="Tulis komentar Anda...">{{ $laporan->komentar_inspektorat ?? '' }}</textarea>
                <div class="text-end mt-3">
                    <button type="button" class="btn-save-modern" onclick="handleKomentarSubmit()">
                        <i class="bi bi-send"></i> Kirim Komentar
                    </button>
                </div>
            </div>
        </form>

        {{-- BAGIAN 4: FORM REKOMENDASI --}}
        <form id="rekomendasiForm"
              action="{{ route('inspektorat.konflik-potensial.rekomendasi.update', $laporan->id) }}"
              method="POST">
            @csrf
            @method('PUT')
            <div class="form-section-card">
                <div class="form-section-card-header">
                    <div class="form-section-card-icon green"><i class="bi bi-lightbulb"></i></div>
                    <div>
                        <div class="form-section-card-title">Rekomendasi Tindak Lanjut</div>
                        <div class="form-section-card-subtitle">Dapat diedit dan dikirim ulang kapanpun</div>
                    </div>
                </div>
                <textarea class="form-textarea-modern" name="rekomendasi" id="rekomendasiText"
                          rows="5" placeholder="Tulis rekomendasi tindak lanjut...">{{ $laporan->rekomendasi_inspektorat ?? '' }}</textarea>
                <div class="text-end mt-3">
                    <button type="button" class="btn-save-modern" onclick="handleRekomendasiSubmit()">
                        <i class="bi bi-send"></i> Kirim Rekomendasi
                    </button>
                </div>
            </div>
        </form>

        <form id="statusForm"
              action="{{ route('inspektorat.konflik-potensial.verifikasi.update', $laporan->id) }}"
              method="POST" style="display: none;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" id="statusInput">
        </form>

    </div>
</div>