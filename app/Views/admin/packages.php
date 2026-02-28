<?= $this->extend('layouts/admin') ?>

<?= $this->section('page_title') ?>
<i class="fas fa-box-open" style="color:var(--primary);"></i> Manajemen Paket
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Add Package Button -->
<div style="margin-bottom:20px;" class="fade-up">
    <button class="btn btn-primary" onclick="document.getElementById('addModal').classList.add('active')">
        <i class="fas fa-plus"></i> Tambah Paket
    </button>
</div>

<!-- Packages Table -->
<div class="table-wrapper fade-up delay-1">
    <div class="table-header">
        <h3><i class="fas fa-list" style="color:var(--primary);margin-right:8px;"></i> Daftar Paket Layanan</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($packages)): ?>
                <tr><td colspan="7" style="text-align:center;color:var(--gray);padding:40px;">Belum ada paket.</td></tr>
            <?php else: foreach ($packages as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <span style="display:inline-flex;align-items:center;gap:6px;">
                            <i class="fas fa-<?= $p['vehicle_type'] === 'mobil' ? 'car' : 'motorcycle' ?>" style="color:var(--primary);"></i>
                            <?= ucfirst($p['vehicle_type']) ?>
                        </span>
                    </td>
                    <td><strong><?= esc($p['name']) ?></strong></td>
                    <td style="color:var(--primary);font-weight:700;">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                    <td style="max-width:250px;white-space:normal;font-size:0.85rem;color:var(--gray);"><?= esc($p['description'] ?? '-') ?></td>
                    <td><span class="badge badge-<?= $p['is_active'] ? 'selesai' : 'dibatalkan' ?>"><?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button class="btn btn-warning btn-sm" onclick="editPackage(<?= htmlspecialchars(json_encode($p), ENT_QUOTES) ?>)"><i class="fas fa-edit"></i></button>
                            <form method="post" action="<?= base_url('admin/paket/' . $p['id'] . '/delete') ?>" style="display:inline;" onsubmit="return confirm('Hapus paket ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <h3><i class="fas fa-plus-circle" style="color:var(--primary);"></i> Tambah Paket Baru</h3>
        <form method="post" action="<?= base_url('admin/paket/store') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Jenis Kendaraan</label>
                <select name="vehicle_type" class="form-control" required>
                    <option value="mobil">🚗 Mobil</option>
                    <option value="motor">🏍 Motor</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Cuci Reguler" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" class="form-control" placeholder="50000" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi layanan..."></textarea>
            </div>
            <div class="form-group">
                <label>Foto (opsional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-dark" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <h3><i class="fas fa-edit" style="color:var(--primary);"></i> Edit Paket</h3>
        <form method="post" id="editForm" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Jenis Kendaraan</label>
                <select name="vehicle_type" id="edit_vehicle_type" class="form-control" required>
                    <option value="mobil">🚗 Mobil</option>
                    <option value="motor">🏍 Motor</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="name" id="edit_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" id="edit_price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="is_active" id="edit_is_active" class="form-control">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div class="form-group">
                <label>Foto Baru (opsional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-dark" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function editPackage(p) {
    document.getElementById('editForm').action = '<?= base_url('admin/paket/') ?>' + p.id + '/update';
    document.getElementById('edit_vehicle_type').value = p.vehicle_type;
    document.getElementById('edit_name').value = p.name;
    document.getElementById('edit_price').value = p.price;
    document.getElementById('edit_description').value = p.description || '';
    document.getElementById('edit_is_active').value = p.is_active;
    document.getElementById('editModal').classList.add('active');
}
// Close modal on overlay click
document.querySelectorAll('.modal-overlay').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) m.classList.remove('active'); });
});
</script>

<?= $this->endSection() ?>
