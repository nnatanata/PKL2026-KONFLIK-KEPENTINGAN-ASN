@extends('layouts.user')

@section('title', 'SIMAKK ASN - Sistem Manajemen Konflik Kepentingan ASN')

@section('content')

<style>
    .jumbotron-section {
        background: linear-gradient(135deg, var(--brin-maroon) 0%, var(--brin-red) 100%);
        color: white;
        padding: 80px 0;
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

    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--brin-maroon);
        margin-bottom: 40px;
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

    .berita-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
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
        height: 120px;
        border-radius: 8px;
        margin-bottom: 10px;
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
    }

    .berita-card a {
        color: var(--brin-red);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .berita-card a:hover {
        color: var(--brin-maroon);
        text-decoration: underline;
    }

    .lihat-semua-wrapper {
        text-align: right;
        margin-top: 30px;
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
    }

    .info-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 40px;
        margin: 60px 0;
    }

    .info-stat {
        text-align: center;
        padding: 20px;
    }

    .info-stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--brin-red);
        margin-bottom: 8px;
    }

    .info-stat-label {
        color: #666;
        font-size: 0.95rem;
        font-weight: 500;
    }

    /* footer {
        background-color: var(--brin-maroon);
        color: white;
        padding: 50px 0 20px;
        margin-top: 80px;
    }

    footer h6 {
        font-weight: 600;
        margin-bottom: 20px;
        color: #ffffff;
    }

    footer ul {
        list-style: none;
        padding: 0;
    }

    footer ul li {
        margin-bottom: 10px;
    }

    footer ul li a {
        color: #ddd;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    footer ul li a:hover {
        color: #ffffff;
        padding-left: 5px;
    } */

    .social-links a {
        display: inline-block;
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.1);
        color: white;
        border-radius: 50%;
        text-align: center;
        line-height: 40px;
        margin-right: 10px;
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        background: var(--brin-red);
    }

    /* .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 20px;
        margin-top: 30px;
        text-align: center;
        color: #aaa;
        font-size: 0.9rem;
    } */

    @media (max-width: 768px) {
        .jumbotron-content h1 {
            font-size: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .berita-card, .tentang-card {
            margin-bottom: 20px;
        }
    }
</style>

<div class="jumbotron-section">
    <div class="container">
        <div class="jumbotron-content">
            <h1><i></i> SIMAKK ASN</h1>
            <p style="margin-bottom: 15px;">Sistem Manajemen Konflik Kepentingan Aparatur Sipil Negara</p>
            <p style="font-size: 1rem; opacity: 0.9; margin-bottom: 30px;">
                Platform resmi untuk pelaporan, pencatatan, dan pemantauan konflik kepentingan ASN BRIN guna mendukung tata kelola pemerintahan yang transparan dan berintegritas.
            </p>
            <a href="{{ route('login') }}" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
            </a>
        </div>
    </div>
</div>

<section class="mb-5" id="berita">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h2 class="section-title">Berita Terbaru</h2>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="#" class="lihat-semua"><i></i> Lihat Semua ›</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="berita-card">
                <div class="berita-thumb"></div>
                <h6>Sosialisasi Sistem SIMAKK ASN Tahun 2026</h6>
                <div class="tanggal"><i class="bi bi-calendar-event"></i> 08 April 2026</div>
                <small>
                    Pelaksanaan sosialisasi dan pelatihan penggunaan Sistem Manajemen Konflik Kepentingan ASN kepada seluruh aparatur sipil negara di lingkungan BRIN.
                </small>
                <a href="#">Lihat Lebih Banyak →</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="berita-card">
                <div class="berita-thumb"></div>
                <h6>Peraturan dan Panduan Pelaporan Konflik Kepentingan</h6>
                <div class="tanggal"><i class="bi bi-calendar-event"></i> 02 April 2026</div>
                <small>
                    Update terbaru mengenai peraturan dan panduan lengkap untuk pelaporan konflik kepentingan bagi semua pegawai di lingkungan BRIN.
                </small>
                <a href="#">Lihat Lebih Banyak →</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="berita-card">
                <div class="berita-thumb"></div>
                <h6>Pentingnya Integritas dan Transparansi ASN</h6>
                <div class="tanggal"><i class="bi bi-calendar-event"></i> 25 Maret 2026</div>
                <small>
                    Edukasi dan awareness mengenai pentingnya menjaga integritas, transparansi, dan akuntabilitas dalam menjalankan tugas sebagai Aparatur Sipil Negara.
                </small>
                <a href="#">Lihat Lebih Banyak →</a>
            </div>
        </div>
    </div>
</section>

<section class="mb-5" id="tentang" style="margin-top: 80px;">
    <h2 class="section-title">Tentang SIMAKK ASN</h2>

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

<!-- Informasi Sistem Section -->
<section class="info-section" id="informasi">
    <h2 class="section-title" style="margin-bottom: 40px;">Informasi Sistem</h2>
    
    <div class="row text-center">
        <div class="col-md-3 col-sm-6">
            <div class="info-stat">
                <div class="info-stat-number" style="color: #ffc107;">
                    <i class="bi bi-file-text"></i>
                </div>
                <div class="info-stat-label">Laporan Aktual & Potensial</div>
                <p style="color: #999; margin-top: 10px;">Pelaporan terpadu untuk pencegahan dan penanganan</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="info-stat">
                <div class="info-stat-number" style="color: #198754;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="info-stat-label">Proses Verifikasi</div>
                <p style="color: #999; margin-top: 10px;">Pemeriksaan dan validasi laporan secara sistematis</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="info-stat">
                <div class="info-stat-number" style="color: #0d6efd;">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="info-stat-label">Manajemen Dokumen</div>
                <p style="color: #999; margin-top: 10px;">Pengelolaan dokumen pendukung laporan dengan aman</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="info-stat">
                <div class="info-stat-number" style="color: #dc3545;">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="info-stat-label">Monitoring & Laporan</div>
                <p style="color: #999; margin-top: 10px;">Pantau status dan kelola laporan secara real-time</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h6>
                    <i class="bi bi-shield-check"></i> SIMAKK ASN
                </h6>
                <p style="font-size: 0.9rem; color: #ddd;">
                    Sistem Manajemen Konflik Kepentingan Aparatur Sipil Negara
                </p>
            </div>

            <div class="col-md-3">
                <h6>Tentang Kami</h6>
                <ul>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Tentang SIMAKK ASN</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Visi & Misi</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> FAQ</a></li>
                </ul>
            </div>

            <div class="col-md-3">
                <h6>Hubungi Kami</h6>
                <ul>
                    <li><a href="mailto:simakk@brin.go.id"><i class="bi bi-envelope"></i> simakk@brin.go.id</a></li>
                    <li><a href="https://wa.me/62851234567890" target="_blank"><i class="bi bi-whatsapp"></i> WhatsApp</a></li>
                    <li><a href="#"><i class="bi bi-telephone"></i> +62 (0)21 XXXX XXXX</a></li>
                </ul>
            </div>

            <div class="col-md-3">
                <h6>Ikuti Kami</h6>
                <div class="social-links">
                    <a href="https://facebook.com/brin.indonesia" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://twitter.com/brin_indonesia" target="_blank" title="Twitter"><i class="bi bi-twitter"></i></a>
                    <a href="https://instagram.com/brin_indonesia" target="_blank" title="Instagram"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 SIMAKK ASN - Sistem Manajemen Konflik Kepentingan Aparatur Sipil Negara. All rights reserved.</p>
        </div>
    </div>
</footer> -->

@endsection