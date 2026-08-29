<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Detail Project | SAM Developer';
$pageDesc  = 'Detail project SAM Developer.';
$activeNav = 'project';

$projectId = (int)($_GET['id'] ?? 0);
$project = fetch_one('SELECT * FROM projects WHERE id = ?', [$projectId]);

if (!$project) {
    set_flash('error', 'Project tidak ditemukan.');
    redirect('project.php');
}
$techList = array_filter(array_map('trim', explode(',', (string)$project['technologies'])));
$others = fetch_all('SELECT * FROM projects WHERE id != ? ORDER BY created_at DESC LIMIT 3', [$project['id']]);
$hasDemo = trim((string)$project['demo_url']) !== '';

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
        <a href="project.php">Project</a>
        <i data-lucide="chevron-right"></i>
        <span>Detail</span>
      </div>
      <span class="section-tag"><?php echo e($project['category']); ?></span>
      <h1 class="inner-hero-title"><?php echo e($project['title']); ?></h1>
      <p class="inner-hero-desc"><?php echo e(excerpt($project['description'], 130)); ?></p>
    </div>
  </section>

  <!-- ================= DETAIL ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container detail-layout">
      <article class="detail-main reveal">
        <div class="detail-thumb" style="background:<?php echo thumbGradient($project['image'] ?? 'web'); ?>;">
          <i data-lucide="<?php echo thumbIcon($project['image'] ?? 'web'); ?>"></i>
        </div>
        <div class="detail-body">
          <div class="detail-meta">
            <span><i data-lucide="tag"></i> <?php echo e($project['category']); ?></span>
            <span><i data-lucide="calendar"></i> <?php echo e(date('d M Y', strtotime($project['created_at']))); ?></span>
          </div>

          <div class="detail-section">
            <h3><i data-lucide="align-left"></i> Deskripsi</h3>
            <p><?php echo nl2br(e($project['description'])); ?></p>
          </div>

          <div class="detail-section">
            <h3><i data-lucide="target"></i> Tujuan Project</h3>
            <p>
              Memberikan solusi digital yang mudah dipahami dan digunakan sesuai
              kebutuhan pengguna, dengan tampilan yang menarik dan responsif.
            </p>
          </div>

          <div class="detail-section">
            <h3><i data-lucide="wrench"></i> Solusi</h3>
            <p>
              Dikembangkan dengan pendekatan yang terstruktur dan user-friendly,
              sehingga mudah dikelola, cepat diakses, dan siap dikembangkan lebih lanjut.
            </p>
          </div>

          <div class="detail-section">
            <h3><i data-lucide="sparkles"></i> Fitur</h3>
            <ul class="feature-list">
              <li><i data-lucide="check"></i> Desain modern &amp; responsif</li>
              <li><i data-lucide="check"></i> Tampilan mudah digunakan dan informatif</li>
              <li><i data-lucide="check"></i> Struktur kode yang rapi dan modular</li>
            </ul>
          </div>

          <div class="detail-section">
            <h3><i data-lucide="cpu"></i> Teknologi</h3>
            <div class="tech-tags">
              <?php foreach ($techList as $t): ?>
                <span><?php echo e($t); ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="detail-section">
            <h3><i data-lucide="images"></i> Galeri Screenshot</h3>
            <div class="tech-label">Contoh tampilan (placeholder tanpa gambar asli).</div>
            <div class="gallery-grid">
              <?php for ($g = 1; $g <= 3; $g++): ?>
                <div class="gallery-item" style="background:<?php echo thumbGradient($project['image'] ?? 'web'); ?>;">
                  <i data-lucide="image"></i>
                </div>
              <?php endfor; ?>
            </div>
          </div>

          <div class="detail-section">
            <h3><i data-lucide="activity"></i> Status Project</h3>
            <?php if ($hasDemo): ?>
              <span class="status-badge status-done"><i data-lucide="check-circle"></i> Demo Tersedia</span>
            <?php else: ?>
              <span class="status-badge status-soon"><i data-lucide="clock"></i> Demo segera tersedia</span>
            <?php endif; ?>
          </div>

          <div class="btn-group">
            <?php if ($hasDemo): ?>
              <a href="<?php echo e($project['demo_url']); ?>" target="_blank" rel="noopener" class="btn btn-primary">
                <i data-lucide="external-link"></i> Live Demo
              </a>
            <?php else: ?>
              <div class="demo-placeholder"><i data-lucide="hourglass"></i><div>Demo segera tersedia</div></div>
            <?php endif; ?>
            <a href="project.php" class="btn btn-outline">Project Lainnya</a>
          </div>
        </div>
      </article>
    </div>
  </section>

<!-- ================= PROJECT LAINNYA ================= -->
  <?php if ($others): ?>
  <section class="section" style="padding-top:0;">
    <div class="container">
      <div class="section-head-left reveal">
        <span class="section-tag">Lainnya</span>
        <h2 class="section-title">Project <span>Lainnya</span></h2>
      </div>
      <div class="cards-grid">
        <?php foreach ($others as $p): ?>
          <article class="card reveal">
            <div class="card-thumb" style="background:<?php echo thumbGradient($p['image'] ?? 'web'); ?>;">
              <span class="thumb-icon"><i data-lucide="<?php echo thumbIcon($p['image'] ?? 'web'); ?>"></i></span>
              <span class="thumb-label"><?php echo e($p['category']); ?></span>
            </div>
            <div class="card-body">
              <span class="chip"><?php echo e($p['category']); ?></span>
              <h3><?php echo e($p['title']); ?></h3>
              <p><?php echo e(excerpt($p['description'], 90)); ?></p>
              <a href="project-detail.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-outline">Lihat Detail</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

<?php
include __DIR__ . '/includes/footer.php';