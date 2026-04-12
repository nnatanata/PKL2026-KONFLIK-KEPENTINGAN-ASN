<style>
    .navbar-user {
        background-color: #ffffff;
        border-bottom: 2px solid #f0f0f0;
    }

    .navbar-user .navbar-brand {
        color: var(--brin-maroon) !important;
        font-size: 1.25rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 14px;
        letter-spacing: 0.3px;
    }

    .navbar-user .navbar-brand img {
        height: 38px;
        width: auto;
    }

    .navbar-user .brand-divider {
        width: 1.5px;
        height: 32px;
        background-color: #d0d0d0;
        display: inline-block;
        border-radius: 2px;
    }

    .navbar-user .nav-link-item {
        color: #333333 !important;
        font-weight: 500;
        font-size: 0.95rem;
        padding: 8px 14px !important;
        border-radius: 6px;
        position: relative;
        transition: color 0.2s ease;
        text-decoration: none;
        background: none !important;
    }

    .navbar-user .nav-link-item::after {
        content: '' !important;
        position: absolute !important;
        bottom: 2px !important;
        left: 14px !important;
        right: 14px !important;
        height: 2px !important;
        background-color: var(--brin-maroon) !important;
        border-radius: 2px !important;
        transform: scaleX(0) !important;
        transition: transform 0.25s ease !important;
        border: none !important;
        vertical-align: unset !important;
        width: unset !important;
    }

    /* Sembunyikan panah bawaan Bootstrap dropdown-toggle */
    .navbar-user .nav-link-item.dropdown-toggle::after {
        display: none !important;
    }

    .navbar-user .caret-icon {
        font-size: 0.7rem;
        margin-left: 3px;
        vertical-align: middle;
        transition: transform 0.2s ease;
        display: inline-block;
    }

    .navbar-user .nav-link-item.dropdown-toggle[aria-expanded="true"] .caret-icon {
        transform: rotate(180deg);
    }

    .navbar-user .nav-link-item:hover {
        color: var(--brin-maroon) !important;
    }

    .navbar-user .nav-link-item:hover::after {
        transform: scaleX(1) !important;
    }

    .navbar-user .nav-link-item.active {
        color: var(--brin-maroon) !important;
        font-weight: 600;
    }

    .navbar-user .nav-link-item.active::after {
        transform: scaleX(1) !important;
    }

    /* Dropdown menu */
    .navbar-user .dropdown-menu {
        border: none;
        box-shadow: 0 8px 24px rgba(0,0,0,0.10);
        border-radius: 8px;
        padding: 8px;
    }

    .navbar-user .dropdown-item {
        border-radius: 6px;
        font-size: 0.9rem;
        padding: 8px 14px;
        transition: background 0.2s ease;
    }

    .navbar-user .dropdown-item:hover {
        background-color: rgba(90, 0, 0, 0.07);
        color: var(--brin-maroon);
    }

    .navbar-user .dropdown-item.text-danger:hover {
        background-color: rgba(220, 53, 69, 0.08);
        color: #dc3545 !important;
    }

    /* Mobile */
    @media (max-width: 991px) {
        .navbar-user .nav-link-item::after {
            display: none !important;
        }

        .navbar-user .nav-link-item.active {
            background-color: rgba(90, 0, 0, 0.07) !important;
            border-left: 3px solid var(--brin-maroon);
            border-radius: 0 6px 6px 0;
        }
    }
</style>

<nav class="navbar navbar-expand-lg fixed-top shadow-sm navbar-user">
    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand" href="{{ route('user.dashboard') }}">
            <img src="{{ asset('images/brin-logo.svg') }}" alt="Logo BRIN">
            <span class="brand-divider"></span>
            SIMAKK ASN
        </a>

        {{-- Toggler (mobile) --}}
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                style="box-shadow: none;">
            <span class="navbar-toggler-icon" style="background-image: url('data:image/svg+xml,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 30 30%22%3e%3cpath stroke=%22rgba(90,0,0,0.85)%22 stroke-linecap=%22round%22 stroke-miterlimit=%2210%22 stroke-width=%222%22 d=%22M4 7h22M4 15h22M4 23h22%22/%3e%3c/svg%3e');"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            {{-- Center nav links --}}
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link nav-link-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                       href="{{ route('user.dashboard') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link nav-link-item dropdown-toggle {{ request()->routeIs('pelaporan.*') ? 'active' : '' }}"
                       href="#" role="button" data-bs-toggle="dropdown">
                        Pelaporan <span class="caret-icon">▾</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('pelaporan.potensial.create') }}">
                                Pelaporan Potensial
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('pelaporan.aktual.create') }}">
                                Pelaporan Aktual
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-item {{ request()->routeIs('user.panduan') ? 'active' : '' }}"
                       href="{{ route('user.panduan') }}">
                        Panduan
                    </a>
                </li>
            </ul>

            {{-- Right: User dropdown (tanpa kotak) --}}
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link nav-link-item dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Halo, {{ auth()->user()->pegawai->nama ?? 'Pengguna' }}! <span class="caret-icon">▾</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>