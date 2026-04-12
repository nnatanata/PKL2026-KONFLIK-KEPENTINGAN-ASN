@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')

<style>
    .dashboard-wrap {
        background-color: #f4f6f8;
        min-height: calc(100vh - 80px);
        padding: 32px 0 48px 0;
    }

    /* Card stat berwarna */
    .card-box-diproses {
        background: linear-gradient(135deg, #fff8e1, #fff3cd);
        border-left: 4px solid #ffc107;
        border-radius: 10px;
        padding: 24px 20px;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: transform 0.2s ease;
    }

    .card-box-disetujui {
        background: linear-gradient(135deg, #e8f5e9, #d4edda);
        border-left: 4px solid #28a745;
        border-radius: 10px;
        padding: 24px 20px;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: transform 0.2s ease;
    }

    .card-box-ditolak {
        background: linear-gradient(135deg, #fdecea, #f8d7da);
        border-left: 4px solid #dc3545;
        border-radius: 10px;
        padding: 24px 20px;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: transform 0.2s ease;
    }

    .card-box-diproses:hover,
    .card-box-disetujui:hover,
    .card-box-ditolak:hover {
        transform: translateY(-4px);
    }

    /* Section card wrapper */
    .section-card {
        background-color: #ffffff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-bottom: 24px;
    }
</style>

<div class="dashboard-wrap">
    <div class="container">

        <h5 class="fw-bold mb-3">Total Pelaporan</h5>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card-box-diproses">
                    <div class="stat-number stat-diproses">{{ $diproses }}</div>
                    Diproses
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box-disetujui">
                    <div class="stat-number stat-diterima">{{ $diterima }}</div>
                    Disetujui
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box-ditolak">
                    <div class="stat-number stat-ditolak">{{ $ditolak }}</div>
                    Ditolak
                </div>
            </div>
        </div>

        {{-- Status Terbaru --}}
        <div class="section-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Status Terbaru</h5>
                <a href="{{ route('laporan.index') }}" class="lihat-semua">Lihat Semua ›</a>
            </div>

            <div class="row g-3">
            @forelse ($statusTerbaru as $laporan)
                <div class="col-md-4">
                    <a href="{{ route('laporan.show', [$laporan->tipe, $laporan->id]) }}"
                       class="text-decoration-none text-dark">
                        <div class="status-card h-100">
                            <h6>{{ $laporan->judul }}</h6>
                            @if ($laporan->status === 'Diproses')
                                <span class="badge bg-warning text-dark">Diproses</span>
                            @elseif ($laporan->status === 'Disetujui Inspektorat')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif ($laporan->status === 'Ditolak Inspektorat')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Belum ada laporan yang dikirim.</p>
                </div>
            @endforelse
            </div>
        </div>

        {{-- Berita Terbaru --}}
        <div class="section-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Berita Terbaru</h5>
                <a href="#" class="lihat-semua">Lihat Semua ›</a>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="news-card">
                        <img src="{{ asset('images/dummyberita1.png') }}"
                             alt="Sosialisasi SIMAKK ASN"
                             style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                        <h6>Sosialisasi Sistem SIMAKK ASN Tahun 2026</h6>
                        <div class="tanggal"><i class="bi bi-calendar-event"></i> 08 April 2026</div>
                        <small>Pelaksanaan sosialisasi dan pelatihan penggunaan
                            Sistem Manajemen Konflik Kepentingan ASN kepada seluruh
                            aparatur sipil negara di lingkungan BRIN.</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="news-card">
                        <img src="{{ asset('images/dummyberita2.png') }}"
                             alt="Panduan Pelaporan Konflik Kepentingan"
                             style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                        <h6>Peraturan dan Panduan Pelaporan Konflik Kepentingan</h6>
                        <div class="tanggal"><i class="bi bi-calendar-event"></i> 02 April 2026</div>
                        <small>Update terbaru mengenai peraturan dan panduan lengkap untuk
                            pelaporan konflik kepentingan bagi semua pegawai di lingkungan BRIN.</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="news-card">
                        <img src="{{ asset('images/dummyberita3.png') }}"
                             alt="Integritas dan Transparansi ASN"
                             style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                        <h6>Pentingnya Integritas dan Transparansi ASN</h6>
                        <div class="tanggal"><i class="bi bi-calendar-event"></i> 25 Maret 2026</div>
                        <small>Edukasi mengenai pentingnya menjaga integritas, transparansi,
                            dan akuntabilitas dalam menjalankan tugas sebagai Aparatur Sipil Negara.</small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection