<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - SpeedWash') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar Toggle -->
        <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fas fa-car-side"></i>
                <h2>Speed<span>Wash</span></h2>
            </div>

            <div class="sidebar-label">Menu Utama</div>
            <ul class="sidebar-menu">
                <li><a href="<?= base_url('admin/dashboard') ?>" class="<?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="<?= base_url('admin/bookings') ?>" class="<?= uri_string() === 'admin/bookings' ? 'active' : '' ?>"><i class="fas fa-calendar-check"></i> Booking</a></li>
            </ul>

            <?php if (session()->get('role') === 'admin'): ?>
            <div class="sidebar-divider"></div>
            <div class="sidebar-label">Manajemen</div>
            <ul class="sidebar-menu">
                <li><a href="<?= base_url('admin/paket') ?>" class="<?= uri_string() === 'admin/paket' ? 'active' : '' ?>"><i class="fas fa-box-open"></i> Paket Layanan</a></li>
                <li><a href="<?= base_url('admin/laporan') ?>" class="<?= uri_string() === 'admin/laporan' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Laporan</a></li>
                <li><a href="<?= base_url('admin/users') ?>" class="<?= uri_string() === 'admin/users' ? 'active' : '' ?>"><i class="fas fa-users-cog"></i> Users</a></li>
            </ul>
            <?php endif; ?>

            <div class="sidebar-divider"></div>
            <ul class="sidebar-menu">
                <li><a href="<?= base_url('/') ?>"><i class="fas fa-globe"></i> Lihat Website</a></li>
                <li><a href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <div class="admin-topbar">
                <h1><?= $this->renderSection('page_title') ?></h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <div>
                        <strong><?= esc(session()->get('user_name')) ?></strong>
                        <small style="display:block;color:var(--gray);font-size:0.75rem;"><?= ucfirst(session()->get('role')) ?></small>
                    </div>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <div><i class="fas fa-times-circle"></i> <?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <script>
    // Sidebar toggle
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if (toggle) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('active'));
    }
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
