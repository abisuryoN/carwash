<?= $this->extend('layouts/admin') ?>

<?= $this->section('page_title') ?>
<i class="fas fa-users-cog" style="color:var(--primary);"></i> Manajemen User
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Add User Button -->
<div style="margin-bottom:20px;" class="fade-up">
    <button class="btn btn-primary" onclick="document.getElementById('addUserModal').classList.add('active')">
        <i class="fas fa-user-plus"></i> Tambah User
    </button>
</div>

<!-- Users Table -->
<div class="table-wrapper fade-up delay-1">
    <div class="table-header">
        <h3><i class="fas fa-users" style="color:var(--primary);margin-right:8px;"></i> Daftar Staff</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Login Terakhir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="8" style="text-align:center;color:var(--gray);padding:40px;">Tidak ada user.</td></tr>
            <?php else: foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= esc($u['name']) ?></strong></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><?= esc($u['phone'] ?? '-') ?></td>
                    <td>
                        <span class="badge <?= $u['role'] === 'admin' ? 'badge-menunggu' : 'badge-diproses' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td><span class="badge badge-<?= $u['is_active'] ? 'selesai' : 'dibatalkan' ?>"><?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                    <td style="color:var(--gray);font-size:0.85rem;"><?= $u['last_login'] ? date('d/m/Y H:i', strtotime($u['last_login'])) : '-' ?></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button class="btn btn-warning btn-sm" onclick="editUser(<?= htmlspecialchars(json_encode($u), ENT_QUOTES) ?>)"><i class="fas fa-edit"></i></button>
                            <?php if ($u['id'] !== session()->get('user_id')): ?>
                            <form method="post" action="<?= base_url('admin/users/' . $u['id'] . '/delete') ?>" onsubmit="return confirm('Hapus user ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Add User Modal -->
<div class="modal-overlay" id="addUserModal">
    <div class="modal">
        <h3><i class="fas fa-user-plus" style="color:var(--primary);"></i> Tambah User Baru</h3>
        <form method="post" action="<?= base_url('admin/users/store') ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="kasir">Kasir</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-dark" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal-overlay" id="editUserModal">
    <div class="modal">
        <h3><i class="fas fa-edit" style="color:var(--primary);"></i> Edit User</h3>
        <form method="post" id="editUserForm">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" id="eu_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="eu_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" id="eu_phone" class="form-control">
            </div>
            <div class="form-group">
                <label>Password Baru <small style="color:var(--gray)">(kosongkan jika tidak diubah)</small></label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" id="eu_role" class="form-control" required>
                    <option value="kasir">Kasir</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-dark" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function editUser(u) {
    document.getElementById('editUserForm').action = '<?= base_url('admin/users/') ?>' + u.id + '/update';
    document.getElementById('eu_name').value = u.name;
    document.getElementById('eu_email').value = u.email;
    document.getElementById('eu_phone').value = u.phone || '';
    document.getElementById('eu_role').value = u.role;
    document.getElementById('editUserModal').classList.add('active');
}
document.querySelectorAll('.modal-overlay').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) m.classList.remove('active'); });
});
</script>

<?= $this->endSection() ?>
