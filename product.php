<?php
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';
$product = getProductById($id);

if (!$product) {
    header('Location: index.php');
    exit;
}

$pageTitle = $product['name'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="container product-detail">
    <div class="product-detail-grid">
        <div class="product-detail-img">
            <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='https://placehold.co/500x500?text=Jam+Tangan'">
        </div>
        <div class="product-detail-info">
            <span class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></span>
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="product-category">Kategori: <?php echo htmlspecialchars($product['category']); ?></p>
            <p class="product-price-detail"><?php echo formatRupiah($product['price']); ?></p>
            <p class="product-stock"><?php echo $product['stock'] > 0 ? 'Stok tersedia: '.$product['stock'] : 'Stok habis'; ?></p>
            <p class="product-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <form action="add_to_cart.php" method="POST" class="add-cart-form">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <label for="qty">Jumlah:</label>
                <input type="number" name="qty" id="qty" value="1" min="1" max="<?php echo (int)$product['stock']; ?>">
                <button type="submit" class="btn-primary" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>Tambah ke Keranjang</button>
            </form>
            <a href="index.php" class="back-link">&larr; Kembali ke katalog</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
