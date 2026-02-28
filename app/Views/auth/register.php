<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Register - SpeedWash') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <div class="logo">
                <h2><i class="fas fa-car-side" style="color:var(--primary);margin-right:8px;"></i> Speed<span>Wash</span></h2>
                <p>Buat akun baru untuk booking lebih mudah</p>
            </div>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <div><i class="fas fa-times-circle"></i> <?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Nama lengkap" value="<?= old('name') ?>" required>
                </div>
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" value="<?= old('email') ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone"><i class="fas fa-phone"></i> No. HP</label>
                    <input type="text" name="phone" id="phone" class="form-control" placeholder="08xxxxxxxxxx" value="<?= old('phone') ?>" required>
                </div>
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-lock"></i> Konfirmasi Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-glow">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="<?= base_url('login') ?>">Login</a>
                <br><br>
                <a href="<?= base_url('/') ?>" style="color:var(--gray);font-size:0.85rem;"><i class="fas fa-arrow-left"></i> Kembali ke Home</a>
            </div>
        </div>
    </div>
</body>
</html>
