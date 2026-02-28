<?= $this->extend('layouts/admin') ?>

<?= $this->section('page_title') ?>
<i class="fas fa-print" style="color:var(--primary);"></i> Struk Booking
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div style="margin-bottom:20px;" class="no-print">
    <a href="<?= base_url('admin/bookings') ?>" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Cetak Struk</button>
</div>

<div class="invoice-wrapper fade-up">
    <div class="invoice-header">
        <h2><i class="fas fa-car-side" style="color:var(--primary);"></i> Speed<span>Wash</span></h2>
        <p style="color:var(--gray);font-size:0.85rem;">Struk Pembayaran</p>
        <p style="color:var(--gray);font-size:0.8rem;">Jl. Raya No. 123 | Telp: 0812-3456-7890</p>
    </div>

    <div class="invoice-detail">
        <div class="invoice-row">
            <span class="label">Kode Booking</span>
            <span class="value"><?= esc($booking['booking_code']) ?></span>
        </div>
        <div class="invoice-row">
            <span class="label">Tanggal</span>
            <span class="value"><?= date('d/m/Y', strtotime($booking['booking_date'])) ?></span>
        </div>
        <div class="invoice-row">
            <span class="label">Jam</span>
            <span class="value"><?= date('H:i', strtotime($booking['booking_time'])) ?> WIB</span>
        </div>
        <div class="invoice-row">
            <span class="label">Pelanggan</span>
            <span class="value"><?= esc($booking['customer_name']) ?></span>
        </div>
        <div class="invoice-row">
            <span class="label">No. HP</span>
            <span class="value"><?= esc($booking['customer_phone']) ?></span>
        </div>
        <div class="invoice-row">
            <span class="label">Plat</span>
            <span class="value"><?= esc($booking['plate_number']) ?></span>
        </div>
        <div class="invoice-row">
            <span class="label">Kendaraan</span>
            <span class="value"><?= ucfirst($booking['vehicle_type']) ?></span>
        </div>
        <div class="invoice-row">
            <span class="label">Paket</span>
            <span class="value"><?= esc($booking['package_name'] ?? '-') ?></span>
        </div>
        <div class="invoice-row">
            <span class="label">Status</span>
            <span class="value"><span class="badge badge-<?= $booking['status'] ?>"><?= ucfirst($booking['status']) ?></span></span>
        </div>
        <div class="invoice-row">
            <span class="label">Metode Bayar</span>
            <span class="value"><?= $booking['payment_method'] === 'cash' ? 'Cash' : 'Transfer' ?></span>
        </div>
        <?php if ($payment): ?>
        <div class="invoice-row">
            <span class="label">Status Bayar</span>
            <span class="value"><span class="badge badge-<?= $payment['status'] ?>"><?= ucfirst($payment['status']) ?></span></span>
        </div>
        <?php endif; ?>
    </div>

    <div class="invoice-total">
        <span>TOTAL</span>
        <span class="value">Rp <?= number_format($booking['total_price'], 0, ',', '.') ?></span>
    </div>

    <div style="text-align:center;margin-top:20px;color:var(--gray);font-size:0.8rem;">
        <p>Terima kasih telah menggunakan layanan SpeedWash!</p>
        <p>Kendaraan bersih, hati senang 🚗✨</p>
    </div>
</div>

<?= $this->endSection() ?>
