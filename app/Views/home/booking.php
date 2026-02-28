<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="booking-section">
    <div class="container">
        <div class="section-title fade-up" style="padding-top:20px;">
            <span class="section-label"><i class="fas fa-calendar-check"></i> Booking Online</span>
            <h2>Pesan Jadwal <span>Cuci</span></h2>
            <p>Isi form di bawah untuk memesan jadwal cuci kendaraan Anda</p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" style="max-width:700px;margin:0 auto 20px;">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" style="max-width:700px;margin:0 auto 20px;">
                <i class="fas fa-exclamation-circle"></i> <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger" style="max-width:700px;margin:0 auto 20px;">
                <div>
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <div><i class="fas fa-times-circle"></i> <?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="booking-form-wrapper fade-up delay-1">
            <form action="<?= base_url('booking/store') ?>" method="post">
                <?= csrf_field() ?>

                <!-- Jenis Kendaraan -->
                <div class="form-group">
                    <label><i class="fas fa-car"></i> Jenis Kendaraan</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" name="vehicle_type" id="vMobil" value="mobil" checked>
                            <label for="vMobil"><i class="fas fa-car"></i> Mobil</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" name="vehicle_type" id="vMotor" value="motor">
                            <label for="vMotor"><i class="fas fa-motorcycle"></i> Motor</label>
                        </div>
                    </div>
                </div>

                <!-- Pilih Paket -->
                <div class="form-group">
                    <label for="package_id"><i class="fas fa-box-open"></i> Pilih Paket</label>
                    <select name="package_id" id="package_id" class="form-control" required>
                        <option value="">-- Pilih Paket --</option>
                        <?php if (!empty($packages)): foreach ($packages as $p): ?>
                            <option value="<?= $p['id'] ?>" data-type="<?= $p['vehicle_type'] ?>" data-price="<?= $p['price'] ?>">
                                <?= esc($p['name']) ?> (<?= ucfirst($p['vehicle_type']) ?>) - Rp <?= number_format($p['price'], 0, ',', '.') ?>
                            </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <!-- Tanggal & Jam -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="booking_date"><i class="fas fa-calendar"></i> Tanggal</label>
                        <input type="date" name="booking_date" id="booking_date" class="form-control" 
                               min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="booking_time"><i class="fas fa-clock"></i> Jam</label>
                        <select name="booking_time" id="booking_time" class="form-control" required>
                            <?php for ($h = 8; $h <= 19; $h++): ?>
                                <option value="<?= sprintf('%02d:00', $h) ?>"><?= sprintf('%02d:00', $h) ?></option>
                                <option value="<?= sprintf('%02d:30', $h) ?>"><?= sprintf('%02d:30', $h) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <!-- Nama & HP -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_name"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" name="customer_name" id="customer_name" class="form-control"
                               placeholder="Nama Anda" value="<?= session()->get('user_name') ?? old('customer_name') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_phone"><i class="fas fa-phone"></i> No. HP</label>
                        <input type="text" name="customer_phone" id="customer_phone" class="form-control"
                               placeholder="08xxxxxxxxxx" value="<?= old('customer_phone') ?>" required>
                    </div>
                </div>

                <!-- Plat Nomor -->
                <div class="form-group">
                    <label for="plate_number"><i class="fas fa-id-card"></i> Nomor Plat</label>
                    <input type="text" name="plate_number" id="plate_number" class="form-control"
                           placeholder="Contoh: B 1234 XYZ" value="<?= old('plate_number') ?>" required style="text-transform:uppercase;">
                </div>

                <!-- Metode Bayar -->
                <div class="form-group">
                    <label><i class="fas fa-wallet"></i> Metode Pembayaran</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" name="payment_method" id="payCash" value="cash" checked>
                            <label for="payCash"><i class="fas fa-money-bill-wave"></i> Bayar di Tempat</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" name="payment_method" id="payTransfer" value="transfer">
                            <label for="payTransfer"><i class="fas fa-university"></i> Transfer</label>
                        </div>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="form-group">
                    <label for="notes"><i class="fas fa-sticky-note"></i> Catatan (opsional)</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Catatan tambahan..."><?= old('notes') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-glow" style="width:100%;justify-content:center;margin-top:8px;">
                    <i class="fas fa-paper-plane"></i> Kirim Booking
                </button>
            </form>
        </div>
    </div>
</section>

<script>
// Filter packages based on vehicle type
document.querySelectorAll('input[name="vehicle_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const type = this.value;
        const select = document.getElementById('package_id');
        Array.from(select.options).forEach(opt => {
            if (opt.value === '') return;
            opt.style.display = opt.dataset.type === type ? '' : 'none';
            if (opt.style.display === 'none' && opt.selected) opt.selected = false;
        });
        // Select first visible option
        const first = Array.from(select.options).find(o => o.value && o.style.display !== 'none');
        if (first) first.selected = true;
    });
});
// Trigger initial filter
document.querySelector('input[name="vehicle_type"]:checked').dispatchEvent(new Event('change'));
</script>

<?= $this->endSection() ?>
