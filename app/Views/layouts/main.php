<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Warung Sembako') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= base_url('css/layout.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>

<!-- ===== SIDEBAR OVERLAY (mobile) ===== -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- ===== SIDE NAVBAR ===== -->
<aside class="sidebar" id="sidebar">

    <!-- LOGO AREA -->
    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="6" y="22" width="36" height="22" rx="2"
                      fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.4)" stroke-width="1.5"/>
                <path d="M4 22 Q24 10 44 22" stroke="rgba(255,255,255,0.6)"
                      stroke-width="2" fill="none" stroke-linecap="round"/>
                <rect x="19" y="32" width="10" height="12" rx="1.5"
                      fill="rgba(255,255,255,0.25)" stroke="rgba(255,255,255,0.5)" stroke-width="1.2"/>
                <rect x="9" y="27" width="7" height="6" rx="1"
                      fill="rgba(255,255,255,0.3)" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
                <rect x="32" y="27" width="7" height="6" rx="1"
                      fill="rgba(255,255,255,0.3)" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
                <circle cx="24" cy="17" r="3" fill="rgba(96,165,250,0.8)" stroke="white" stroke-width="1"/>
            </svg>
        </div>
        <div class="sidebar-logo-text">
            <span class="logo-name">Warung</span>
            <span class="logo-name accent">Sembako</span>
            <span class="logo-sub">Sistem Kasir</span>
        </div>
    </div>

    <div class="sidebar-divider"></div>

    <!-- NAV LINKS -->
    <nav class="sidebar-nav">

        <?php if (session()->get('user_role') === 'owner'): ?>

        <!-- ══════════════════════════════
             OWNER MENU
        ══════════════════════════════ -->
        <span class="nav-section-label">Menu Utama</span>

        <a href="/dashboard"
           class="sidebar-link <?= current_url() === base_url('dashboard') ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="/pos"
           class="sidebar-link <?= strpos(current_url(), '/pos') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
            <span>Kasir</span>
        </a>

        <a href="/scanner"
           class="sidebar-link <?= strpos(current_url(), '/scanner') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 7V5a2 2 0 0 1 2-2h2"/>
                <path d="M17 3h2a2 2 0 0 1 2 2v2"/>
                <path d="M21 17v2a2 2 0 0 1-2 2h-2"/>
                <path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
                <line x1="7"  y1="12" x2="7.01"  y2="12"/>
                <line x1="12" y1="12" x2="12.01" y2="12"/>
                <line x1="17" y1="12" x2="17.01" y2="12"/>
            </svg>
            <span>Scanner</span>
        </a>

        <span class="nav-section-label">Inventori</span>

        <a href="/products"
           class="sidebar-link <?= strpos(current_url(), '/products') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                <line x1="12" y1="22.08" x2="12" y2="12"/>
            </svg>
            <span>Produk</span>
        </a>

        <a href="/stock"
           class="sidebar-link <?= strpos(current_url(), '/stock') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="8"  y1="6"  x2="21" y2="6"/>
                <line x1="8"  y1="12" x2="21" y2="12"/>
                <line x1="8"  y1="18" x2="21" y2="18"/>
                <line x1="3"  y1="6"  x2="3.01" y2="6"/>
                <line x1="3"  y1="12" x2="3.01" y2="12"/>
                <line x1="3"  y1="18" x2="3.01" y2="18"/>
            </svg>
            <span>Stok</span>
        </a>

        <span class="nav-section-label">Keuangan</span>

        <a href="/income"
           class="sidebar-link <?= strpos(current_url(), '/income') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                <polyline points="17 6 23 6 23 12"/>
            </svg>
            <span>Pemasukkan</span>
        </a>

        <a href="/expenses"
           class="sidebar-link <?= strpos(current_url(), '/expenses') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/>
                <polyline points="17 18 23 18 23 12"/>
            </svg>
            <span>Pengeluaran</span>
        </a>

        <span class="nav-section-label">Laporan</span>

        <a href="/reports/daily"
           class="sidebar-link <?= strpos(current_url(), '/reports/daily') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2"  x2="16" y2="6"/>
                <line x1="8"  y1="2"  x2="8"  y2="6"/>
                <line x1="3"  y1="10" x2="21" y2="10"/>
            </svg>
            <span>Laporan Harian</span>
        </a>

        <a href="/reports/monthly"
           class="sidebar-link <?= strpos(current_url(), '/reports/monthly') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <polyline points="10 9 9 9 8 9"/>
            </svg>
            <span>Laporan Bulanan</span>
        </a>

        <span class="nav-section-label">Pengaturan</span>

        <a href="/users"
           class="sidebar-link <?= strpos(current_url(), '/users') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>Manajemen Akun</span>
        </a>

        <?php else: ?>

        <!-- ══════════════════════════════
             STAFF MENU
        ══════════════════════════════ -->
        <span class="nav-section-label">Menu</span>

        <a href="/pos"
           class="sidebar-link <?= strpos(current_url(), '/pos') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
            <span>Kasir</span>
        </a>

        <a href="/scanner"
           class="sidebar-link <?= strpos(current_url(), '/scanner') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 7V5a2 2 0 0 1 2-2h2"/>
                <path d="M17 3h2a2 2 0 0 1 2 2v2"/>
                <path d="M21 17v2a2 2 0 0 1-2 2h-2"/>
                <path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
                <line x1="7"  y1="12" x2="7.01"  y2="12"/>
                <line x1="12" y1="12" x2="12.01" y2="12"/>
                <line x1="17" y1="12" x2="17.01" y2="12"/>
            </svg>
            <span>Scanner</span>
        </a>

        <a href="/stock"
           class="sidebar-link <?= strpos(current_url(), '/stock') !== false ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="8"  y1="6"  x2="21" y2="6"/>
                <line x1="8"  y1="12" x2="21" y2="12"/>
                <line x1="8"  y1="18" x2="21" y2="18"/>
                <line x1="3"  y1="6"  x2="3.01" y2="6"/>
                <line x1="3"  y1="12" x2="3.01" y2="12"/>
                <line x1="3"  y1="18" x2="3.01" y2="18"/>
            </svg>
            <span>Stok</span>
        </a>

        <?php endif; ?>

    </nav>

    <!-- USER SECTION (bottom) -->
    <div class="sidebar-footer">
        <div class="sidebar-divider"></div>
        <div class="sidebar-user">
            <div class="user-avatar">
                <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?= esc(session()->get('user_name')) ?></div>
                <div class="user-role"><?= esc(session()->get('user_role')) ?></div>
            </div>
            <a href="/logout" class="user-logout" title="Logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </a>
        </div>
    </div>

</aside>

<!-- ===== MAIN WRAPPER ===== -->
<div class="main-wrapper">

    <!-- TOP BAR (mobile) -->
    <header class="topbar">
        <button class="hamburger" onclick="toggleSidebar()" aria-label="Toggle menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.2" stroke-linecap="round">
                <line x1="3" y1="6"  x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <span class="topbar-title"><?= esc($title ?? 'Dashboard') ?></span>
        <div class="topbar-user d-md-none">
            <div class="user-avatar sm">
                <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
            </div>
        </div>
    </header>

    <!-- FLASH MESSAGES -->
    <div class="flash-container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-ws alert-success-ws" role="alert">
                <svg width="17" height="17" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" style="flex-shrink:0">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-ws alert-danger-ws" role="alert">
                <svg width="17" height="17" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" style="flex-shrink:0">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- MAIN CONTENT -->
    <main class="main-content-ws">
        <?= $this->renderSection('content') ?>
    </main>

</div><!-- /main-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('show');
}
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>