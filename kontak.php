<?php
$pageTitle = 'Kontak | SAM Developer';
$pageDesc  = 'Hubungi SAM Developer untuk konsultasi dan kerja sama.';
$activeNav = 'kontak';
include __DIR__ . '/includes/header.php';

$errors = [];
$old = ['name' => $_POST['name'] ?? '', 'email' => $_POST['email'] ?? '', 'message' => $_POST['message'] ?? ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (trim($old['name']) === '') $errors[] = 'Nama harus diisi.';
    if (!is_valid_email($old['email'])) $errors[] = 'Email tidak valid.';
    if (trim($old['message']) === '') $errors[] = 'Pesan harus diisi.';

    if (!$errors) {
        try {
            insert_row('messages', [
                'name' => trim($old['name']),
                'email' => trim($old['email']),
                'message' => trim($old['message']),
                'is_read' => 0,
            ]);
            set_flash('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi SAM Developer!');
            $old = ['name' => '', 'email' => '', 'message' => ''];
        } catch (PDOException $e) {
            $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
}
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
        <span>Kontak</span>
      </div>
      <span class="section-tag">Kontak</span>
      <h1 class="inner-hero-title">Mari Bangun <span>Sesuatu Bersama</span></h1>
      <p class="inner-hero-desc">Punya ide atau butuh bantuan digital? Jangan ragu untuk menghubungi SAM Developer.</p>
    </div>
  </section>

  <!-- ================= KONTAK ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container">
      <div class="contact-grid">
        <div class="reveal">
          <?php if ($errors): ?>
            <div class="alert alert-error"><i data-lucide="alert-circle"></i><span><?php echo e(implode(' ', $errors)); ?></span></div>
          <?php endif; ?>

          <div class="contact-cards">
            <!-- WhatsApp -->
            <a class="contact-card" href="https://wa.me/qr/BDOCOWQPOV27B1" target="_blank" rel="noopener">
              <div class="contact-card-top">
                <div class="contact-icon wa">
                  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </div>
                <div class="contact-meta">
                  <span class="contact-label">WhatsApp</span>
                  <span class="contact-value">+62 858-1189-2458</span>
                </div>
              </div>
              <span class="btn btn-primary btn-contact">Chat via WhatsApp <i data-lucide="arrow-up-right"></i></span>
            </a>

            <!-- Instagram -->
            <a class="contact-card" href="https://www.instagram.com/s4moel_el?igsi=MTdnaTJybXhnaGI2cA==" target="_blank" rel="noopener">
              <div class="contact-card-top">
                <div class="contact-icon"><i data-lucide="instagram"></i></div>
                <div class="contact-meta">
                  <span class="contact-label">Instagram</span>
                  <span class="contact-value">@s4moel_el</span>
                </div>
              </div>
              <span class="btn btn-primary btn-contact">Kunjungi Instagram <i data-lucide="arrow-up-right"></i></span>
            </a>

            <!-- Email -->
            <a class="contact-card" href="mailto:samsullxxzzz@gmail.com">
              <div class="contact-card-top">
                <div class="contact-icon"><i data-lucide="mail"></i></div>
                <div class="contact-meta">
                  <span class="contact-label">Email</span>
                  <span class="contact-value">samsullxxzzz@gmail.com</span>
                </div>
              </div>
              <span class="btn btn-ghost btn-contact">Kirim Email <i data-lucide="arrow-up-right"></i></span>
            </a>
          </div>
        </div>

        <form class="form-card reveal" method="post" action="kontak.php" novalidate>
          <?php echo csrf_field(); ?>
          <h3 style="font-weight:700;color:var(--navy);margin-bottom:18px;">Kirim Pesan</h3>

          <div class="form-row">
            <div class="form-group">
              <label for="name">Nama</label>
              <input class="form-control" type="text" id="name" name="name" value="<?php echo e($old['name']); ?>" placeholder="Nama lengkap" required />
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input class="form-control" type="email" id="email" name="email" value="<?php echo e($old['email']); ?>" placeholder="email@contoh.com" required />
            </div>
          </div>

          <div class="form-group">
            <label for="message">Pesan</label>
            <textarea class="form-control" id="message" name="message" required placeholder="Tulis pesanmu di sini..."><?php echo e($old['message']); ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary"><i data-lucide="send"></i> Kirim Pesan</button>
        </form>
      </div>
    </div>
  </section>

<?php
include __DIR__ . '/includes/footer.php';