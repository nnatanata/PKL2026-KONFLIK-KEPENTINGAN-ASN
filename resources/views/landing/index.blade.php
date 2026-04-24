@extends('layouts.user')

@section('title', 'SIMAKK ASN - Sistem Manajemen Konflik Kepentingan ASN')

@section('content')

<style>
    /* ===== GLOBAL ===== */
    .landing-wrap {
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* ===== JUMBOTRON ===== */
    .jumbotron-section {
        color: white;
        padding: 120px 0 80px 0;
        margin: -100px 0 60px 0;
        position: relative;
        overflow: hidden;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .jumbotron-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }

    .jumbotron-section::after {
        content: '';
        position: absolute;
        bottom: -50px;
        left: 10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }

    .jumbotron-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .jumbotron-content h1 {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .jumbotron-content p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        line-height: 1.6;
        opacity: 0.95;
    }

    .jumbotron-content a {
        margin-top: 15px;
    }

    .btn-login {
        background-color: #ffffff;
        color: var(--brin-maroon);
        padding: 12px 30px;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
    }

    .btn-login:hover {
        background-color: #f8f9fa;
        color: var(--brin-red);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* ===== SECTION TITLE (di luar card) ===== */
    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--brin-maroon);
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
        display: inline-block;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--brin-red);
        border-radius: 2px;
    }

    /* ===== SECTION WRAPPERS ===== */
    .landing-section {
        margin-top: 80px;
        margin-bottom: 80px;
    }

    /* ===== BERITA CARD ===== */
    .berita-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        border-left: 5px solid var(--brin-red);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .berita-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .berita-thumb {
        background-color: #f1f1f1;
        height: 180px;
        width: 100%;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 12px;
        flex-shrink: 0;
    }

    .berita-card h6 {
        color: var(--brin-maroon);
        font-weight: 600;
        margin-bottom: 8px;
        line-height: 1.5;
        flex-shrink: 0;
    }

    .berita-card .tanggal {
        color: #999;
        font-size: 0.85rem;
        margin-bottom: 8px;
        flex-shrink: 0;
    }

    .berita-card small {
        color: #666;
        font-size: 0.85rem;
        margin-bottom: 12px;
        line-height: 1.5;
        flex-grow: 1;
        display: block;
    }

    .berita-card a.read-more {
        color: var(--brin-red);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .berita-card a.read-more:hover {
        color: var(--brin-maroon);
        text-decoration: underline;
    }

    .lihat-semua {
        color: var(--brin-red);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .lihat-semua:hover {
        color: var(--brin-maroon);
        text-decoration: underline;
    }

    /* ===== DASAR HUKUM CARD ===== */
    .dasar-hukum-card {
        background: linear-gradient(135deg, #fafafa 0%, #fff5f5 100%);
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.07);
        border: 1px solid rgba(180,30,30,0.08);
        position: relative;
        overflow: hidden;
    }

    .dasar-hukum-card::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 220px;
        height: 220px;
        background: rgba(180,30,30,0.04);
        border-radius: 50%;
        pointer-events: none;
    }

    .dasar-hukum-card::after {
        content: '';
        position: absolute;
        bottom: -40px;
        left: -40px;
        width: 160px;
        height: 160px;
        background: rgba(90,0,0,0.03);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Peraturan header inside card */
    .peraturan-header {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 28px;
        position: relative;
        z-index: 1;
    }

    .peraturan-icon-wrap {
        flex-shrink: 0;
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, var(--brin-maroon, #5a0000), var(--brin-red, #b41e1e));
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(180,30,30,0.3);
    }

    .peraturan-icon-wrap i {
        font-size: 1.6rem;
        color: #fff;
    }

    .peraturan-header-text h4 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--brin-maroon, #5a0000);
        margin-bottom: 6px;
        line-height: 1.4;
    }

    .badge-peraturan {
        display: inline-block;
        background: var(--brin-red, #b41e1e);
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        letter-spacing: 0.4px;
    }

    .peraturan-divider {
        border: none;
        height: 1px;
        background: linear-gradient(to right, rgba(180,30,30,0.2), transparent);
        margin: 0 0 24px 0;
        position: relative;
        z-index: 1;
    }

    /* Tujuan list */
    .tujuan-heading {
        font-weight: 700;
        color: var(--brin-maroon);
        font-size: 0.95rem;
        margin-bottom: 16px;
        position: relative;
        z-index: 1;
    }

    .peraturan-tujuan-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 12px;
        position: relative;
        z-index: 1;
    }

    .peraturan-tujuan-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: white;
        border-radius: 10px;
        padding: 14px 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        font-size: 0.9rem;
        color: #444;
        line-height: 1.5;
    }

    .peraturan-tujuan-list li .tujuan-num {
        flex-shrink: 0;
        width: 26px;
        height: 26px;
        background: var(--brin-red, #b41e1e);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        margin-top: 1px;
    }

    /* ===== TENTANG CARD ===== */
    .tentang-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .tentang-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .tentang-card i {
        font-size: 2.5rem;
        color: var(--brin-red);
        margin-bottom: 15px;
    }

    .tentang-card h5 {
        color: var(--brin-maroon);
        font-weight: 600;
        margin-bottom: 12px;
    }

    .tentang-card p {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
    }

    /* ===== INFORMASI SISTEM CARD ===== */
    .info-section-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .info-stat {
        text-align: center;
        padding: 20px;
    }

    .info-stat-icon {
        font-size: 2.2rem;
        margin-bottom: 8px;
    }

    .info-stat-label {
        color: #444;
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .info-stat p {
        color: #999;
        font-size: 0.875rem;
        margin: 0;
        line-height: 1.5;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .jumbotron-content h1 {
            font-size: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .dasar-hukum-card {
            padding: 24px 20px;
        }

        .peraturan-header {
            flex-direction: column;
        }
    }
</style>

{{-- JUMBOTRON --}}
<div class="jumbotron-section"
     style="background: linear-gradient(135deg, rgba(90, 0, 0, 0.82) 0%, rgba(180, 30, 30, 0.75) 100%), url('{{ asset('images/brin-building.png') }}') center center / cover no-repeat;">
    <div class="container">
        <div class="jumbotron-content">
            <h1>SIMAKK ASN</h1>
            <p style="margin-bottom: 15px;">Sistem Manajemen Konflik Kepentingan Aparatur Sipil Negara</p>
            <p style="font-size: 1rem; opacity: 0.9; margin-bottom: 30px;">
                Platform resmi untuk pelaporan, pencatatan, dan pemantauan konflik kepentingan ASN BRIN guna mendukung tata kelola pemerintahan yang transparan dan berintegritas.
            </p>
            <a href="{{ route('login') }}" class="btn-login">
                Masuk ke Sistem
            </a>
        </div>
    </div>
</div>

<div class="landing-wrap">

    {{-- berita card --}}
    <section class="landing-section" id="berita">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h2 class="section-title">Berita Terbaru</h2>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="#" class="lihat-semua">Lihat Semua ›</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="berita-card">
                    <img src="{{ asset('images/dummyberita1.png') }}"
                         alt="Sosialisasi SIMAKK ASN"
                         class="berita-thumb">
                    <h6>Sosialisasi Sistem SIMAKK ASN Tahun 2026</h6>
                    <div class="tanggal"><i class="bi bi-calendar-event"></i> 08 April 2026</div>
                    <small>
                        Pelaksanaan sosialisasi dan pelatihan penggunaan Sistem Manajemen Konflik Kepentingan ASN kepada seluruh aparatur sipil negara di lingkungan BRIN.
                    </small>
                    <a href="#" class="read-more">Lihat Lebih Banyak</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="berita-card">
                    <img src="{{ asset('images/dummyberita2.png') }}"
                         alt="Panduan Pelaporan Konflik Kepentingan"
                         class="berita-thumb">
                    <h6>Peraturan dan Panduan Pelaporan Konflik Kepentingan</h6>
                    <div class="tanggal"><i class="bi bi-calendar-event"></i> 02 April 2026</div>
                    <small>
                        Update terbaru mengenai peraturan dan panduan lengkap untuk pelaporan konflik kepentingan bagi semua pegawai di lingkungan BRIN.
                    </small>
                    <a href="#" class="read-more">Lihat Lebih Banyak</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="berita-card">
                    <img src="{{ asset('images/dummyberita3.png') }}"
                         alt="Integritas dan Transparansi ASN"
                         class="berita-thumb">
                    <h6>Pentingnya Integritas dan Transparansi ASN</h6>
                    <div class="tanggal"><i class="bi bi-calendar-event"></i> 25 Maret 2026</div>
                    <small>
                        Edukasi dan awareness mengenai pentingnya menjaga integritas, transparansi, dan akuntabilitas dalam menjalankan tugas sebagai Aparatur Sipil Negara.
                    </small>
                    <a href="#" class="read-more">Lihat Lebih Banyak</a>
                </div>
            </div>
        </div>
    </section>

    <!-- dasar hukum card -->
    <section class="landing-section" id="peraturan">
        {{-- Judul di luar card --}}
        <div class="mb-4">
            <h2 class="section-title">Dasar Hukum</h2>
        </div>

        <div class="dasar-hukum-card">
            {{-- Header peraturan --}}
            <div class="peraturan-header">
                <div class="peraturan-icon-wrap">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="peraturan-header-text">
                    <h4>Peraturan Menteri PANRB Nomor 17 Tahun 2024<br>tentang Pengelolaan Konflik Kepentingan</h4>
                    {{-- <span class="badge-peraturan">Berlaku sejak 08 November 2024 &nbsp;·&nbsp; Berita Negara RI Tahun 2024 Nomor 815</span> --}}
                </div>
            </div>

            <hr class="peraturan-divider">

            {{-- Tujuan --}}
            <p class="tujuan-heading">Tujuan Pengelolaan Konflik Kepentingan (Pasal 2):</p>
            <ul class="peraturan-tujuan-list">
                <li>
                    <span class="tujuan-num">1</span>
                    Mewujudkan tata kelola pemerintahan yang bersih dan meningkatkan kualitas pelayanan publik
                </li>
                <li>
                    <span class="tujuan-num">2</span>
                    Mencegah penyalahgunaan wewenang dalam pengambilan keputusan dan tindakan administrasi
                </li>
                <li>
                    <span class="tujuan-num">3</span>
                    Memastikan dukungan kelembagaan di setiap Instansi Pemerintah dalam pengelolaan konflik
                </li>
                <li>
                    <span class="tujuan-num">4</span>
                    Meningkatkan pengetahuan dan kesadaran Pejabat Pemerintahan dalam mengelola konflik
                </li>
                <li>
                    <span class="tujuan-num">5</span>
                    Memperkuat sistem pengawasan internal untuk mendukung pemerintahan yang berintegritas
                </li>
                <li>
                    <span class="tujuan-num">6</span>
                    Mengakomodasi partisipasi masyarakat guna terwujudnya tata kelola pemerintahan yang baik
                </li>
            </ul>
        </div>
    </section>

    {{-- tentang simak card --}}
    <section class="landing-section" id="tentang">
        {{-- Judul di luar card --}}
        <div class="mb-4">
            <h2 class="section-title">Tentang SIMAKK ASN</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="tentang-card">
                    <i class="bi bi-gear"></i>
                    <h5>Tujuan Sistem</h5>
                    <p>
                        Mendukung pencegahan dan penanganan konflik kepentingan di lingkungan ASN melalui mekanisme pelaporan terstruktur dan terintegrasi.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="tentang-card">
                    <i class="bi bi-file-earmark"></i>
                    <h5>Jenis Pelaporan</h5>
                    <p>
                        Laporan Potensial untuk mencegah terjadinya konflik dan Laporan Aktual untuk menindak lanjuti konflik yang sudah terjadi.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="tentang-card">
                    <i class="bi bi-shield-check"></i>
                    <h5>Pengawasan Terintegrasi</h5>
                    <p>
                        Mendukung proses verifikasi oleh verifikator dan inspektorat secara terpadu untuk memastikan transparansi dan akuntabilitas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- informasi sistem card --}}
    <section class="landing-section" id="informasi">
        {{-- Judul di luar card --}}
        <div class="mb-4">
            <h2 class="section-title">Informasi Sistem</h2>
        </div>

        <div class="info-section-card">
            <div class="row text-center">
                <div class="col-md-3 col-sm-6">
                    <div class="info-stat">
                        <div class="info-stat-icon" style="color: #ffc107;">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <div class="info-stat-label">Laporan Aktual &amp; Potensial</div>
                        <p>Pelaporan terpadu untuk pencegahan dan penanganan</p>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-stat">
                        <div class="info-stat-icon" style="color: #198754;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="info-stat-label">Proses Verifikasi</div>
                        <p>Pemeriksaan dan validasi laporan secara sistematis</p>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-stat">
                        <div class="info-stat-icon" style="color: #0d6efd;">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div class="info-stat-label">Manajemen Dokumen</div>
                        <p>Pengelolaan dokumen pendukung laporan dengan aman</p>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-stat">
                        <div class="info-stat-icon" style="color: #dc3545;">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <div class="info-stat-label">Monitoring &amp; Laporan</div>
                        <p>Pantau status dan kelola laporan secara real-time</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection