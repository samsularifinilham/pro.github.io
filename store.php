<?php
$pageTitle = 'Digital Store | SAM Developer';
$pageDesc  = 'Template digital siap digunakan dari SAM Developer.';
$activeNav = 'store';
include __DIR__ . '/includes/header.php';

$products = fetch_all('SELECT * FROM products ORDER BY created_at DESC');
$filterCats = array_merge(['Semua'], getProductCategories());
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
        <span>Store</span>
      </div>
      <span class="section-tag">Digital Store</span>
      <h1 class="inner-hero-title">Digital <span>Store</span></h1>
      <p class="inner-hero-desc">Mini marketplace template digital siap pakai untuk berbagai kebutuhan.</p>
    </div>
  </section>

  <!-- ================= PRODUK ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container">
      <div class="toolbar reveal">
        <div class="search-box">
          <i data-lucide="search"></i>
          <input class="form-control" type="text" data-search placeholder="Cari produk..." />
        </div>
        <select class="form-control" data-sort style="max-width:210px;">
          <option value="asc">Harga: Terendah</option>
          <option value="desc">Harga: Tertinggi</option>
        </select>
      </div>

      <div class="filter-bar" data-store-filter>
        <?php foreach ($filterCats as $i => $cat): ?>
          <button type="button" class="filter-btn<?php echo $i === 0 ? ' active' : ''; ?>" data-filter="<?php echo $i === 0 ? 'all' : e($cat); ?>">
            <?php echo e($cat); ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="store-grid" data-store-grid>
        <?php foreach ($products as $pr): ?>
          <article class="product-card reveal"
                   data-name="<?php echo e(strtolower($pr['title'])); ?>"
                   data-category="<?php echo e($pr['category']); ?>"
                   data-price="<?php echo (float)$pr['price']; ?>">
            <div class="product-thumb" style="background:<?php echo thumbGradient($pr['image'] ?? 'web'); ?>;">
              <i data-lucide="<?php echo thumbIcon($pr['image'] ?? 'web'); ?>"></i>
            </div>
            <div class="product-body">
              <span class="chip"><?php echo e($pr['category']); ?></span>
              <h3><?php echo e($pr['title']); ?></h3>
              <div class="product-meta">
                <span><i data-lucide="folder"></i> <?php echo e($pr['category']); ?></span>
                <span class="rating"><i data-lucide="star"></i> <?php echo e($pr['rating']); ?></span>
              </div>
              <div class="product-price"><?php echo rupiah($pr['price']); ?></div>
              <a href="produk-detail.php?id=<?php echo (int)$pr['id']; ?>" class="btn btn-primary btn-block">Lihat Produk</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if (!$products): ?>
        <div class="empty-state"><i data-lucide="shopping-bag"></i><p>Belum ada produk.</p></div>
      <?php endif; ?>
    </div>
  </section>

<?php
include __DIR__ . '/includes/footer.php';