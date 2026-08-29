<?php
$pageTitle = 'Jasa | SAM Developer';
$pageDesc  = 'Layanan pengembangan website dan desain digital oleh SAM Developer.';
$activeNav = 'jasa';
include __DIR__ . '/includes/header.php';

$services = fetch_all('SELECT * FROM services ORDER BY id ASC');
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
        <span>Jasa</span>
      </div>
      <span class="section-tag">Layanan</span>
      <h1 class="inner-hero-title">Jasa <span>SAM Developer</span></h1>
      <p class="inner-hero-desc">Layanan pengembangan website dan desain digital yang profesional, modern, dan responsif.</p>
    </div>
  </section>

  <!-- ================= GRID JASA ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container">
      <div class="services-grid">
        <?php foreach ($services as $s):
              $features = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$s['features'])));
        ?>
          <article class="service-card reveal">
            <div class="service-icon"><i data-lucide="<?php echo thumbIcon($s['image'] ?? 'web'); ?>"></i></div>
            <h3><?php echo e($s['title']); ?></h3>
            <p><?php echo e(excerpt($s['description'], 80)); ?></p>
            <div class="detail-section" style="text-align:left;margin-bottom:14px;">
              <ul class="include-list">
                <?php foreach (array_slice($features, 0, 3) as $f): ?>
                  <li style="font-size:.86rem;"><i data-lucide="check"></i> <?php echo e($f); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <span class="price">Mulai dari <?php echo rupiah($s['price']); ?></span>
            <div class="tech-label">Estimasi: <?php echo e($s['duration']); ?></div>
            <div class="btn-group" style="margin-top:14px;">
              <a href="jasa-detail.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-outline">Lihat Detail</a>
              <a href="pesan.php?service=<?php echo urlencode($s['title']); ?>" class="btn btn-primary">Pesan Jasa</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if (!$services): ?>
        <div class="empty-state"><i data-lucide="layers"></i><p>Belum ada layanan.</p></div>
      <?php endif; ?>
    </div>
  </section>

<?php
include __DIR__ . '/includes/footer.php';