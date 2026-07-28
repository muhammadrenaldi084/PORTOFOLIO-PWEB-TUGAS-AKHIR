<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$user = getUserById($_SESSION['user_id']);
$orders = getOrdersByUser($_SESSION['user_id']);

$updateSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($fullname !== '') {
        updateUserProfile($user['id'], $fullname, $phone, $address);
        $user = getUserById($user['id']);
        $updateSuccess = true;
    }
}

$totalBelanja = 0;
foreach ($orders as $o) $totalBelanja += (float)$o['total'];

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container dashboard">
    <h1>Halo, <?php echo htmlspecialchars($user['fullname']); ?> 👋</h1>
    <p class="dashboard-sub">Selamat datang di dashboard akun Anda.</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Pesanan #<?php echo htmlspecialchars($_GET['order'] ?? ''); ?> berhasil dibuat! Terima kasih sudah berbelanja.</div>
    <?php endif; ?>

    <div class="dashboard-stats">
        <div class="stat-card">
            <span class="stat-value"><?php echo count($orders); ?></span>
            <span class="stat-label">Total Pesanan</span>
        </div>
        <div class="stat-card">
            <span class="stat-value"><?php echo formatRupiah($totalBelanja); ?></span>
            <span class="stat-label">Total Belanja</span>
        </div>
        <div class="stat-card">
            <span class="stat-value"><?php echo date('d M Y', strtotime($user['registered'])); ?></span>
            <span class="stat-label">Member Sejak</span>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-box">
            <h2>Profil Saya</h2>
            <?php if ($updateSuccess): ?>
                <div class="alert alert-success">Profil berhasil diperbarui.</div>
            <?php endif; ?>
            <form method="POST" class="profile-form">
                <label>Username</label>
                <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>

                <label>Email</label>
                <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>

                <label>Nama Lengkap</label>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>

                <label>Nomor Telepon</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

                <label>Alamat</label>
                <textarea name="address" rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>

                <button type="submit" name="update_profile" class="btn-primary">Simpan Perubahan</button>
            </form>
        </div>

        <div class="dashboard-box">
            <h2>Riwayat Pesanan</h2>
            <?php if (empty($orders)): ?>
                <p>Anda belum memiliki pesanan. <a href="index.php">Mulai belanja</a>.</p>
            <?php else: ?>
                <div class="order-list">
                    <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <div class="order-item-header">
                            <span>Pesanan #<?php echo htmlspecialchars($order['id']); ?></span>
                            <span class="order-status"><?php echo htmlspecialchars($order['status']); ?></span>
                        </div>
                        <p class="order-date"><?php echo htmlspecialchars($order['date']); ?></p>
                        <ul class="order-products">
                            <?php if (is_array($order['items'])): foreach ($order['items'] as $item): ?>
                                <li><?php echo htmlspecialchars($item['name']); ?> x<?php echo (int)$item['qty']; ?></li>
                            <?php endforeach; endif; ?>
                        </ul>
                        <p class="order-total">Total: <?php echo formatRupiah($order['total']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
