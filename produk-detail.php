<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Detail Produk | SAM Developer';
$pageDesc  = 'Detail produk digital SAM Developer.';
$activeNav = 'store';

$productId = (int)($_GET['id'] ?? 0);
$product = fetch_one('SELECT * FROM products WHERE id = ?', [$productId]);

if (!$product) {
    set_flash('error', 'Produk tidak ditemukan.');
    redirect('store.php');
}
$related = fetch_all('SELECT * FROM products WHERE id != ? ORDER BY created_at DESC LIMIT 4', [$product['id']]);

include __DIR__ . '/includes/header.php';
?>
<?php render_flashes(); ?>

  <!-- ================= HERO HALAMAN ================= -->
  <section class="inner-hero">
    <div class="hero-bg" aria-hidden="true">
      <div class="blob blob-1"></div>
      <div class="blob blob-2"></div>
      <span class="grid-fade"></span>
    </div>
    <div class="container">
      <div class="inner-breadcrumb">
        <a href="index.php">Beranda</a>
        <i data-lucide="chevron-right"></i>
        <a href="store.php">Store</a>
        <i data-lucide="chevron-right"></i>
        <span>Detail</span>
      </div>
      <span class="section-tag">Produk</span>
      <h1 class="inner-hero-title"><?php echo e($product['title']); ?></h1>
    </div>
  </section>

  <!-- ================= DETAIL ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container">
      <div class="prod-detail-top">
        <div class="prod-gallery reveal" style="background:<?php echo thumbGradient($product['image'] ?? 'web'); ?>;">
          <i data-lucide="<?php echo thumbIcon($product['image'] ?? 'web'); ?>"></i>
        </div>

        <div class="prod-info-card reveal">
          <span class="chip"><?php echo e($product['category']); ?></span>
          <h2 style="font-size:1.6rem;font-weight:700;color:var(--navy);"><?php echo e($product['title']); ?></h2>
          <div class="rating" style="margin-top:8px;"><i data-lucide="star"></i> <?php echo e($product['rating']); ?>/5.0</div>
          <div class="prod-price-big"><?php echo rupiah($product['price']); ?></div>

          <p style="color:var(--navy-soft);"><?php echo nl2br(e($product['description'])); ?></p>

          <div class="detail-section" style="margin-top:16px;">
            <h3><i data-lucide="sparkles"></i> Fitur</h3>
            <ul class="feature-list">
              <li><i data-lucide="check"></i> Desain modern &amp; elegan</li>
              <li><i data-lucide="check"></i> Mudah dikustomisasi</li>
              <li><i data-lucide="check"></i> Responsive &amp; rapi</li>
            </ul>
          </div>

          <table class="spec-list">
            <tr><td>Kategori</td><td><?php echo e($product['category']); ?></td></tr>
            <tr><td>Format file</td><td>ZIP (<?php echo e($product['file']); ?>)</td></tr>
            <tr><td>Kompatibilitas</td><td>Browser modern &amp; perangkat lunak desain</td></tr>
            <tr><td>Lisensi</td><td><?php echo e($product['license']); ?></td></tr>
          </table>

          <a href="checkout.php?id=<?php echo (int)$product['id']; ?>" class="btn btn-primary btn-block">
            <i data-lucide="shopping-cart"></i> Beli Sekarang
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= PRODUK TERKAIT ================= -->
  <?php if ($related): ?>
  <section class="section" style="padding-top:0;">
    <div class="container">
      <div class="section-head-left reveal">
        <span class="section-tag">Terkait</span>
        <h2 class="section-title">Produk <span>Lainnya</span></h2>
      </div>
      <div class="store-grid">
        <?php foreach ($related as $pr): ?>
          <article class="product-card reveal">
            <div class="product-thumb" style="background:<?php echo thumbGradient($pr['image'] ?? 'web'); ?>;">
              <i data-lucide="<?php echo thumbIcon($pr['image'] ?? 'web'); ?>"></i>
            </div>
            <div class="product-body">
              <span class="chip"><?php echo e($pr['category']); ?></span>
              <h3><?php echo e($pr['title']); ?></h3>
              <div class="product-price"><?php echo rupiah($pr['price']); ?></div>
              <a href="produk-detail.php?id=<?php echo (int)$pr['id']; ?>" class="btn btn-primary btn-block">Lihat Produk</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

<?php
include __DIR__ . '/includes/footer.php';