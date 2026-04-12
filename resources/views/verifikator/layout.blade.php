<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIMAKK ASN')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --main-red: #b11217;
            --active-red: #7a0c10;
            --hover-red: rgba(255, 255, 255, 0.1);
        }

        body {
            background-color: #f4f6f9;
        }

        /*sidebar*/
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: var(--main-red);
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 12px rgba(0,0,0,0.15);
            transition: width 0.3s ease-in-out;
            z-index: 1000;
            border-radius: 0;
        }

        .sidebar.mini {
            width: 70px;
        }

        .sidebar.mini .menu-text,
        .sidebar.mini .brand-text,
        .sidebar.mini .collapse {
            display: none;
        }

        .sidebar.mini a {
            justify-content: center;
        }

        .sidebar a {
            color: #fff;
            padding: 12px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: background 0.2s ease;
            position: relative;
            background: transparent;
        }

        .sidebar a i {
            font-size: 1.1rem;
        }

        .sidebar a:hover:not(.active) {
            background: var(--hover-red);
        }

        .sidebar > a.active,
        .sidebar .collapse a.active {
            background: #7a0c10 !important;
            font-weight: 600;
        }

        .sidebar > a[data-bs-toggle="collapse"] {
            background: transparent !important;
        }

        .sidebar > a[data-bs-toggle="collapse"]:hover {
            background: var(--hover-red) !important;
        }

        .sidebar > a[data-bs-toggle="collapse"].active {
            background: #7a0c10 !important;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar .collapse a {
            padding-left: 45px;
            font-size: 0.95rem;
            background: transparent;
        }

        .sidebar .collapse a:hover:not(.active) {
            background: var(--hover-red);
        }

        .sidebar .collapse a.active {
            background: #7a0c10 !important;
            font-weight: 600;
        }

        .sidebar.mini .collapse a {
            padding-left: 22px;
        }

        /* Badge */
        .badge-new {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            background: #ffc107;
            color: #000;
            border-radius: 9px;
            font-size: 0.65rem;
            font-weight: 700;
            line-height: 1;
            margin-left: auto;
            flex-shrink: 0;
        }

        .sidebar .collapse a .badge-new {
            background: #ffc107;
            color: #000;
            font-size: 0.6rem;
        }

        .sidebar.mini .badge-new {
            position: absolute;
            top: 6px;
            right: 6px;
            min-width: 14px;
            height: 14px;
            padding: 0 3px;
            font-size: 0.55rem;
            margin-left: 0;
        }

        /*navbar*/
        .topbar {
            margin-left: 280px;
            margin-right: 30px;
            margin-top: 20px;
            height: 60px;
            background: var(--main-red);
            color: white;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: margin-left 0.3s ease-in-out;
        }

        .topbar.full {
            margin-left: 100px;
        }

        .topbar .page-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .dropdown-toggle::after {
            margin-left: 0.5em;
        }

        .dropdown-menu {
            border-radius: 10px;
            border: none;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: 0.2s;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item i {
            margin-right: 8px;
        }

        .topbar .dropdown > a {
            transition: 0.3s;
        }

        .topbar .dropdown > a:hover i {
            opacity: 0.8;
        }

        .topbar .bi-caret-down-fill {
            transition: transform 0.3s ease;
        }

        .topbar .dropdown.show .bi-caret-down-fill {
            transform: rotate(180deg);
        }

        /*content*/
        .content {
            margin-left: 280px;
            margin-right: 30px;
            margin-top: 25px;
            padding-bottom: 40px;
            transition: margin-left 0.3s ease-in-out;
        }

        .content.full {
            margin-left: 100px;
        }

        .content.no-navbar {
            margin-top: 0;
        }

        /*card*/
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-6px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.95rem;
            font-weight: 500;
        }
    </style>

    @stack('styles')
</head>
<body>

@php
    $badgeAktual    = \Illuminate\Support\Facades\DB::table('laporan_aktual')
                        ->whereNull('deleted_at')
                        ->where('status_aktual', 'Diproses')
                        ->count();
    $badgePotensial = \Illuminate\Support\Facades\DB::table('laporan_potensial')
                        ->whereNull('deleted_at')
                        ->where('status_potensial', 'Diproses')
                        ->count();
    $badgeTotal     = $badgeAktual + $badgePotensial;

    // Tentukan apakah halaman saat ini ada di bawah konflik
    $isKonflikPage = request()->routeIs('verifikator.konflik-aktual.*')
                  || request()->routeIs('verifikator.konflik-potensial.*');
@endphp

{{--sidebar--}}
<div id="sidebar" class="sidebar">
    <div class="px-4 mb-4 text-white fw-bold fs-5 d-flex align-items-center gap-2">
        <i class="bi bi-list fs-4" onclick="toggleSidebar()" style="cursor:pointer;"></i>
        <span class="brand-text">SIMAKK ASN</span>
    </div>

    <a href="{{ route('verifikator.dashboard') }}"
       class="{{ request()->routeIs('verifikator.dashboard') ? 'active' : '' }}">
        <i class="bi bi-house-door"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    {{-- Toggle Data Konflik --}}
    <a data-bs-toggle="collapse"
       href="#menuKonflik"
       id="menuKonflikToggle"
       onclick="handleMenuKonflikClick(event)">
        <i class="bi bi-folder"></i>
        <span class="menu-text">Data Konflik</span>
        @if($badgeTotal > 0)
            <span class="badge-new">{{ $badgeTotal }}</span>
        @endif
    </a>

    {{-- Sub-menu: selalu 'show' kalau sedang di halaman konflik --}}
    <div class="collapse {{ $isKonflikPage ? 'show' : '' }}" id="menuKonflik">
        <a href="{{ route('verifikator.konflik-aktual.index') }}"
           class="{{ request()->routeIs('verifikator.konflik-aktual.*') ? 'active' : '' }}">
            <i class="bi bi-dot"></i>
            <span class="menu-text">Konflik Aktual</span>
            @if($badgeAktual > 0)
                <span class="badge-new">{{ $badgeAktual }}</span>
            @endif
        </a>
        <a href="{{ route('verifikator.konflik-potensial.index') }}"
           class="{{ request()->routeIs('verifikator.konflik-potensial.*') ? 'active' : '' }}">
            <i class="bi bi-dot"></i>
            <span class="menu-text">Konflik Potensial</span>
            @if($badgePotensial > 0)
                <span class="badge-new">{{ $badgePotensial }}</span>
            @endif
        </a>
    </div>

    {{--logout--}}
    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn w-100 text-start text-white px-4">
                <i class="bi bi-box-arrow-left"></i>
                <span class="menu-text">Logout</span>
            </button>
        </form>
    </div>
</div>

{{--navbar--}}
@if(!isset($hideNavbar) || !$hideNavbar)
<div id="topbar" class="topbar">
    <span class="page-title">@yield('breadcrumb', 'Dashboard')</span>

    @if(!isset($hideProfileIcon) || !$hideProfileIcon)
    <div class="dropdown">
        <a href="#" class="text-white text-decoration-none d-flex align-items-center gap-2"
           id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false"
           style="cursor: pointer;">
            <i class="bi bi-person-circle fs-4"></i>
            <i class="bi bi-caret-down-fill" style="font-size: 0.85rem;"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
            <li>
                <a class="dropdown-item" href="{{ route('verifikator.profile.index') }}">
                    <i class="bi bi-person"></i> Profil
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
    @endif
</div>
@endif

{{--content--}}
<div id="content" class="content {{ (!isset($hideNavbar) || !$hideNavbar) ? '' : 'no-navbar' }}">
    @yield('content')
</div>

<script>
    function getSidebarState() {
        return localStorage.getItem('sidebarState') || 'expanded';
    }

    function setSidebarState(state) {
        localStorage.setItem('sidebarState', state);
    }

    function applySidebarState() {
        const state   = getSidebarState();
        const sidebar = document.getElementById('sidebar');
        const topbar  = document.getElementById('topbar');
        const content = document.getElementById('content');

        if (state === 'mini') {
            sidebar.classList.add('mini');
            if (topbar) topbar.classList.add('full');
            content.classList.add('full');
        } else {
            sidebar.classList.remove('mini');
            if (topbar) topbar.classList.remove('full');
            content.classList.remove('full');
        }
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const topbar  = document.getElementById('topbar');
        const content = document.getElementById('content');

        sidebar.classList.toggle('mini');
        if (topbar) topbar.classList.toggle('full');
        content.classList.toggle('full');

        setSidebarState(sidebar.classList.contains('mini') ? 'mini' : 'expanded');
    }

    function handleMenuKonflikClick(event) {
        const sidebar    = document.getElementById('sidebar');
        const collapseEl = document.getElementById('menuKonflik');

        // Sidebar mini → buka sidebar dulu, lalu expand collapse
        if (sidebar.classList.contains('mini')) {
            event.preventDefault();
            event.stopPropagation();

            sidebar.classList.remove('mini');
            const topbar = document.getElementById('topbar');
            if (topbar) topbar.classList.remove('full');
            document.getElementById('content').classList.remove('full');
            setSidebarState('expanded');

            setTimeout(() => {
                if (!collapseEl.classList.contains('show')) {
                    new bootstrap.Collapse(collapseEl, { toggle: true });
                }
            }, 300);
        }
        // Sidebar sudah expanded → biarkan Bootstrap toggle normal
    }

    function initMenuKonflikHighlight() {
        const toggleLink = document.getElementById('menuKonflikToggle');
        const collapseEl = document.getElementById('menuKonflik');
        if (!toggleLink || !collapseEl) return;

        function syncActive() {
            const hasActiveSub = collapseEl.querySelector('a.active');
            // Toggle link aktif hanya jika collapse terbuka tapi tidak ada sub yang aktif
            if (collapseEl.classList.contains('show') && !hasActiveSub) {
                toggleLink.classList.add('active');
            } else {
                toggleLink.classList.remove('active');
            }
        }

        collapseEl.addEventListener('shown.bs.collapse', syncActive);
        collapseEl.addEventListener('hidden.bs.collapse', syncActive);

        collapseEl.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => toggleLink.classList.remove('active'));
        });

        syncActive();
    }

    document.addEventListener('DOMContentLoaded', function () {
        applySidebarState();
        initMenuKonflikHighlight();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

@stack('scripts')

</body>
</html>