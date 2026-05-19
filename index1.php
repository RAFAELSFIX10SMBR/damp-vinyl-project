<?php
session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Produk — Disku</title>
  <link rel="stylesheet" href="style.css">
  <script src="jquery-3.7.1.js"></script>
  <style>
    .search-bar {
      display: flex;
      gap: 0.75rem;
      margin-bottom: 2rem;
      align-items: center;
    }
    .search-bar input {
      flex: 1;
      background: var(--dark);
      border: 1px solid var(--groove);
      border-radius: 2px;
      color: var(--cream);
      font-family: var(--font-body);
      font-size: 0.9rem;
      padding: 0.7rem 1rem;
      outline: none;
      transition: border-color 0.25s;
    }
    .search-bar input:focus { border-color: var(--mustard); }
    .search-bar input::placeholder { color: var(--mid-gray); }
    .product-count {
      font-family: var(--font-mono);
      font-size: 0.75rem;
      color: var(--mid-gray);
      letter-spacing: 0.08em;
    }
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: var(--mid-gray);
    }
    .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; opacity: 0.4; }
    .skeleton {
      background: linear-gradient(90deg, var(--dark) 25%, var(--groove) 50%, var(--dark) 75%);
      background-size: 200% 100%;
      animation: shimmer 1.4s infinite;
      border-radius: 2px;
    }
    @keyframes shimmer { to { background-position: -200% 0; } }
  </style>
</head>
<body>

  <header class="site-header">
    <a href="indexmain.html" class="site-logo"><span class="logo-dot"></span>Disku</a>
    <nav class="site-nav">
      <a href="indexmain.html">Beranda</a>
      <a href="tentang.html">Tentang</a>
      <a href="beli.php">Beli</a>
      <a href="admin.php">Admin</a>
      <?php if($user): ?>
        <span style="font-size:0.8rem;color:var(--mustard);padding:0 0.5rem;">&#9679; <?= htmlspecialchars($user['username']) ?></span>
        <a href="indexmain.html" style="color:var(--mid-gray)">Logout</a>
      <?php else: ?>
        <a href="login.php" class="nav-cta">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Page Hero -->
  <div style="background:var(--black);border-bottom:1px solid var(--groove);padding:2.5rem 2rem 2rem">
    <div style="max-width:1100px;margin:0 auto">
      <p class="hero-eyebrow" style="margin-bottom:0.4rem">Koleksi Kami</p>
      <h1 style="font-size:2rem;margin-bottom:0">Katalog Vinyl</h1>
    </div>
  </div>

  <div class="main-wrap">

    <!-- Search + Count -->
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="&#128269;  Cari album atau artis...">
      <span class="product-count" id="countLabel">Memuat...</span>
    </div>

    <!-- Product Grid -->
    <div class="product-grid" id="productGrid">
      <!-- Skeleton placeholders -->
      <?php for($i=0;$i<6;$i++): ?>
      <div style="background:var(--dark);border:1px solid var(--groove);border-radius:2px;overflow:hidden">
        <div class="skeleton" style="aspect-ratio:1;width:100%"></div>
        <div style="padding:1rem">
          <div class="skeleton" style="height:12px;width:60%;margin-bottom:8px"></div>
          <div class="skeleton" style="height:18px;width:85%;margin-bottom:8px"></div>
          <div class="skeleton" style="height:12px;width:45%;margin-bottom:16px"></div>
          <div class="skeleton" style="height:32px;width:100%"></div>
        </div>
      </div>
      <?php endfor; ?>
    </div>

  </div>

  <footer class="site-footer">
    <div class="footer-logo">Disku</div>
    <div class="footer-tagline">Toko Disc Vinyl Terbaik di Indonesia</div>
    <div class="footer-links">
      <a href="indexmain.html">Beranda</a>
      <a href="tentang.html">Tentang Kami</a>
      <a href="beli.php">Beli</a>
      <a href="admin.php">Admin</a>
    </div>
    <p class="footer-copy">&copy; 2025 Disku. Semua hak dilindungi.</p>
  </footer>

  <script>
    var allDisks = [];

    function formatRupiah(n) {
      return 'Rp ' + parseInt(n).toLocaleString('id-ID');
    }

    function renderGrid(disks) {
      var $grid = $('#productGrid');
      $grid.empty();
      if (disks.length === 0) {
        $grid.html('<div class="empty-state" style="grid-column:1/-1"><div class="icon">&#128191;</div><p>Tidak ada produk ditemukan.</p></div>');
        return;
      }
      disks.forEach(function(disk) {
        $grid.append(
          '<div class="product-card">' +
          '<button class="wish-btn" title="Simpan ke wishlist">&#9825;</button>' +
          '<img class="product-card-img" src="' + disk.gambar + '" alt="' + disk.nama + '" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'flex\'">' +
          '<div class="product-card-img-placeholder" style="display:none">&#127925;</div>' +
          '<div class="product-card-body">' +
            '<div class="product-card-id">VINYL #' + disk.id + '</div>' +
            '<div class="product-card-title">' + disk.nama + '</div>' +
            '<div class="product-card-artist">' + disk.artis + '</div>' +
            '<div class="product-card-footer">' +
              '<span class="product-card-price">' + formatRupiah(disk.harga) + '</span>' +
              '<a href="beli.php" class="product-card-btn">Beli</a>' +
            '</div>' +
          '</div>' +
          '</div>'
        );
      });
      $('#countLabel').text(disks.length + ' produk');
    }

    $(document).ready(function() {
      $.ajax({
        url: 'get_disk.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
          allDisks = data;
          renderGrid(allDisks);
        },
        error: function() {
          $('#productGrid').html('<div class="empty-state" style="grid-column:1/-1"><p>Gagal memuat produk.</p></div>');
          $('#countLabel').text('Error');
        }
      });

      $('#searchInput').on('input', function() {
        var q = $(this).val().toLowerCase();
        var filtered = allDisks.filter(function(d) {
          return d.nama.toLowerCase().includes(q) || d.artis.toLowerCase().includes(q);
        });
        renderGrid(filtered);
      });

      // Wishlist toggle
      $(document).on('click', '.wish-btn', function() {
        var $btn = $(this);
        var active = $btn.data('active');
        $btn.data('active', !active);
        $btn.css('color', active ? 'var(--cream)' : '#e07070');
        $btn.html(active ? '&#9825;' : '&#9829;');
      });
    });
  </script>

</body>
</html>
