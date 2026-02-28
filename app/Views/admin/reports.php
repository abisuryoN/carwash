<?= $this->extend('layouts/admin') ?>

<?= $this->section('page_title') ?>
<i class="fas fa-chart-bar" style="color:var(--primary);"></i> Laporan
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Report Type Selector -->
<div class="filters-bar fade-up">
    <button class="package-tab active" id="btnDaily" onclick="switchReport('daily')"><i class="fas fa-calendar-day"></i> Harian</button>
    <button class="package-tab" id="btnMonthly" onclick="switchReport('monthly')"><i class="fas fa-calendar-alt"></i> Bulanan</button>
    <input type="date" id="reportDate" class="form-control" value="<?= date('Y-m-d') ?>" style="width:auto;" onchange="loadReport()">
    <select id="reportMonth" class="form-control" style="width:auto;display:none;" onchange="loadReport()">
        <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
        <?php endfor; ?>
    </select>
    <select id="reportYear" class="form-control" style="width:auto;display:none;" onchange="loadReport()">
        <?php for ($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
            <option value="<?= $y ?>"><?= $y ?></option>
        <?php endfor; ?>
    </select>
</div>

<!-- Summary -->
<div class="stats-grid fade-up delay-1">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
        <div class="stat-info">
            <h3 id="reportCount">0</h3>
            <p>Total Booking</p>
        </div>
    </div>
    <div class="stat-card" style="background:linear-gradient(135deg, rgba(255,107,0,0.15), rgba(255,107,0,0.05));border-color:rgba(255,107,0,0.3);">
        <div class="stat-icon orange"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <h3 id="reportRevenue" style="color:var(--primary);">Rp 0</h3>
            <p>Total Pendapatan</p>
        </div>
    </div>
</div>

<!-- Report Table -->
<div class="table-wrapper fade-up delay-2">
    <div class="table-header">
        <h3><i class="fas fa-table" style="color:var(--primary);margin-right:8px;"></i> Detail Laporan</h3>
        <button class="btn btn-primary btn-sm" onclick="printReport()"><i class="fas fa-print"></i> Cetak</button>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody id="reportBody">
            <tr><td colspan="7" style="text-align:center;color:var(--gray);padding:40px;">Memuat data...</td></tr>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let currentType = 'daily';

function switchReport(type) {
    currentType = type;
    document.getElementById('btnDaily').classList.toggle('active', type === 'daily');
    document.getElementById('btnMonthly').classList.toggle('active', type === 'monthly');
    document.getElementById('reportDate').style.display = type === 'daily' ? '' : 'none';
    document.getElementById('reportMonth').style.display = type === 'monthly' ? '' : 'none';
    document.getElementById('reportYear').style.display = type === 'monthly' ? '' : 'none';
    loadReport();
}

function loadReport() {
    let params = 'type=' + currentType;
    if (currentType === 'daily') {
        params += '&date=' + document.getElementById('reportDate').value;
    } else {
        params += '&month=' + document.getElementById('reportMonth').value;
        params += '&year=' + document.getElementById('reportYear').value;
    }

    fetch('<?= base_url('admin/laporan/data') ?>?' + params)
        .then(r => r.json())
        .then(data => {
            document.getElementById('reportCount').textContent = data.total_count;
            document.getElementById('reportRevenue').textContent = 'Rp ' + data.total_revenue.toLocaleString('id');

            const tbody = document.getElementById('reportBody');
            if (data.bookings.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--gray);padding:40px;">Tidak ada data.</td></tr>';
                return;
            }

            tbody.innerHTML = data.bookings.map((b, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td><strong>${b.booking_code || '-'}</strong></td>
                    <td>${b.customer_name}</td>
                    <td>${b.package_name || '-'}</td>
                    <td>${b.booking_date}</td>
                    <td><span class="badge badge-${b.status}">${b.status.charAt(0).toUpperCase() + b.status.slice(1)}</span></td>
                    <td style="color:var(--primary);font-weight:700;">Rp ${parseInt(b.total_price).toLocaleString('id')}</td>
                </tr>
            `).join('');
        });
}

function printReport() {
    window.print();
}

// Load initial
loadReport();
</script>
<?= $this->endSection() ?>
