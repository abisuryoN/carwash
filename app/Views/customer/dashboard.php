<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="dashboard-wrapper">
    <div class="container">
        <div class="dashboard-header fade-up">
            <h1>👋 Halo, <?= esc(session()->get('user_name')) ?>!</h1>
            <p>Kelola booking dan pantau status kendaraan Anda di sini.</p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-grid fade-up delay-1">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
                <div class="stat-info">
                    <h3><?= $stats['total'] ?></h3>
                    <p>Total Booking</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-hourglass-half"></i></div>
                <div class="stat-info">
                    <h3><?= $stats['menunggu'] ?></h3>
                    <p>🟠 Menunggu</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fas fa-cog fa-spin"></i></div>
                <div class="stat-info">
                    <h3><?= $stats['diproses'] ?></h3>
                    <p>🟡 Diproses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <h3><?= $stats['selesai'] ?></h3>
                    <p>🟢 Selesai</p>
                </div>
            </div>
        </div>

        <!-- Booking History -->
        <div class="table-wrapper fade-up delay-2">
            <div class="table-header">
                <h3><i class="fas fa-history" style="color:var(--primary);margin-right:8px;"></i> Riwayat Booking</h3>
                <a href="<?= base_url('booking') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Booking Baru</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Paket</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Plat</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="8" style="text-align:center;color:var(--gray);padding:40px;">Belum ada booking. <a href="<?= base_url('booking') ?>">Buat booking pertama!</a></td></tr>
                    <?php else: foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong><?= esc($b['booking_code']) ?></strong></td>
                            <td><?= esc($b['package_name'] ?? '-') ?></td>
                            <td><?= date('d/m/Y', strtotime($b['booking_date'])) ?></td>
                            <td><?= date('H:i', strtotime($b['booking_time'])) ?></td>
                            <td><?= esc($b['plate_number']) ?></td>
                            <td>
                                <span class="badge badge-<?= $b['status'] ?>">
                                    <?php
                                    $icons = ['menunggu'=>'🟠','diproses'=>'🟡','selesai'=>'🟢','dibatalkan'=>'🔴'];
                                    echo ($icons[$b['status']] ?? '') . ' ' . ucfirst($b['status']);
                                    ?>
                                </span>
                            </td>
                            <td style="color:var(--primary);font-weight:700;">Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                            <td>
                                <a href="<?= base_url('customer/invoice/' . $b['id']) ?>" class="btn btn-dark btn-sm">
                                    <i class="fas fa-file-invoice"></i> Invoice
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <div style="text-align:center;margin-top:30px;">
            <a href="<?= base_url('logout') ?>" class="btn btn-outline btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
