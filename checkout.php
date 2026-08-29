<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Checkout | SAM Developer';
$pageDesc  = 'Selesaikan pembelian produk digital SAM Developer.';
$activeNav = 'store';

$productId = (int)($_GET['id'] ?? 0);
$product = fetch_one('SELECT * FROM products WHERE id = ?', [$productId]);

if (!$product) {
    set_flash('error', 'Produk tidak ditemukan.');
    redirect('store.php');
}

$errors = [];
$old = [
    'name' => $_POST['name'] ?? '',
    'email' => $_POST['email'] ?? '',
    'whatsapp' => $_POST['whatsapp'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (trim($old['name']) === '') $errors[] = 'Nama harus diisi.';
    if (!is_valid_email($old['email'])) $errors[] = 'Email tidak valid.';
    if (trim($old['whatsapp']) === '') $errors[] = 'Nomor WhatsApp harus diisi.';

    if (!$errors) {
        $orderId = 'ORD-' . strtoupper(date('Ymd')) . '-' . strtoupper(bin2hex(random_bytes(3)));
        try {
            insert_row('orders', [
                'order_id' => $orderId,
                'name' => trim($old['name']),
                'email' => trim($old['email']),
                'whatsapp' => trim($old['whatsapp']),
                'service' => null,
                'product_id' => (int)$product['id'],
                'budget' => null,
                'deadline' => null,
                'description' => 'Pembelian produk: ' . $product['title'],
                'total' => (float)$product['price'],
                'status' => 'Menunggu Pembayaran',
            ]);
            $_SESSION['checkout_success'] = [
                'order_id' => $orderId,
                'status' => 'Menunggu Pembayaran',
                'name' => trim($old['name']),
                'total' => (float)$product['price'],
            ];
            redirect('checkout.php?id=' . (int)$product['id'] . '&done=1');
        } catch (PDOException $e) {
            $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
}

include __DIR__ . '/includes/header.php';

// Tampilkan hasil order berhasil
if (isset($_GET['done']) && !empty($_SESSION['checkout_success'])) {
    $done = $_SESSION['checkout_success'];
    unset($_SESSION['checkout_success']);
?>
  <section class="section">
    <div class="container">
      <div class="form-card order-success reveal">
        <div class="success-icon"><i data-lucide="check-circle"></i></div>
        <h1>Order Berhasil Dibuat</h1>
        <p>Terima kasih, <?php echo e($done['name']); ?>. Order kamu sudah tercatat sebagai sistem pemesanan.</p>
        <div class="order-id-box">Nomor Order: <?php echo e($done['order_id']); ?></div>
        <div class="detail-meta" style="justify-content:center;">
          <span class="status-badge status-soon"><i data-lucide="clock"></i> Status: <?php echo e($done['status']); ?></span>
        </div>
        <p style="font-size:.9rem;max-width:440px;margin:14px auto 0;">
          Pembayaran belum kami konfirmasi. Order akan diproses setelah pembayaran
          selesai dan dikonfirmasi oleh tim kami.
        </p>
        <a href="store.php" class="btn btn-primary" style="margin-top:18px;">Kembali ke Store</a>
      </div>
    </div>
  </section>
<?php
    include __DIR__ . '/includes/footer.php';
    exit;
}
?>
<?php render_flashes(); ?>

  <!-- ================= CHECKOUT ================= -->
  <section class="section" style="padding-top:36px;">
    <div class="container">
      <div class="checkout-grid">
        <form class="form-card reveal" method="post" action="checkout.php?id=<?php echo (int)$product['id']; ?>" novalidate>
          <?php echo csrf_field(); ?>
          <h3 style="font-weight:700;color:var(--navy);margin-bottom:8px;">Data Pembeli</h3>
          <p style="font-size:.86rem;color:var(--navy-soft);margin-bottom:18px;">Diperlukan untuk memproses dan mengirim produk.</p>

          <?php if ($errors): ?>
            <div class="alert alert-error"><i data-lucide="alert-circle"></i><span><?php echo e(implode(' ', $errors)); ?></span></div>
          <?php endif; ?>

          <div class="form-group">
            <label for="name">Nama</label>
            <input class="form-control" type="text" id="name" name="name" value="<?php echo e($old['name']); ?>" placeholder="Nama lengkap" required />
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input class="form-control" type="email" id="email" name="email" value="<?php echo e($old['email']); ?>" placeholder="email@contoh.com" required />
          </div>
          <div class="form-group">
            <label for="whatsapp">Nomor WhatsApp</label>
            <input class="form-control" type="text" id="whatsapp" name="whatsapp" value="<?php echo e($old['whatsapp']); ?>" placeholder="08xxxxxxxxxx" required />
          </div>

          <button type="submit" class="btn btn-primary btn-block"><i data-lucide="arrow-right"></i> Lanjutkan Pembelian</button>
        </form>

        <div class="summary-card reveal">
          <h4 style="font-weight:700;color:var(--navy);margin-bottom:10px;">Ringkasan Produk</h4>
          <div class="summary-item">
            <div class="summary-thumb" style="background:<?php echo thumbGradient($product['image'] ?? 'web'); ?>;">
              <i data-lucide="<?php echo thumbIcon($product['image'] ?? 'web'); ?>"></i>
            </div>
            <div>
              <strong style="color:var(--navy);"><?php echo e($product['title']); ?></strong>
              <div style="font-size:.82rem;color:var(--navy-soft);"><?php echo e($product['category']); ?></div>
            </div>
          </div>
          <div class="summary-line"><span>Harga Produk</span><span><?php echo rupiah($product['price']); ?></span></div>
          <div class="summary-line"><span>Biaya Lainnya</span><span>Rp 0</span></div>
          <div class="summary-total"><span>Total</span><span><?php echo rupiah($product['price']); ?></span></div>
          <p style="font-size:.78rem;color:var(--navy-soft);margin-top:14px;">
            <i data-lucide="info" style="width:14px;height:14px;vertical-align:-2px;"></i>
            Saat ini checkout berfungsi sebagai sistem order. Pembayaran dikonfirmasi secara manual.
          </p>
        </div>
      </div>
    </div>
  </section>
<?php
include __DIR__ . '/includes/footer.php';