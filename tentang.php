<?php
$pageTitle = 'Tentang | SAM Developer';
$pageDesc  = 'Tentang SAM Developer - Personal digital brand fokus pada web development, desain digital, dan solusi teknologi modern.';
$activeNav = 'tentang';
include __DIR__ . '/includes/header.php';
?>
<?php render_flashes(); ?>

  <!-- ================= HERO ABOUT ================= -->
  <section class="page-hero" id="tentang">
    <div class="hero-bg" aria-hidden="true">
      <div class="blob blob-1"></div>
      <div class="blob blob-2"></div>
      <span class="grid-fade"></span>
    </div>

    <div class="page-hero-container container">
      <div class="page-hero-content reveal">
        <span class="section-tag">Tentang</span>
        <h1 class="page-hero-title">Tentang <span>SAM Developer</span></h1>
        <p class="page-hero-sub">Building ideas into digital experiences.</p>
        <p class="page-hero-desc">
          SAM Developer adalah personal digital brand yang berfokus pada
          pengembangan website, desain digital, dan solusi teknologi modern.
        </p>
      </div>

      <div class="page-hero-visual reveal" aria-hidden="true">
        <div class="orb"></div>
        <div class="glass-card gc-1">
          <i data-lucide="code-2"></i>
          <div><strong>Web</strong><span>Modern &amp; Responsive</span></div>
        </div>
        <div class="glass-card gc-2">
          <i data-lucide="palette"></i>
          <div><strong>Design</strong><span>Clean &amp; Elegant</span></div>
        </div>
        <div class="code-chip chip-1">const sam = { passion: true };</div>
        <div class="code-chip chip-2">{"solve": "yes"}</div>
        <span class="shape shape-1"></span>
        <span class="shape shape-2"></span>
        <span class="shape shape-3"></span>
        <span class="dot dot-1"></span>
        <span class="dot dot-2"></span>
        <span class="dot dot-3"></span>
      </div>
    </div>
  </section>

  <!-- ================= PROFIL ================= -->
  <section class="section" id="profil">
    <div class="container profile-grid">
      <div class="profile-visual reveal">
        <div class="profile-frame">
          <div class="profile-placeholder">
            <i data-lucide="user-round"></i>
            <span>Foto Anda</span>
            <small>Ganti dengan foto di sini</small>
          </div>
        </div>
        <span class="about-badge profile-badge badge-1">Developer</span>
      </div>

      <div class="profile-text reveal">
        <span class="section-tag">Siapa Saya?</span>
        <h2 class="section-title">Kenalan dengan <span>SAM Developer</span></h2>
        <p class="profile-para">
          Saya adalah seorang developer yang memiliki ketertarikan pada
          teknologi, pengembangan website, desain digital, dan jaringan komputer.
        </p>
        <p class="profile-para">
          SAM Developer dibangun sebagai ruang untuk mengembangkan karya,
          memberikan layanan digital, dan terus belajar melalui berbagai project.
        </p>
        <div class="about-points">
          <div class="point"><i data-lucide="check-circle-2"></i><span>Pengembangan website modern &amp; responsive</span></div>
          <div class="point"><i data-lucide="check-circle-2"></i><span>Desain digital yang clean dan profesional</span></div>
          <div class="point"><i data-lucide="check-circle-2"></i><span>Solusi teknologi yang jelas dan terukur</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FOKUS ================= -->
  <section class="section" id="fokus">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Fokus</span>
        <h2 class="section-title">Fokus <span>SAM Developer</span></h2>
      </div>
      <div class="focus-grid">
        <article class="focus-card reveal"><div class="focus-icon"><i data-lucide="globe"></i></div><h3>Web Development</h3><p>Membangun website yang modern, responsive, dan mudah digunakan.</p></article>
        <article class="focus-card reveal"><div class="focus-icon"><i data-lucide="palette"></i></div><h3>Digital Design</h3><p>Membuat kebutuhan visual digital yang clean dan profesional.</p></article>
        <article class="focus-card reveal"><div class="focus-icon"><i data-lucide="cpu"></i></div><h3>Technology Solutions</h3><p>Mengembangkan solusi teknologi sesuai kebutuhan pengguna.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= SKILLS ================= -->
  <section class="section about-alt" id="skills">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Skills</span>
        <h2 class="section-title">Skills &amp; <span>Technologies</span></h2>
        <p>Kemampuan dan bidang yang terus dipelajari dan dikembangkan.</p>
      </div>
      <div class="skills-grid">
        <div class="skill-item reveal"><div class="skill-icon"><i data-lucide="file-code"></i></div><div class="skill-info"><h4>HTML</h4><p>Struktur dasar halaman dan konten web.</p></div></div>
        <div class="skill-item reveal"><div class="skill-icon"><i data-lucide="palette"></i></div><div class="skill-info"><h4>CSS</h4><p>Styling, layout, dan tampilan yang responsif.</p></div></div>
        <div class="skill-item reveal"><div class="skill-icon"><i data-lucide="code-2"></i></div><div class="skill-info"><h4>JavaScript</h4><p>Interaksi dan fungsi dinamis pada website.</p></div></div>
        <div class="skill-item reveal"><div class="skill-icon"><i data-lucide="server"></i></div><div class="skill-info"><h4>PHP</h4><p>Pengembangan backend dan logika server.</p></div></div>
        <div class="skill-item reveal"><div class="skill-icon"><i data-lucide="database"></i></div><div class="skill-info"><h4>MySQL</h4><p>Pengelolaan dan penyimpanan data.</p></div></div>
        <div class="skill-item reveal"><div class="skill-icon"><i data-lucide="layout"></i></div><div class="skill-info"><h4>UI/UX</h4><p>Perancangan antarmuka yang nyaman digunakan.</p></div></div>
        <div class="skill-item reveal"><div class="skill-icon"><i data-lucide="network"></i></div><div class="skill-info"><h4>Networking</h4><p>Pemahaman konsep dan konfigurasi jaringan.</p></div></div>
      </div>
    </div>
  </section>

  <!-- ================= TOOLS ================= -->
  <section class="section" id="tools">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Stack</span>
        <h2 class="section-title">Tools &amp; <span>Technologies</span></h2>
      </div>
      <div class="tools-grid">
        <div class="tool-card reveal"><div class="tool-icon"><i data-lucide="file-code"></i></div><h4>HTML5</h4><p>Struktur dan semantik halaman web.</p></div>
        <div class="tool-card reveal"><div class="tool-icon"><i data-lucide="palette"></i></div><h4>CSS3</h4><p>Desain dan layout modern yang responsif.</p></div>
        <div class="tool-card reveal"><div class="tool-icon"><i data-lucide="code-2"></i></div><h4>JavaScript</h4><p>Interaktivitas dan logika di sisi client.</p></div>
        <div class="tool-card reveal"><div class="tool-icon"><i data-lucide="server"></i></div><h4>PHP</h4><p>Logika dan pemrosesan di sisi server.</p></div>
        <div class="tool-card reveal"><div class="tool-icon"><i data-lucide="database"></i></div><h4>MySQL</h4><p>Pengelolaan basis data yang terstruktur.</p></div>
        <div class="tool-card reveal"><div class="tool-icon"><i data-lucide="network"></i></div><h4>Networking</h4><p>Bidang teknologi jaringan dan konektivitas.</p></div>
      </div>
    </div>
  </section>

  <!-- ================= JOURNEY ================= -->
  <section class="section about-alt" id="journey">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Journey</span>
        <h2 class="section-title">My <span>Journey</span></h2>
      </div>
      <div class="timeline">
        <div class="timeline-item reveal"><span class="timeline-dot"></span><div class="timeline-card"><h3>Learning</h3><p>Mulai mempelajari teknologi dan dasar pengembangan website.</p></div></div>
        <div class="timeline-item reveal"><span class="timeline-dot"></span><div class="timeline-card"><h3>Building</h3><p>Mulai membuat berbagai project digital.</p></div></div>
        <div class="timeline-item reveal"><span class="timeline-dot"></span><div class="timeline-card"><h3>Exploring</h3><p>Mengeksplorasi web development, desain, dan networking.</p></div></div>
        <div class="timeline-item reveal"><span class="timeline-dot"></span><div class="timeline-card"><h3>Growing</h3><p>Terus mengembangkan skill melalui project dan pengalaman baru.</p></div></div>
      </div>
    </div>
  </section>

  <!-- ================= PRINSIP ================= -->
  <section class="section" id="prinsip">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-tag">Prinsip</span>
        <h2 class="section-title">Prinsip <span>Saya</span></h2>
      </div>
      <div class="principles-grid">
        <article class="principle-card reveal"><div class="principle-icon"><i data-lucide="lightbulb"></i></div><h3>Simple</h3><p>Membuat solusi yang mudah dipahami dan digunakan.</p></article>
        <article class="principle-card reveal"><div class="principle-icon"><i data-lucide="pen-tool"></i></div><h3>Creative</h3><p>Menggabungkan teknologi dengan kreativitas.</p></article>
        <article class="principle-card reveal"><div class="principle-icon"><i data-lucide="shield-check"></i></div><h3>Reliable</h3><p>Mengutamakan hasil yang rapi dan dapat digunakan.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= MINI STATISTICS ================= -->
  <section class="section about-stats-section" id="statistik">
    <div class="container about-stats">
      <div class="stat-card reveal"><span class="stat-number" data-target="10" data-suffix="+">0+</span><span class="stat-label">Projects</span></div>
      <div class="stat-card reveal"><span class="stat-number" data-target="6" data-suffix="+">0+</span><span class="stat-label">Services</span></div>
      <div class="stat-card reveal"><span class="stat-number" data-target="7" data-suffix="+">0+</span><span class="stat-label">Technologies</span></div>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="cta section" id="kontak-cta">
    <div class="cta-card reveal">
      <div class="cta-glow" aria-hidden="true"></div>
      <h2>Punya Ide atau Project?</h2>
      <p>Jika kamu memiliki ide atau membutuhkan solusi digital, mari kita wujudkan bersama.</p>
      <div class="cta-actions">
        <a href="project.php" class="btn btn-light">Lihat Project</a>
        <a href="pesan.php" class="btn btn-ghost-light">Pesan Jasa</a>
      </div>
    </div>
  </section>
<?php
include __DIR__ . '/includes/footer.php';