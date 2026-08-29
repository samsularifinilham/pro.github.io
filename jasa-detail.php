<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Detail Jasa | SAM Developer';
$pageDesc  = 'Detail layanan SAM Developer.';
$activeNav = 'jasa';

$serviceId = (int)($_GET['id'] ?? 0);
$service = fetch_one('SELECT * FROM services WHERE id = ?', [$serviceId]);

if (!$service) {
    set_flash('error', 'Jasa tidak ditemukan.');
    redirect('jasa.php');
}
$features = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$service['features'])));
$process = [
    'Konsultasi', 'Analisis kebutuhan', 'Desain', 'Development',
    'Testing', 'Revisi', 'Selesai',
];
$includes = ['Responsive', 'Mobile Friendly', 'Modern UI', 'Basic SEO', 'Support'];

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
        <a href="jasa.php">Jasa</a>
        <i data-lucide="chevron-right"></i>
        <span>Detail</span>
      </div>
      <span class="section-tag">Layanan</span>
      <h1 class="inner-hero-title"><?php echo e($service['title']); ?></h1>
      <p class="inner-hero-desc"><?php echo e(excerpt($service['description'], 130)); ?></p>
    </div>
  </section>

  <!-- ================= INFO JASA ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container">
      <div class="jasa-detail-top">
        <div class="jasa-visual reveal" style="background:<?php echo thumbGradient($service['image'] ?? 'web'); ?>;">
          <i data-lucide="<?php echo thumbIcon($service['image'] ?? 'web'); ?>"></i>
        </div>

        <div class="prod-info-card reveal">
          <h2 style="font-size:1.5rem;font-weight:700;color:var(--navy);"><?php echo e($service['title']); ?></h2>
          <p style="color:var(--navy-soft);margin-top:10px;"><?php echo nl2br(e($service['description'])); ?></p>

          <div class="detail-section" style="margin-top:20px;">
            <h3><i data-lucide="gift"></i> Yang Didapat</h3>
            <ul class="include-list">
              <?php foreach (array_merge($includes, ['Konsultasi & revisi']) as $inc): ?>
                <li><i data-lucide="check-circle-2"></i> <?php echo e($inc); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="prod-price-big"><?php echo rupiah($service['price']); ?></div>
          <div class="detail-meta">
            <span><i data-lucide="clock"></i> Estimasi: <?php echo e($service['duration']); ?></span>
          </div>

          <a href="pesan.php?service=<?php echo urlencode($service['title']); ?>" class="btn btn-primary btn-block">
            <i data-lucide="send"></i> Pesan Jasa Ini
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= PROSES ================= -->
  <section class="section" style="padding-top:0;">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Proses</span>
        <h2 class="section-title">Alur <span>Pengerjaan</span></h2>
      </div>
      <div class="process-steps">
        <?php foreach ($process as $step): ?>
          <div class="step reveal"><span><?php echo e($step); ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= ESTIMASI & HARGA ================= -->
  <section class="section" style="padding-top:0;">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Estimasi</span>
        <h2 class="section-title">Estimasi &amp; <span>Harga</span></h2>
      </div>
      <div class="estimate-box">
        <div class="estimate-card reveal">
          <h4>Estimasi Waktu</h4>
          <strong><?php echo e($service['duration']); ?></strong>
        </div>
        <div class="estimate-card reveal">
          <h4>Harga Mulai Dari</h4>
          <strong><?php echo rupiah($service['price']); ?></strong>
        </div>
      </div>
      <div class="section-head reveal" style="margin-top:36px;margin-bottom:0;">
        <a href="pesan.php?service=<?php echo urlencode($service['title']); ?>" class="btn btn-primary">
          <i data-lucide="send"></i> Pesan Jasa Ini
        </a>
      </div>
    </div>
  </section>

<?php
include __DIR__ . '/includes/footer.php';