<style>
    .navbar-landing {
        background-color: #ffffff;
        border-bottom: 2px solid #f0f0f0;
    }

    .navbar-landing .navbar-brand {
        color: var(--brin-maroon) !important;
        font-size: 1.25rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 14px;
        letter-spacing: 0.3px;
        min-width: 220px;
    }

    .navbar-landing .navbar-brand img {
        height: 38px;
        width: auto;
    }

    .navbar-landing .brand-divider {
        width: 1.5px;
        height: 32px;
        background-color: #d0d0d0;
        display: inline-block;
        border-radius: 2px;
    }

    .navbar-landing .nav-link-item {
        color: #333333 !important;
        font-weight: 500;
        font-size: 0.95rem;
        padding: 8px 14px !important;
        border-radius: 6px;
        position: relative;
        transition: color 0.2s ease;
        text-decoration: none;
    }

    .navbar-landing .nav-link-item::after {
        content: '';
        position: absolute;
        bottom: 2px;
        left: 14px;
        right: 14px;
        height: 2px;
        background-color: var(--brin-maroon);
        border-radius: 2px;
        transform: scaleX(0);
        transition: transform 0.25s ease;
    }

    .navbar-landing .nav-link-item:hover {
        color: var(--brin-maroon) !important;
    }

    .navbar-landing .nav-link-item:hover::after {
        transform: scaleX(1);
    }

    .navbar-landing .nav-link-item.active {
        color: var(--brin-maroon) !important;
        font-weight: 600;
    }

    .navbar-landing .nav-link-item.active::after {
        transform: scaleX(1);
    }

    .navbar-landing .btn-login {
        color: var(--brin-maroon);
        border: 2px solid var(--brin-maroon);
        border-radius: 6px;
        padding: 7px 20px !important;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .navbar-landing .btn-login:hover {
        background-color: var(--brin-maroon);
        color: #ffffff;
    }

    .navbar-landing .nav-right {
        min-width: 220px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    /* Mobile */
    @media (max-width: 991px) {
        .navbar-landing .navbar-brand {
            min-width: unset;
        }

        .navbar-landing .nav-right {
            min-width: unset;
            justify-content: flex-start;
        }

        .navbar-landing .nav-link-item::after {
            display: none;
        }

        .navbar-landing .nav-link-item.active {
            background-color: rgba(90, 0, 0, 0.07);
            border-left: 3px solid var(--brin-maroon);
            border-radius: 0 6px 6px 0;
        }

        .navbar-landing .btn-login {
            margin-top: 10px;
            display: inline-flex;
        }
    }
</style>

<nav class="navbar navbar-expand-lg fixed-top shadow-sm navbar-landing">
    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand" href="{{ route('landing') }}">
            <img src="{{ asset('images/brin-logo.svg') }}" alt="Logo BRIN">
            <span class="brand-divider"></span>
            SIMAKK ASN
        </a>

        {{-- Toggler (mobile) --}}
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLanding"
                style="box-shadow: none;">
            <span class="navbar-toggler-icon" style="background-image: url('data:image/svg+xml,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 30 30%22%3e%3cpath stroke=%22rgba(90,0,0,0.85)%22 stroke-linecap=%22round%22 stroke-miterlimit=%2210%22 stroke-width=%222%22 d=%22M4 7h22M4 15h22M4 23h22%22/%3e%3c/svg%3e');"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarLanding">

            {{-- Center nav links --}}
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link nav-link-item" href="#" data-section="home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-item" href="#berita" data-section="berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-item" href="#tentang" data-section="tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-item" href="#informasi" data-section="informasi">Informasi</a>
                </li>
            </ul>

            {{-- Right: Login button --}}
            <div class="nav-right">
                <a class="btn-login" href="{{ route('login') }}">
                    Login
                </a>
            </div>

        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('.nav-link-item');

        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.id;
                    navLinks.forEach(link => {
                        link.classList.toggle('active', link.getAttribute('data-section') === id);
                    });
                }
            });
        }, {
            rootMargin: '-40% 0px -55% 0px',
            threshold: 0
        });

        ['berita', 'tentang', 'informasi'].forEach(id => {
            const el = document.getElementById(id);
            if (el) observer.observe(el);
        });

        window.addEventListener('scroll', function () {
            if (window.scrollY < 200) {
                navLinks.forEach(l => l.classList.remove('active'));
                const homeLink = document.querySelector('[data-section="home"]');
                if (homeLink) homeLink.classList.add('active');
            }
        });

        const homeLink = document.querySelector('[data-section="home"]');
        if (homeLink) homeLink.classList.add('active');
    });
</script>