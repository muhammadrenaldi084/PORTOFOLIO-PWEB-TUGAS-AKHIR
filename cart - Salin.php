<?php
require_once __DIR__ . '/includes/functions.php';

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
                'brand' => $product['brand'],
                'image' => $product['image'],
                'price' => $product['price'],
                'qty' => $qty,
                'subtotal' => $subtotal
            ];
        }
    }
}

$pageTitle = 'Keranjang Belanja';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container">
    <h1>Keranjang Belanja</h1>

    <?php if (empty($cartItems)): ?>
        <div class="empty-cart">
            <p>Keranjang Anda masih kosong.</p>
            <a href="index.php" class="btn-primary">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td class="cart-product-cell">
                            <img src="images/<?php echo htmlspecialchars($item['image']); ?>" onerror="this.src='https://placehold.co/60x60?text=Jam'">
                            <div>
                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                <br><small><?php echo htmlspecialchars($item['brand']); ?></small>
                            </div>
                        </td>
                        <td><?php echo formatRupiah($item['price']); ?></td>
                        <td><?php echo (int)$item['qty']; ?></td>
                        <td><?php echo formatRupiah($item['subtotal']); ?></td>
                        <td><a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="remove-link">Hapus</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <h3>Total: <?php echo formatRupiah($grandTotal); ?></h3>
            <a href="checkout.php" class="btn-primary">Lanjut ke Checkout</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
