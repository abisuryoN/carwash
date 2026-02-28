<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SpeedWash - Tempat Cuci Motor & Mobil Profesional. Bersih Maksimal, Kilap Total!">
    <title><?= esc($title ?? 'SpeedWash - Cuci Motor & Mobil') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="<?= base_url('/') ?>" class="navbar-brand">
                <i class="fas fa-car-side"></i>
                Speed<span>Wash</span>
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="<?= base_url('/') ?>" class="<?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">Home</a></li>
                <li><a href="<?= base_url('/') ?>#tentang" class="<?= ($activePage ?? '') === 'tentang' ? 'active' : '' ?>">Tentang</a></li>
                <li><a href="<?= base_url('/') ?>#paket" class="<?= ($activePage ?? '') === 'paket' ? 'active' : '' ?>">Paket</a></li>
                <li><a href="<?= base_url('/') ?>#proses" >Proses</a></li>
                <li><a href="<?= base_url('booking') ?>" class="<?= ($activePage ?? '') === 'booking' ? 'active' : '' ?>">Booking</a></li>
                <?php if (session()->get('logged_in')): ?>
                    <?php if (in_array(session()->get('role'), ['admin','kasir'])): ?>
                        <li><a href="<?= base_url('admin/dashboard') ?>" class="btn btn-primary btn-sm"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="<?= base_url('customer/dashboard') ?>" class="btn btn-primary btn-sm"><i class="fas fa-user"></i> Dashboard</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <?php endif; ?>
            </ul>
            <button class="nav-toggle" id="navToggle" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <?= $this->renderSection('content') ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3><i class="fas fa-car-side"></i> Speed<span>Wash</span></h3>
                    <p>Tempat cuci motor & mobil profesional dengan peralatan modern dan tenaga ahli. Bersih maksimal, kilap total!</p>
                </div>
                <div>
                    <h4>Menu</h4>
                    <ul class="footer-links">
                        <li><a href="<?= base_url('/') ?>">Home</a></li>
                        <li><a href="<?= base_url('/') ?>#tentang">Tentang Kami</a></li>
                        <li><a href="<?= base_url('/') ?>#paket">Paket Layanan</a></li>
                        <li><a href="<?= base_url('booking') ?>">Booking Online</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Layanan</h4>
                    <ul class="footer-links">
                        <li><a href="#">Cuci Mobil</a></li>
                        <li><a href="#">Cuci Motor</a></li>
                        <li><a href="#">Detailing</a></li>
                        <li><a href="#">Wax & Coating</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Kontak</h4>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt" style="color:var(--primary);margin-right:6px;"></i> Jl. Raya No. 123</li>
                        <li><i class="fas fa-phone" style="color:var(--primary);margin-right:6px;"></i> 0812-3456-7890</li>
                        <li><i class="fas fa-clock" style="color:var(--primary);margin-right:6px;"></i> 08:00 - 20:00 WIB</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; <?= date('Y') ?> SpeedWash. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
    });
    // Mobile menu toggle
    document.getElementById('navToggle').addEventListener('click', () => {
        document.getElementById('navLinks').classList.toggle('active');
    });
    // Scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-up');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
    </script>
</body>
</html>
