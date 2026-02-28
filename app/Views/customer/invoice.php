<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="dashboard-wrapper">
    <div class="container">
        <div style="margin-bottom:20px;">
            <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <div class="invoice-wrapper fade-up">
            <div class="invoice-header">
                <h2><i class="fas fa-car-side" style="color:var(--primary);"></i> Speed<span>Wash</span></h2>
                <p style="color:var(--gray);font-size:0.85rem;">Invoice / Struk Booking</p>
            </div>

            <div class="invoice-detail">
                <div class="invoice-row">
                    <span class="label">Kode Booking</span>
                    <span class="value"><?= esc($booking['booking_code']) ?></span>
                </div>
                <div class="invoice-row">
                    <span class="label">Tanggal Booking</span>
                    <span class="value"><?= date('d F Y', strtotime($booking['booking_date'])) ?></span>
                </div>
                <div class="invoice-row">
                    <span class="label">Jam</span>
                    <span class="value"><?= date('H:i', strtotime($booking['booking_time'])) ?> WIB</span>
                </div>
                <div class="invoice-row">
                    <span class="label">Nama</span>
                    <span class="value"><?= esc($booking['customer_name']) ?></span>
                </div>
                <div class="invoice-row">
                    <span class="label">No. HP</span>
                    <span class="value"><?= esc($booking['customer_phone']) ?></span>
                </div>
                <div class="invoice-row">
                    <span class="label">Nomor Plat</span>
                    <span class="value"><?= esc($booking['plate_number']) ?></span>
                </div>
                <div class="invoice-row">
                    <span class="label">Jenis Kendaraan</span>
                    <span class="value"><?= ucfirst($booking['vehicle_type']) ?></span>
                </div>
                <div class="invoice-row">
                    <span class="label">Paket</span>
                    <span class="value"><?= esc($booking['package_name'] ?? '-') ?></span>
                </div>
                <div class="invoice-row">
                    <span class="label">Status</span>
                    <span class="value">
                        <span class="badge badge-<?= $booking['status'] ?>">
                            <?= ucfirst($booking['status']) ?>
                        </span>
                    </span>
                </div>
                <div class="invoice-row">
                    <span class="label">Metode Bayar</span>
                    <span class="value"><?= $booking['payment_method'] === 'cash' ? 'Bayar di Tempat' : 'Transfer' ?></span>
                </div>
                <?php if ($payment): ?>
                <div class="invoice-row">
                    <span class="label">Status Pembayaran</span>
                    <span class="value">
                        <span class="badge badge-<?= $payment['status'] ?>">
                            <?= ucfirst($payment['status']) ?>
                        </span>
                    </span>
                </div>
                <?php endif; ?>
            </div>

            <div class="invoice-total">
                <span>Total</span>
                <span class="value">Rp <?= number_format($booking['total_price'], 0, ',', '.') ?></span>
            </div>

            <div style="text-align:center;margin-top:24px;">
                <button onclick="window.print()" class="btn btn-primary btn-sm no-print">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
