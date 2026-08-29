<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>404 | SAM Developer</title>
  <link rel="icon" href="favicon.svg" type="image/svg+xml" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest" defer></script>
  <link rel="canonical" href="<?php echo e((((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'])); ?>" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: "Inter", sans-serif; background: linear-gradient(135deg, #dff6ff, #8ed8ff, #ffffff); min-height: 100vh; display: grid; place-items: center; }
    .wrap { text-align: center; }
    .code { font-family: "Poppins", sans-serif; font-size: 8rem; font-weight: 800; color: #0284c7; margin-bottom: 8px; }
    .wrap h1 { font-size: 1.6rem; color: #0b2447; margin-bottom: 12px; }
    .wrap p { color: #19376d; font-size: 1rem; margin-bottom: 28px; }
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: linear-gradient(135deg, #38bdf8, #0284c7); color: #fff; border-radius: 999px; text-decoration: none; font-weight: 600; transition: transform .2s; }
    .btn:hover { transform: translateY(-2px); }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="code">404</div>
    <h1>Halaman Tidak Ditemukan</h1>
    <p>Maaf, halaman yang kamu cari tidak tersedia atau sudah dipindah.</p>
    <a href="index.php" class="btn"><i data-lucide="home" style="width:18px;height:18px;"></i> Kembali ke Beranda</a>
  </div>
  <script>if(window.lucide){window.lucide.createIcons();}</script>
</body>
</html>