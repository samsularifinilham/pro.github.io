<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Pesan Jasa | SAM Developer';
$pageDesc  = 'Kirim permintaan jasa kepada SAM Developer.';
$activeNav = 'jasa';

$services = fetch_all('SELECT title FROM services ORDER BY id ASC');
$serviceOptions = array_column($services, 'title');
$preset = trim((string)($_GET['service'] ?? ''));
if ($preset !== '' && !in_array($preset, $serviceOptions, true)) {
    $preset = '';
}

$errors = [];
$old = [
    'name' => $_POST['name'] ?? '',
    'email' => $_POST['email'] ?? '',
    'whatsapp' => $_POST['whatsapp'] ?? '',
    'service' => $_POST['service'] ?? $preset,
    'budget' => $_POST['budget'] ?? '',
    'deadline' => $_POST['deadline'] ?? '',
    'description' => $_POST['description'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (trim($old['name']) === '') $errors[] = 'Nama harus diisi.';
    if (!is_valid_email($old['email'])) $errors[] = 'Email tidak valid.';
    if (trim($old['whatsapp']) === '') $errors[] = 'Nomor WhatsApp harus diisi.';
    if (trim($old['service']) === '') $errors[] = 'Jenis jasa harus dipilih.';
    if (trim($old['description']) === '') $errors[] = 'Deskripsi kebutuhan harus diisi.';

    if (!$errors) {
        $orderId = 'SAM-' . strtoupper(date('Ymd')) . '-' . strtoupper(bin2hex(random_bytes(3)));
        try {
            insert_row('orders', [
                'order_id' => $orderId,
                'name' => trim($old['name']),
                'email' => trim($old['email']),
                'whatsapp' => trim($old['whatsapp']),
                'service' => trim($old['service']),
                'product_id' => null,
                'budget' => trim($old['budget']),
                'deadline' => trim($old['deadline']),
                'description' => trim($old['description']),
                'total' => 0,
                'status' => 'Menunggu Konfirmasi',
            ]);
            $_SESSION['order_success'] = ['order_id' => $orderId, 'status' => 'Menunggu Konfirmasi'];
            redirect('pesan.php?done=1');
        } catch (PDOException $e) {
            $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
}

include __DIR__ . '/includes/header.php';

// Tampilkan hasil sukses (dari session setelah POST berhasil).
if (isset($_GET['done']) && !empty($_SESSION['order_success'])) {
    $done = $_SESSION['order_success'];
    unset($_SESSION['order_success']);
?>
  <section class="section">
    <div class="container">
      <div class="form-card order-success reveal">
        <div class="success-icon"><i data-lucide="check-circle"></i></div>
        <h1>Permintaan Berhasil Dikirim</h1>
        <p>Terima kasih. Permintaan kamu sudah diterima oleh SAM Developer.</p>
        <div class="order-id-box">Order ID: <?php echo e($done['order_id']); ?></div>
        <div class="detail-meta" style="justify-content:center;">
          <span class="status-badge status-soon"><i data-lucide="clock"></i> Status: <?php echo e($done['status']); ?></span>
        </div>
        <a href="index.php" class="btn btn-primary" style="margin-top:18px;">Kembali ke Beranda</a>
      </div>
    </div>
  </section>
<?php
    include __DIR__ . '/includes/footer.php';
    exit;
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
        <span>Pesan Website</span>
      </div>
      <span class="section-tag">Pemesanan</span>
      <h1 class="inner-hero-title">Pesan <span>Jasa</span></h1>
      <p class="inner-hero-desc">Lengkapi formulir di bawah. SAM Developer akan menghubungi kamu untuk konfirmasi.</p>
    </div>
  </section>

  <!-- ================= FORM ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container" style="max-width:760px;">
      <?php if ($errors): ?>
        <div class="alert alert-error"><i data-lucide="alert-circle"></i><span><?php echo e(implode(' ', $errors)); ?></span></div>
      <?php endif; ?>

      <form class="form-card reveal" method="post" action="pesan.php" novalidate>
        <?php echo csrf_field(); ?>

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

        <div class="form-row">
          <div class="form-group">
            <label for="whatsapp">Nomor WhatsApp</label>
            <input class="form-control" type="text" id="whatsapp" name="whatsapp" value="<?php echo e($old['whatsapp']); ?>" placeholder="08xxxxxxxxxx" required />
          </div>
          <div class="form-group">
            <label for="service">Jenis Jasa</label>
            <select class="form-control" id="service" name="service">
              <option value="">-- Pilih Jasa --</option>
              <?php foreach ($serviceOptions as $sv): ?>
                <option value="<?php echo e($sv); ?>" <?php echo $old['service'] === $sv ? 'selected' : ''; ?>><?php echo e($sv); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="budget">Budget (opsional)</label>
            <input class="form-control" type="text" id="budget" name="budget" value="<?php echo e($old['budget']); ?>" placeholder="Contoh: Rp 500.000" />
          </div>
          <div class="form-group">
            <label for="deadline">Deadline (opsional)</label>
            <input class="form-control" type="text" id="deadline" name="deadline" value="<?php echo e($old['deadline']); ?>" placeholder="Contoh: 2 minggu" />
          </div>
        </div>

        <div class="form-group">
          <label for="description">Deskripsi Kebutuhan</label>
          <textarea class="form-control" id="description" name="description" required placeholder="Jelaskan kebutuhan project kamu..."><?php echo e($old['description']); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block"><i data-lucide="send"></i> Kirim Permintaan</button>
      </form>
    </div>
  </section>
<?php
include __DIR__ . '/includes/footer.php';