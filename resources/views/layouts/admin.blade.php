<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#075985">
    <title>@yield('title', 'Admin Alfa Train Information')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body">
    <aside class="admin-sidebar" aria-label="Navigasi admin">
        <div class="sidebar-brand">
            <span class="sidebar-logo"><i class="bi bi-train-front-fill"></i></span>
            <span id="adminSidebarLabel">Alfa <strong>Train</strong><small>PANEL ADMIN</small></span>
        </div>
        <div class="sidebar-caption">MENU</div>
        <nav class="sidebar-nav" aria-label="Menu admin">
            <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i><span>Dashboard</span></a>
            <a class="sidebar-link {{ request()->routeIs('admin.jadwal-kereta.*') ? 'active' : '' }}" href="{{ route('admin.jadwal-kereta.index') }}"><i class="bi bi-train-front"></i><span>Data Jadwal Kereta</span></a>
            <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i><span>Kelola User</span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="sidebar-user"><span class="user-avatar"><i class="bi bi-person-fill"></i></span><span><strong>{{ session('admin_username', 'admin') }}</strong><small>Administrator</small></span></div>
            <form action="{{ route('admin.logout') }}" method="post">
                @csrf
                <button type="submit" class="sidebar-logout"><i class="bi bi-box-arrow-left"></i> Keluar</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <div><span class="topbar-kicker">ALFA TRAIN INFORMATION</span><h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1></div>
            </div>
            <a href="{{ route('home') }}" class="topbar-public" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-2"></i>Lihat halaman publik</a>
        </header>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible" role="alert"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button></div>
            @endif
            @yield('content')
        </main>
    </div>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <span class="confirm-icon"><i class="bi bi-trash3"></i></span>
                    <h2 class="confirm-title" id="confirmDeleteTitle">Hapus data?</h2>
                    <p class="confirm-message">Data <strong id="confirmDeleteName"></strong> akan dihapus.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light-admin" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger-admin" id="confirmDeleteButton">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const deleteModal = document.getElementById('confirmDeleteModal');

        if (deleteModal) {
            let deleteForm;
            const modal = new bootstrap.Modal(deleteModal);

            document.querySelectorAll('[data-delete-form]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    event.preventDefault();
                    deleteForm = form;
                    document.getElementById('confirmDeleteName').textContent = form.dataset.itemName;
                    modal.show();
                });
            });

            document.getElementById('confirmDeleteButton').addEventListener('click', () => {
                if (deleteForm) {
                    deleteForm.submit();
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
