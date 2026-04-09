<nav class="navbar navbar-expand-lg fixed-top shadow-sm" style="background-color: var(--brin-red);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('landing') }}" style="color: white !important; font-size: 1.3rem;">
            <i style="color: white;"></i> SIMAKK ASN
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLanding" style="border-color: white;">
            <span class="navbar-toggler-icon" style="background-image: url('data:image/svg+xml,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 30 30%22%3e%3cpath stroke=%22white%22 stroke-linecap=%22round%22 stroke-miterlimit=%2210%22 stroke-width=%222%22 d=%22M4 7h22M4 15h22M4 23h22%22/%3e%3c/svg%3e');"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarLanding">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#" style="color: white;">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#berita" style="color: white;">Berita</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#tentang" style="color: white;">Tentang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#informasi" style="color: white;">Informasi</a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('login') }}" style="color: white; border: 2px solid white; border-radius: 6px; padding: 8px 16px !important;">
                        <i></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>