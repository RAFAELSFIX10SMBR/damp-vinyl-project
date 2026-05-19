<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar — Disku</title>
  <link rel="stylesheet" href="style.css">
  <script src="jquery-3.7.1.js"></script>
</head>
  <script>
      $(document).ready(function(){
            $("#submit").click(function(event){
                event.preventDefault(); // Prevent form submission
                var iduser = $("#iduser").val();
                var user = $("#user").val();
                var email = $("#email").val();
                var password = $("#password").val();
                var nohp = $("#hp").val();
                var alamat = $("#alamat").val();

                if (!iduser || !user || !email || !password || !nohp || !alamat) {
                    $("#status").html("ERROR: All fields are required.");
                    return;
                }

                var datanya = $("#registerForm").serialize();
                $("#status").html("Lagi ditambah...");

                $.ajax({
                    type: "POST",
                    url: "prosesuser.php",
                    data: datanya,
                    cache: false,
                    success: function(msg){
                        if(msg == "sukses"){
                            $("#status").html("Berhasil ditambah...").fadeOut(3000);
                            //loadData(); // Tambahkan fungsi load data jika diperlukan
                        } else {
                            $("#status").html("ERROR: " + msg);
                        }
                    }
                });
            });
        });
  </script>


<body>

  <header class="site-header">
    <a href="indexmain.html" class="site-logo"><span class="logo-dot"></span>Disku</a>
    <nav class="site-nav">
      <a href="indexmain.html">Beranda</a>
      <a href="login.php">Login</a>
      <a href="tentang.html">Tentang</a>
      <a href="admin.php">Admin</a>
    </nav>
  </header>

  <div class="main-wrap" style="max-width:520px">

    <div style="text-align:center;margin-bottom:2.5rem">
      <p class="hero-eyebrow" style="margin-bottom:0.5rem">Bergabung dengan Kami</p>
      <h1 style="font-size:2rem">Buat Akun Baru</h1>
      <p style="color:var(--light-gray);font-size:0.875rem;margin-top:0.5rem">Gratis selamanya untuk kolektor vinyl</p>
    </div>

    <div class="form-card">
      <form id="registerForm">
        <div class="form-group">
          <label class="form-label" for="iduser">ID User</label>
          <input class="form-control" type="number" id="iduser" name="iduser" placeholder="Contoh: 101" min="1" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="user">Username</label>
          <input class="form-control" type="text" id="user" name="user" placeholder="Nama pengguna unik" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" placeholder="email@example.com" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input class="form-control" type="password" id="password" name="password" placeholder="Min. 6 karakter" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="hp">No. HP</label>
          <input class="form-control" type="text" id="hp" name="hp" placeholder="08xxxxxxxxxx" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="alamat">Alamat Pengiriman</label>
          <input class="form-control" type="text" id="alamat" name="alamat" placeholder="Jl. Contoh No.1, Kota" required>
        </div>

        <div id="status"></div>

        <button type="submit" id="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:0.5rem">
          Buat Akun &rarr;
        </button>
      </form>

      <div class="form-divider">atau</div>
      <p style="text-align:center;font-size:0.85rem;color:var(--light-gray)">
        Sudah punya akun? <a href="login.php" style="color:var(--mustard);font-weight:600">Masuk di sini</a>
      </p>
    </div>

  </div>

  <footer class="site-footer">
    <p class="footer-copy">&copy; 2025 Disku. Semua hak dilindungi.</p>
  </footer>
</body>
</html>
