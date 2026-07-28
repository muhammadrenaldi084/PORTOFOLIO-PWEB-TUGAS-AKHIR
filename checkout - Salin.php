<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$user = getUserById($_SESSION['user_id']);
$cartItems = [];
$grandTotal = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $productId => $qty) {
        $product = getProductById($productId);
        if ($product) {
            $subtotal = $product['price'] * $qty;
            $grandTotal += $subtotal;
            $cartItems[] = [
                'id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'qty' => $qty,
                'subtotal' => $subtotal
            ];
        }
    }
}

if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $payment = $_POST['payment'] ?? '';

    if ($address === '') $errors[] = 'Alamat pengiriman wajib diisi.';
    if ($payment === '') $errors[] = 'Silakan pilih metode pembayaran.';

    if (empty($errors)) {
        // Kurangi stok produk
        foreach ($cartItems as $item) {
            $product = getProductById($item['id']);
            if ($product) {
                $newStock = max(0, $product['stock'] - $item['qty']);
                updateProductStock($item['id'], $newStock);
            }
        }
        $orderId = createOrder($_SESSION['user_id'], $cartItems, $grandTotal, $address . ' (' . $payment . ')');
        unset($_SESSION['cart']);
        header('Location: dashboard.php?success=1&order=' . $orderId);
        exit;
    }
}

$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container checkout-page">
    <h1>Checkout</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <div class="checkout-grid">
        <form method="POST" class="checkout-form">
            <h2>Informasi Pengiriman</h2>
            <label>Nama Penerima</label>
            <input type="text" value="<?php echo htmlspecialchars($user['fullname']); ?>" disabled>

            <label>Alamat Lengkap</label>
            <textarea name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>

            <h2>Metode Pembayaran</h2>
            <label class="radio-option"><input type="radio" name="payment" value="Transfer Bank" required> Transfer Bank</label>
            <label class="radio-option"><input type="radio" name="payment" value="COD"> Bayar di Tempat (COD)</label>
            <label class="radio-option"><input type="radio" name="payment" value="E-Wallet"> E-Wallet</label>

            <button type="submit" class="btn-primary">Buat Pesanan</button>
        </form>

        <div class="checkout-summary">
            <h2>Ringkasan Pesanan</h2>
            <ul class="checkout-item-list">
                <?php foreach ($cartItems as $item): ?>
                <li>
                    <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo (int)$item['qty']; ?></span>
                    <span><?php echo formatRupiah($item['subtotal']); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="checkout-total">
                <strong>Total</strong>
                <strong><?php echo formatRupiah($grandTotal); ?></strong>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
