<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $email    = trim($_POST['email'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    if ($username === '' || $password === '' || $email === '' || $fullname === '') {
        $errors[] = 'Semua field wajib diisi kecuali nomor telepon dan alamat.';
    }
    if (strlen($username) < 4) {
        $errors[] = 'Username minimal 4 karakter.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (empty($errors) && usernameOrEmailExists($username, $email)) {
        $errors[] = 'Username atau email sudah terdaftar.';
    }

    if (empty($errors)) {
        createUser($username, $password, $email, $fullname, $phone, $address);
        $success = true;
    }
}

$pageTitle = 'Daftar Akun';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container auth-page">
    <div class="auth-box">
        <h2>Daftar Akun Baru</h2>

        <?php if ($success): ?>
            <div class="alert alert-success">
                Pendaftaran berhasil! Silakan <a href="login.php">masuk</a> menggunakan akun Anda.
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?><li><?php echo htmlspecialchars($err); ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>

                <label>Nama Lengkap</label>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($fullname ?? ''); ?>" required>

                <label>Nomor Telepon</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>">

                <label>Alamat</label>
                <textarea name="address" rows="2"><?php echo htmlspecialchars($address ?? ''); ?></textarea>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" required>

                <button type="submit" class="btn-primary">Daftar</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
