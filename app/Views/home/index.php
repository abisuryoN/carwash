<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- ═══════ HERO ═══════ -->
<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-badge fade-up">
            <i class="fas fa-bolt"></i> #1 Car & Motorcycle Wash
        </div>
        <h1 class="fade-up delay-1">
            Bersih <span class="highlight">Maksimal</span>,<br>Kilap Total!
        </h1>
        <p class="fade-up delay-2">
            Layanan cuci kendaraan profesional dengan teknologi steam tekanan tinggi & shampoo premium. Kendaraan Anda pantas mendapatkan perawatan terbaik.
        </p>
        <div class="hero-buttons fade-up delay-3">
            <a href="<?= base_url('booking') ?>" class="btn btn-primary btn-lg btn-glow">
                <i class="fas fa-fire"></i> Booking Sekarang
            </a>
            <a href="#paket" class="btn btn-outline btn-lg">
                <i class="fas fa-box-open"></i> Lihat Paket
            </a>
        </div>
        <div class="hero-stats fade-up delay-4">
            <div class="hero-stat">
                <span class="number">5000+</span>
                <span class="label">Kendaraan Dicuci</span>
            </div>
            <div class="hero-stat">
                <span class="number">4.9★</span>
                <span class="label">Rating Pelanggan</span>
            </div>
            <div class="hero-stat">
                <span class="number">3+</span>
                <span class="label">Tahun Pengalaman</span>
            </div>
        </div>
    </div>
</section>

<!-- ═══════ TENTANG KAMI ═══════ -->
<section class="section section-dark" id="tentang">
    <div class="container">
        <div class="about-grid">
            <div class="about-content animate-on-scroll">
                <span class="section-label"><i class="fas fa-info-circle"></i> Tentang Kami</span>
                <h3>Kenapa Memilih <span style="color:var(--primary)">SpeedWash</span>?</h3>
                <p>
                    SpeedWash adalah tempat cuci motor & mobil profesional yang mengutamakan kualitas, kecepatan, dan kepuasan pelanggan. Kami menggunakan peralatan modern dan produk perawatan premium untuk hasil terbaik.
                </p>
                <p>
                    <strong>Visi:</strong> Menjadi tempat cuci kendaraan paling terpercaya dan inovatif.<br>
                    <strong>Misi:</strong> Memberikan layanan cuci berkualitas tinggi dengan harga terjangkau dan pengalaman pelanggan yang luar biasa.
                </p>
                <div class="about-features">
                    <div class="about-feature">
                        <i class="fas fa-water"></i>
                        <div>
                            <h4>Steam Tekanan Tinggi</h4>
                            <p>Mesin steam modern untuk hasil cuci sempurna</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-flask"></i>
                        <div>
                            <h4>Shampoo Khusus</h4>
                            <p>Produk premium yang aman untuk cat kendaraan</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-bolt"></i>
                        <div>
                            <h4>Cepat & Detail</h4>
                            <p>Proses cepat tanpa mengorbankan kualitas</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-couch"></i>
                        <div>
                            <h4>Area Tunggu Nyaman</h4>
                            <p>Ruang tunggu ber-AC dengan WiFi gratis</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-image animate-on-scroll">
                <i class="fas fa-car-side"></i>
            </div>
        </div>
    </div>
</section>

<!-- ═══════ PAKET LAYANAN ═══════ -->
<section class="section" id="paket">
    <div class="container">
        <div class="section-title animate-on-scroll">
            <span class="section-label"><i class="fas fa-box-open"></i> Paket Layanan</span>
            <h2>Pilih Paket <span>Terbaik</span></h2>
            <p>Berbagai pilihan paket cuci untuk motor dan mobil Anda</p>
        </div>

        <div class="package-tabs animate-on-scroll">
            <button class="package-tab active" onclick="showPackages('mobil', this)">
                <i class="fas fa-car"></i> Cuci Mobil
            </button>
            <button class="package-tab" onclick="showPackages('motor', this)">
                <i class="fas fa-motorcycle"></i> Cuci Motor
            </button>
        </div>

        <!-- Paket Mobil -->
        <div class="packages-grid" id="packages-mobil">
            <?php if (!empty($paketMobil)): foreach ($paketMobil as $i => $p): ?>
            <div class="package-card animate-on-scroll delay-<?= $i + 1 ?>">
                <div class="package-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3><?= esc($p['name']) ?></h3>
                <div class="package-price">
                    Rp <?= number_format($p['price'], 0, ',', '.') ?>
                    <small>/ sekali cuci</small>
                </div>
                <p><?= esc($p['description']) ?></p>
                <a href="<?= base_url('booking') ?>" class="btn btn-primary">
                    <i class="fas fa-calendar-check"></i> Booking Sekarang
                </a>
            </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- Paket Motor -->
        <div class="packages-grid" id="packages-motor" style="display:none;">
            <?php if (!empty($paketMotor)): foreach ($paketMotor as $i => $p): ?>
            <div class="package-card animate-on-scroll delay-<?= $i + 1 ?>">
                <div class="package-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <h3><?= esc($p['name']) ?></h3>
                <div class="package-price">
                    Rp <?= number_format($p['price'], 0, ',', '.') ?>
                    <small>/ sekali cuci</small>
                </div>
                <p><?= esc($p['description']) ?></p>
                <a href="<?= base_url('booking') ?>" class="btn btn-primary">
                    <i class="fas fa-calendar-check"></i> Booking Sekarang
                </a>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- ═══════ SISTEM PENCUCIAN ═══════ -->
<section class="section section-dark" id="proses">
    <div class="container">
        <div class="section-title animate-on-scroll">
            <span class="section-label"><i class="fas fa-cogs"></i> Proses Kami</span>
            <h2>Sistem <span>Pencucian</span></h2>
            <p>6 langkah profesional untuk hasil cuci terbaik</p>
        </div>
        <div class="steps-grid">
            <div class="step-card animate-on-scroll delay-1">
                <span class="step-number">01</span>
                <div class="step-icon"><i class="fas fa-calendar-check"></i></div>
                <h4>Booking Online</h4>
                <p>Pesan jadwal cuci kapan saja via website</p>
            </div>
            <div class="step-card animate-on-scroll delay-2">
                <span class="step-number">02</span>
                <div class="step-icon"><i class="fas fa-search"></i></div>
                <h4>Cek Kendaraan</h4>
                <p>Inspeksi awal kondisi kendaraan Anda</p>
            </div>
            <div class="step-card animate-on-scroll delay-3">
                <span class="step-number">03</span>
                <div class="step-icon"><i class="fas fa-water"></i></div>
                <h4>Steam Tekanan Tinggi</h4>
                <p>Semprotan bertekanan untuk kotoran membandel</p>
            </div>
            <div class="step-card animate-on-scroll delay-4">
                <span class="step-number">04</span>
                <div class="step-icon"><i class="fas fa-flask"></i></div>
                <h4>Shampoo Premium</h4>
                <p>Sabun khusus kendaraan yang aman untuk cat</p>
            </div>
            <div class="step-card animate-on-scroll delay-5">
                <span class="step-number">05</span>
                <div class="step-icon"><i class="fas fa-shower"></i></div>
                <h4>Bilas & Pengeringan</h4>
                <p>Bilas bersih lalu keringkan dengan lap microfiber</p>
            </div>
            <div class="step-card animate-on-scroll delay-6">
                <span class="step-number">06</span>
                <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                <h4>Finishing & QC</h4>
                <p>Pengecekan akhir untuk memastikan kualitas</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════ CTA ═══════ -->
<section class="section">
    <div class="container">
        <div class="cta-section animate-on-scroll">
            <h2>Siap Membuat Kendaraan Anda <span style="color:var(--primary)">Berkilau</span>?</h2>
            <p>Booking sekarang dan rasakan perbedaan layanan cuci profesional kami!</p>
            <a href="<?= base_url('booking') ?>" class="btn btn-primary btn-lg btn-glow">
                <i class="fas fa-fire"></i> Booking Sekarang
            </a>
        </div>
    </div>
</section>

<script>
function showPackages(type, btn) {
    document.getElementById('packages-mobil').style.display = type === 'mobil' ? 'grid' : 'none';
    document.getElementById('packages-motor').style.display = type === 'motor' ? 'grid' : 'none';
    document.querySelectorAll('.package-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
}
</script>

<?= $this->endSection() ?>
