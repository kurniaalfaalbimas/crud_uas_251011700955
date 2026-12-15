<nav class="navbar navbar-expand-lg navbar-light site-navbar sticky-top" aria-label="Navigasi utama">
    <div class="container-fluid navbar-shell">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}" aria-label="Alfa Train Information, beranda">
            <span class="brand-mark"><i class="bi bi-train-front-fill"></i></span>
            <span class="brand-name">Alfa <span>Train</span><small>INFORMATION</small></span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#jadwal">Jadwal Kereta</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
            </ul>
            <a class="btn btn-admin rounded-pill" href="{{ route('admin.login') }}">
                <i class="bi bi-person-circle me-2"></i>Login Admin
            </a>
        </div>
    </div>
</nav>
