<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['user'])) {
    header("Location: index1.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Disku</title>
  <link rel="stylesheet" href="style.css">
  <script src="jquery-3.7.1.js"></script>
</head>
<body>

  <header class="site-header">
    <a href="indexmain.html" class="site-logo"><span class="logo-dot"></span>Disku</a>
    <nav class="site-nav">
      <a href="indexmain.html">Beranda</a>
      <a href="signup.php">Sign Up</a>
      <a href="tentang.html">Tentang</a>
      <a href="admin.php">Admin</a>
    </nav>
  </header>

  <div class="main-wrap" style="max-width:520px">

    <div style="text-align:center;margin-bottom:2.5rem">
      <p class="hero-eyebrow" style="margin-bottom:0.5rem">Selamat Datang Kembali</p>
      <h1 style="font-size:2rem">Masuk ke Disku</h1>
      <p style="color:var(--light-gray);font-size:0.875rem;margin-top:0.5rem">Nikmati koleksi vinyl terbaik pilihan kami</p>
    </div>

    <div class="form-card">
      <form id="loginForm">
        <div class="form-group">
          <label class="form-label" for="username">Username</label>
          <input class="form-control" type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" placeholder="email@example.com" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input class="form-control" type="password" id="password" name="password" placeholder="••••••••" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="nohp">No. HP</label>
          <input class="form-control" type="text" id="nohp" name="nohp" placeholder="08xxxxxxxxxx" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="alamat">Alamat</label>
          <input class="form-control" type="text" id="alamat" name="alamat" placeholder="Jl. Contoh No.1, Kota" required>
        </div>

        <div id="errorMsg"></div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:0.5rem">
          Masuk &rarr;
        </button>
      </form>

      <div class="form-divider">atau</div>
      <p style="text-align:center;font-size:0.85rem;color:var(--light-gray)">
        Belum punya akun? <a href="signup.php" style="color:var(--mustard);font-weight:600">Daftar sekarang</a>
      </p>
    </div>

  </div>

  <footer class="site-footer">
    <p class="footer-copy">&copy; 2025 Disku. Semua hak dilindungi.</p>
  </footer>

  <script>
    $(document).ready(function() {
      $("#loginForm").on("submit", function(e) {
        e.preventDefault();
        var $btn = $(this).find("button[type=submit]");
        $btn.text("Memproses...").prop("disabled", true);
        $("#errorMsg").html("");

        $.ajax({
          type: "POST",
          url: "loginuser.php",
          data: $(this).serialize(),
          dataType: "json",
          success: function(r) {
            if (r.success) {
              window.location.href = "index1.php";
            } else {
              $("#errorMsg").html('<div class="alert alert-error">' + r.message + '</div>');
              $btn.text("Masuk →").prop("disabled", false);
            }
          },
          error: function() {
            $("#errorMsg").html('<div class="alert alert-error">Terjadi kesalahan. Coba lagi.</div>');
            $btn.text("Masuk →").prop("disabled", false);
          }
        });
      });
    });
  </script>
</body>
</html>
