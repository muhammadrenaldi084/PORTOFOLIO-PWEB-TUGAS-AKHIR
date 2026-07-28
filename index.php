<?php
$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/header.php';

$products = getAllProducts();
$category = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($category !== '') {
    $products = array_filter($products, function($p) use ($category) {
        return strtolower($p['category']) === strtolower($category);
    });
}
if ($keyword !== '') {
    $products = array_filter($products, function($p) use ($keyword) {
        return stripos($p['name'], $keyword) !== false || stripos($p['brand'], $keyword) !== false;
    });
}

$categories = array_unique(array_column(getAllProducts(), 'category'));
?>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Temukan Jam Tangan Impian Anda</h1>
            <p>Koleksi jam tangan original dari brand ternama, mulai dari kasual hingga mewah.</p>
            <a href="#produk" class="btn-primary">Belanja Sekarang</a>
        </div>
    </div>
</section>

<section class="container" id="produk" style="margin-top:40px;">
    <div class="filter-bar">
        <form method="GET" class="search-form">
            <input type="text" name="q" placeholder="Cari nama / merek jam..." value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit">Cari</button>
        </form>
        <div class="category-filter">
            <a href="index.php" class="<?php echo $category==='' ? 'active' : ''; ?>">Semua</a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?kategori=<?php echo urlencode($cat); ?>" class="<?php echo $category===$cat ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <h2 class="section-title">Katalog Jam Tangan</h2>
    <div class="product-grid">
        <?php if (empty($products)): ?>
            <p>Produk tidak ditemukan.</p>
        <?php endif; ?>
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <a href="product.php?id=<?php echo $p['id']; ?>">
                <div class="product-img">
                    <img src="images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='https://placehold.co/300x300?text=Jam+Tangan'">
                </div>
                <div class="product-info">
                    <span class="product-brand"><?php echo htmlspecialchars($p['brand']); ?></span>
                    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p class="product-price"><?php echo formatRupiah($p['price']); ?></p>
                    <p class="product-stock"><?php echo $p['stock'] > 0 ? 'Stok: '.$p['stock'] : 'Stok Habis'; ?></p>
                </div>
            </a>
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <button type="submit" class="btn-add-cart" <?php echo $p['stock'] <= 0 ? 'disabled' : ''; ?>>+ Keranjang</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
