<?= $this->extend('layouts/admin') ?>

<?= $this->section('page_title') ?>
<i class="fas fa-calendar-check" style="color:var(--primary);"></i> Manajemen Booking
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Filters -->
<div class="filters-bar fade-up">
    <form method="get" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
        <input type="date" name="date" class="form-control" value="<?= esc($filter_date ?? date('Y-m-d')) ?>" style="width:auto;">
        <select name="status" class="form-control" style="width:auto;min-width:140px;">
            <option value="">Semua Status</option>
            <option value="menunggu" <?= ($filter_status ?? '') === 'menunggu' ? 'selected' : '' ?>>🟠 Menunggu</option>
            <option value="diproses" <?= ($filter_status ?? '') === 'diproses' ? 'selected' : '' ?>>🟡 Diproses</option>
            <option value="selesai" <?= ($filter_status ?? '') === 'selesai' ? 'selected' : '' ?>>🟢 Selesai</option>
            <option value="dibatalkan" <?= ($filter_status ?? '') === 'dibatalkan' ? 'selected' : '' ?>>🔴 Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="<?= base_url('admin/bookings') ?>" class="btn btn-dark btn-sm"><i class="fas fa-sync"></i> Reset</a>
    </form>
</div>

<!-- Bookings Table -->
<div class="table-wrapper fade-up delay-1">
    <div class="table-header">
        <h3><i class="fas fa-list" style="color:var(--primary);margin-right:8px;"></i> Daftar Booking</h3>
        <span style="color:var(--gray);font-size:0.85rem;"><?= count($bookings) ?> booking</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>HP</th>
                <th>Paket</th>
                <th>Plat</th>
                <th>Jam</th>
                <th>Status</th>
                <th>Bayar</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
                <tr><td colspan="10" style="text-align:center;color:var(--gray);padding:40px;">Tidak ada booking ditemukan.</td></tr>
            <?php else: foreach ($bookings as $b): ?>
                <tr>
                    <td><strong><?= esc($b['booking_code']) ?></strong></td>
                    <td><?= esc($b['customer_name']) ?></td>
                    <td><?= esc($b['customer_phone']) ?></td>
                    <td><?= esc($b['package_name'] ?? '-') ?></td>
                    <td><?= esc($b['plate_number']) ?></td>
                    <td><?= date('H:i', strtotime($b['booking_time'])) ?></td>
                    <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                    <td><?= $b['payment_method'] === 'cash' ? '💵 Cash' : '🏦 Transfer' ?></td>
                    <td style="color:var(--primary);font-weight:700;">Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <!-- Status Update -->
                            <?php if ($b['status'] !== 'selesai' && $b['status'] !== 'dibatalkan'): ?>
                                <?php
                                $nextStatus = $b['status'] === 'menunggu' ? 'diproses' : 'selesai';
                                $btnClass   = $nextStatus === 'diproses' ? 'btn-warning' : 'btn-success';
                                $icon       = $nextStatus === 'diproses' ? 'fa-play' : 'fa-check';
                                ?>
                                <form method="post" action="<?= base_url('admin/bookings/' . $b['id'] . '/status') ?>" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="<?= $nextStatus ?>">
                                    <button class="btn <?= $btnClass ?> btn-sm" title="<?= ucfirst($nextStatus) ?>"><i class="fas <?= $icon ?>"></i></button>
                                </form>
                                <form method="post" action="<?= base_url('admin/bookings/' . $b['id'] . '/status') ?>" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="dibatalkan">
                                    <button class="btn btn-danger btn-sm" title="Batalkan" onclick="return confirm('Batalkan booking ini?')"><i class="fas fa-times"></i></button>
                                </form>
                            <?php endif; ?>
                            <!-- Confirm Payment -->
                            <form method="post" action="<?= base_url('admin/bookings/' . $b['id'] . '/payment') ?>" style="display:inline;">
                                <?= csrf_field() ?>
                                <button class="btn btn-info btn-sm" title="Konfirmasi Bayar"><i class="fas fa-credit-card"></i></button>
                            </form>
                            <!-- Receipt -->
                            <a href="<?= base_url('admin/bookings/' . $b['id'] . '/receipt') ?>" class="btn btn-dark btn-sm" title="Struk"><i class="fas fa-print"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
