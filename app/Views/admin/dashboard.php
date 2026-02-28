<?= $this->extend('layouts/admin') ?>

<?= $this->section('page_title') ?>
<i class="fas fa-tachometer-alt" style="color:var(--primary);"></i> Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Stats Cards -->
<div class="stats-grid fade-up">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-car"></i></div>
        <div class="stat-info">
            <h3><?= $stats['today_total'] ?></h3>
            <p>Kendaraan Hari Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-info">
            <h3><?= $stats['today_menunggu'] ?></h3>
            <p>Menunggu</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-cog"></i></div>
        <div class="stat-info">
            <h3><?= $stats['today_diproses'] ?></h3>
            <p>Diproses</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h3><?= $stats['today_selesai'] ?></h3>
            <p>Selesai</p>
        </div>
    </div>
</div>

<!-- Revenue Card -->
<div class="stats-grid fade-up delay-1" style="grid-template-columns:1fr;">
    <div class="stat-card" style="background:linear-gradient(135deg, rgba(255,107,0,0.15), rgba(255,107,0,0.05));border-color:rgba(255,107,0,0.3);">
        <div class="stat-icon orange"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <h3 style="color:var(--primary);font-size:1.8rem;">Rp <?= number_format($stats['today_revenue'], 0, ',', '.') ?></h3>
            <p>Pendapatan Hari Ini</p>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="chart-container fade-up delay-2">
    <h3><i class="fas fa-chart-line" style="color:var(--primary);margin-right:8px;"></i> Grafik Pendapatan <?= date('Y') ?></h3>
    <canvas id="revenueChart" height="100"></canvas>
</div>

<!-- Recent Bookings -->
<div class="table-wrapper fade-up delay-3">
    <div class="table-header">
        <h3><i class="fas fa-clock" style="color:var(--primary);margin-right:8px;"></i> Booking Hari Ini</h3>
        <a href="<?= base_url('admin/bookings') ?>" class="btn btn-dark btn-sm">Lihat Semua <i class="fas fa-arrow-right"></i></a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Jam</th>
                <th>Plat</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($recentBookings)): ?>
                <tr><td colspan="7" style="text-align:center;color:var(--gray);padding:30px;">Belum ada booking hari ini.</td></tr>
            <?php else: foreach ($recentBookings as $b): ?>
                <tr>
                    <td><strong><?= esc($b['booking_code'] ?? '-') ?></strong></td>
                    <td><?= esc($b['customer_name']) ?></td>
                    <td><?= esc($b['package_name'] ?? '-') ?></td>
                    <td><?= date('H:i', strtotime($b['booking_time'])) ?></td>
                    <td><?= esc($b['plate_number']) ?></td>
                    <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                    <td style="color:var(--primary);font-weight:700;">Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
fetch('<?= base_url('admin/api/chart') ?>?year=<?= date('Y') ?>')
    .then(r => r.json())
    .then(data => {
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: data.revenue,
                    backgroundColor: 'rgba(255, 107, 0, 0.6)',
                    borderColor: '#ff6b00',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { labels: { color: '#ccc', font: { family: 'Inter' } } }
                },
                scales: {
                    x: { ticks: { color: '#888' }, grid: { color: 'rgba(255,255,255,0.04)' } },
                    y: { ticks: { color: '#888', callback: v => 'Rp ' + v.toLocaleString('id') }, grid: { color: 'rgba(255,255,255,0.04)' } }
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>
