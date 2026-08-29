<?php
$pageTitle = 'Project | SAM Developer';
$pageDesc  = 'Kumpulan project yang telah dikembangkan oleh SAM Developer.';
$activeNav = 'project';
include __DIR__ . '/includes/header.php';

$projects = fetch_all('SELECT * FROM projects ORDER BY created_at DESC');
$categories = array_merge(['Semua'], getProjectCategories());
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
        <span>Project</span>
      </div>
      <span class="section-tag">Portfolio</span>
      <h1 class="inner-hero-title">Project <span>SAM Developer</span></h1>
      <p class="inner-hero-desc">Beberapa project yang telah dikembangkan untuk membantu ide menjadi karya nyata.</p>
    </div>
  </section>

  <!-- ================= FILTER + GRID ================= -->
  <section class="section" style="padding-top:32px;">
    <div class="container">
      <div class="filter-bar" data-scope="project">
        <?php foreach ($categories as $i => $cat): ?>
          <button type="button" class="filter-btn<?php echo $i === 0 ? ' active' : ''; ?>" data-filter="<?php echo $i === 0 ? 'all' : e($cat); ?>">
            <?php echo e($cat); ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="cards-grid">
        <?php foreach ($projects as $p): ?>
          <article class="card reveal" data-category="<?php echo e($p['category']); ?>">
            <div class="card-thumb" style="background:<?php echo thumbGradient($p['image'] ?? 'web'); ?>;">
              <span class="thumb-icon"><i data-lucide="<?php echo thumbIcon($p['image'] ?? 'web'); ?>"></i></span>
              <span class="thumb-label"><?php echo e($p['category']); ?></span>
            </div>
            <div class="card-body">
              <span class="chip"><?php echo e($p['category']); ?></span>
              <h3><?php echo e($p['title']); ?></h3>
              <p><?php echo e(excerpt($p['description'], 90)); ?></p>
              <div class="tech-tags">
                <?php foreach (array_filter(array_map('trim', explode(',', (string)($p['technologies'] ?? '')))) as $t): ?>
                  <span><?php echo e($t); ?></span>
                <?php endforeach; ?>
              </div>
              <a href="project-detail.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-outline">Lihat Detail</a>
            </div>
          </article>
        <?php endforeach; ?>

        <?php if (!$projects): ?>
          <div class="empty-state" style="grid-column:1/-1;"><i data-lucide="folder-open"></i><p>Belum ada project.</p></div>
        <?php endif; ?>
      </div>
    </div>
  </section>

<?php
include __DIR__ . '/includes/footer.php';