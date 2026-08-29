<?php
$pageTitle = 'SAM Developer | Build. Design. Solve.';
$pageDesc  = 'Build. Design. Solve. Solusi digital modern untuk membantu mengubah ide menjadi karya nyata.';
$activeNav = 'beranda';
include __DIR__ . '/includes/header.php';

// Data untuk section preview (dari database)
$featuredProjects = fetch_all('SELECT * FROM projects ORDER BY created_at DESC LIMIT 3');
$featuredServices = fetch_all('SELECT * FROM services ORDER BY id ASC LIMIT 6');
$featuredProducts = fetch_all('SELECT * FROM products ORDER BY created_at DESC LIMIT 4');
?>
<?php render_flashes(); ?>

  <!-- ================= HERO ================= -->
  <section class="hero" id="beranda">
    <div class="hero-bg" aria-hidden="true">
      <div class="blob blob-1"></div>
      <div class="blob blob-2"></div>
      <span class="grid-fade"></span>
    </div>

    <div class="hero-container">
      <div class="hero-content reveal">
        <span class="hero-badge">Personal Digital Brand</span>
        <h1 class="hero-title">SAM <span>Developer</span></h1>
        <p class="hero-tagline">Build. Design. Solve.</p>
        <p class="hero-desc">Solusi digital modern untuk membantu mengubah ide menjadi karya nyata.</p>
        <div class="hero-actions">
          <a href="project.php" class="btn btn-primary">Lihat Project</a>
          <a href="pesan.php" class="btn btn-ghost">Pesan Jasa</a>
        </div>
      </div>

      <div class="hero-visual reveal" aria-hidden="true">
        <div class="orb"></div>
        <div class="glass-card gc-1">
          <i data-lucide="code-2"></i>
          <div><strong>Clean Code</strong><span>Modern &amp; Modular</span></div>
        </div>
        <div class="glass-card gc-2">
          <i data-lucide="layers"></i>
          <div><strong>Design System</strong><span>Elegant UI</span></div>
        </div>
        <div class="glass-card gc-3">
          <i data-lucide="rocket"></i>
          <div><strong>Fast Launch</strong><span>Ready to Ship</span></div>
        </div>
        <div class="code-chip chip-1">&lt;/&gt;</div>
        <div class="code-chip chip-2">{"build": true}</div>
        <span class="circuit c-line-1"></span>
        <span class="circuit c-line-2"></span>
        <span class="dot dot-1"></span>
        <span class="dot dot-2"></span>
        <span class="dot dot-3"></span>
      </div>
    </div>
  </section>

  <!-- ================= STATISTIK ================= -->
  <section class="stats" id="statistik">
    <div class="stats-grid">
      <div class="stat-card reveal">
        <span class="stat-number" data-target="10" data-suffix="+">0+</span>
        <span class="stat-label">Project</span>
      </div>
      <div class="stat-card reveal">
        <span class="stat-number" data-target="6" data-suffix="+">0+</span>
        <span class="stat-label">Services</span>
      </div>
      <div class="stat-card reveal">
        <span class="stat-number" data-target="7" data-suffix="+">0+</span>
        <span class="stat-label">Technology</span>
      </div>
      <div class="stat-card reveal">
        <span class="stat-number" data-target="100" data-suffix="%">0%</span>
        <span class="stat-label">Commitment</span>
      </div>
    </div>
  </section>

  <!-- ================= TENTANG ================= -->
  <section class="about section" id="tentang">
    <div class="container about-grid">
      <div class="about-text reveal">
        <span class="section-tag">Tentang</span>
        <h2 class="section-title">Tentang <span>SAM Developer</span></h2>
        <p class="about-desc">
          SAM Developer adalah personal digital brand yang berfokus pada
          pengembangan website, desain digital, dan solusi teknologi modern.
        </p>
        <div class="about-points">
          <div class="point"><i data-lucide="check-circle-2"></i><span>Pengembangan web yang modern &amp; responsif</span></div>
          <div class="point"><i data-lucide="check-circle-2"></i><span>Desain digital yang elegan dan fungsional</span></div>
          <div class="point"><i data-lucide="check-circle-2"></i><span>Solusi teknologi yang jelas dan terukur</span></div>
        </div>
        <a href="tentang.php" class="btn btn-primary">Selengkapnya</a>
      </div>

      <div class="about-visual reveal" aria-hidden="true">
        <div class="tech-card">
          <div class="tech-card-head">
            <span class="dots"><i></i><i></i><i></i></span>
            <span>portfolio.ts</span>
          </div>
          <div class="tech-code">
            <span class="tk-key">const</span> sam <span class="tk-op">=</span> {<br />
            &nbsp;&nbsp;role: <span class="tk-str">"Developer"</span>,<br />
            &nbsp;&nbsp;focus: [<span class="tk-str">"Web"</span>, <span class="tk-str">"Design"</span> ],<br />
            &nbsp;&nbsp;solve: <span class="tk-bool">true</span><br />
            };
          </div>
          <div class="tech-card-glint"></div>
        </div>
        <span class="about-badge badge-1">HTML</span>
        <span class="about-badge badge-2">CSS</span>
        <span class="about-badge badge-3">JS</span>
      </div>
    </div>
  </section>

  <!-- ================= PROJECT (dari database) ================= -->
  <section class="project section" id="project">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Project</span>
        <h2 class="section-title">Project <span>Terbaru</span></h2>
        <p>Beberapa karya dan project yang telah dikembangkan.</p>
      </div>

      <div class="cards-grid">
        <?php foreach ($featuredProjects as $p): ?>
          <article class="card reveal">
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

        <?php if (!$featuredProjects): ?>
          <div class="empty-state"><i data-lucide="folder-open"></i><p>Belum ada project.</p></div>
        <?php endif; ?>
      </div>

      <div class="section-head reveal" style="margin-top:42px;margin-bottom:0;">
        <a href="project.php" class="btn btn-primary">Lihat Semua Project</a>
      </div>
    </div>
  </section>

  <!-- ================= JASA (dari database) ================= -->
  <section class="services section" id="jasa">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Jasa</span>
        <h2 class="section-title">Solusi Digital Untuk <span>Kebutuhanmu</span></h2>
        <p>Layanan pengembangan website dan desain digital yang profesional.</p>
      </div>

      <div class="services-grid">
        <?php foreach ($featuredServices as $s): ?>
          <article class="service-card reveal">
            <div class="service-icon"><i data-lucide="<?php echo thumbIcon($s['image'] ?? 'web'); ?>"></i></div>
            <h3><?php echo e($s['title']); ?></h3>
            <p><?php echo e(excerpt($s['description'], 80)); ?></p>
            <span class="price">Mulai dari <?php echo rupiah($s['price']); ?></span>
            <div class="btn-group" style="margin-top:0;">
              <a href="jasa-detail.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-outline">Lihat Detail</a>
              <a href="pesan.php?service=<?php echo urlencode($s['title']); ?>" class="btn btn-primary">Pesan Jasa</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= STORE (dari database) ================= -->
  <section class="store section" id="store">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Store</span>
        <h2 class="section-title">Digital <span>Store</span></h2>
        <p>Template digital siap digunakan untuk berbagai kebutuhan.</p>
      </div>

      <div class="store-grid">
        <?php foreach ($featuredProducts as $pr): ?>
          <article class="product-card reveal">
            <div class="product-thumb" style="background:<?php echo thumbGradient($pr['image'] ?? 'web'); ?>;">
              <i data-lucide="<?php echo thumbIcon($pr['image'] ?? 'web'); ?>"></i>
            </div>
            <div class="product-body">
              <span class="chip"><?php echo e($pr['category']); ?></span>
              <h3><?php echo e($pr['title']); ?></h3>
              <div class="rating"><i data-lucide="star"></i> <?php echo e($pr['rating']); ?></div>
              <div class="product-price"><?php echo rupiah($pr['price']); ?></div>
              <a href="produk-detail.php?id=<?php echo (int)$pr['id']; ?>" class="btn btn-primary btn-block">Lihat Produk</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="section-head reveal" style="margin-top:42px;margin-bottom:0;">
        <a href="store.php" class="btn btn-primary">Kunjungi Store</a>
      </div>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="cta section" id="kontak-cta">
    <div class="cta-card reveal">
      <div class="cta-glow" aria-hidden="true"></div>
      <h2>Punya Ide Digital?</h2>
      <p>Mari ubah ide kamu menjadi solusi digital yang modern dan profesional.</p>
      <div class="cta-actions">
        <a href="pesan.php" class="btn btn-light">Mulai Project</a>
        <a href="project.php" class="btn btn-ghost-light">Lihat Project</a>
      </div>
    </div>
  </section>

<?php
$pageScripts = '<script>window.addEventListener("load", function(){ if(window.lucide) window.lucide.createIcons(); });</script>';
include __DIR__ . '/includes/footer.php';