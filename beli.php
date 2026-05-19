<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beli Vinyl — Disku</title>
  <link rel="stylesheet" href="style.css">
  <script src="jquery-3.7.1.js"></script>
</head>
<body>

  <header class="site-header">
    <a href="indexmain.html" class="site-logo"><span class="logo-dot"></span>Disku</a>
    <nav class="site-nav">
      <a href="index1.php">&#8592; Katalog</a>
      <a href="tentang.html">Tentang</a>
      <a href="admin.php">Admin</a>
      <a href="indexmain.html">Logout</a>
    </nav>
  </header>

  <!-- Page Header -->
  <div style="background:var(--black);border-bottom:1px solid var(--groove);padding:2.5rem 2rem 2rem">
    <div style="max-width:1100px;margin:0 auto">
      <p class="hero-eyebrow" style="margin-bottom:0.4rem">Pembelian</p>
      <h1 style="font-size:2rem;margin-bottom:0">Pilih &amp; Beli Vinyl</h1>
    </div>
  </div>

  <div class="main-wrap">
    <div class="purchase-layout">

      <!-- Left: Select + Details -->
      <div class="purchase-panel">
        <p class="section-title" style="font-size:1.1rem;margin-bottom:1.5rem">Pilih Vinyl</p>

        <div class="form-group">
          <label class="form-label">ID Vinyl</label>
          <select id="idvinyl" name="idvinyl" class="admin-select" style="margin-bottom:0"></select>
        </div>

        <div id="productDetail" style="margin-top:1.5rem;display:none">
          <img class="purchase-img" id="display" src="" alt="Album Cover">

          <div>
            <div class="purchase-meta-label">Nama Album</div>
            <div class="purchase-meta-value" id="nama">—</div>
          </div>
          <div>
            <div class="purchase-meta-label">Artis</div>
            <div class="purchase-meta-value" id="artis" style="font-size:0.95rem;font-family:var(--font-body)">—</div>
          </div>
          <div class="purchase-price" id="hargaDisplay">—</div>

          <div class="form-group">
            <label class="form-label" for="jumlah">Jumlah Pembelian</label>
            <input class="form-control" type="number" id="jumlah" name="jumlah" value="1" min="1" max="99">
          </div>

          <button class="btn btn-primary" id="beli" style="width:100%;justify-content:center">
            &#127925; Beli Sekarang
          </button>
        </div>

        <div id="loadingHint" style="color:var(--mid-gray);font-size:0.85rem;margin-top:1rem">
          Pilih ID vinyl untuk melihat detail produk.
        </div>
      </div>

      <!-- Right: Receipt -->
      <div>
        <div class="purchase-panel" id="receiptPanel" style="display:none">
          <p style="font-family:var(--font-mono);font-size:0.7rem;color:var(--mustard);letter-spacing:0.15em;text-transform:uppercase;margin-bottom:0.5rem">&#10003; Pembelian Berhasil</p>
          <h2 style="font-size:1.3rem;margin-bottom:1.5rem">Selamat atas Pembelian Anda!</h2>

          <img class="purchase-img" id="display2" src="" alt="" style="max-height:160px">

          <div class="receipt-box">
            <div class="receipt-row">
              <span style="color:var(--light-gray)">Album</span>
              <span id="r-nama" style="font-weight:600"></span>
            </div>
            <div class="receipt-row">
              <span style="color:var(--light-gray)">Artis</span>
              <span id="r-artis"></span>
            </div>
            <div class="receipt-row">
              <span style="color:var(--light-gray)">Harga Satuan</span>
              <span id="r-harga"></span>
            </div>
            <div class="receipt-row">
              <span style="color:var(--light-gray)">Jumlah</span>
              <span id="r-jumlah"></span>
            </div>
            <div class="receipt-row" style="margin-top:0.5rem">
              <span style="font-weight:700">Total Pembayaran</span>
              <span class="receipt-total" id="r-total"></span>
            </div>
          </div>

          <div style="margin-top:1.5rem;display:flex;gap:0.75rem">
            <a href="index1.php" class="btn btn-outline" style="flex:1;justify-content:center">&#8592; Katalog</a>
            <button onclick="window.print()" class="btn btn-primary" style="flex:1;justify-content:center">&#128438; Cetak</button>
          </div>
        </div>

        <!-- Placeholder when no receipt -->
        <div id="receiptPlaceholder" class="purchase-panel" style="text-align:center;color:var(--mid-gray);padding:3rem 2rem">
          <div style="font-size:3rem;margin-bottom:1rem;opacity:0.3">&#127925;</div>
          <p style="font-size:0.9rem">Pilih vinyl dan klik "Beli Sekarang"<br>untuk melihat struk pembelian di sini.</p>
        </div>
      </div>

    </div>
  </div>

  <footer class="site-footer">
    <p class="footer-copy">&copy; 2025 Disku. Semua hak dilindungi.</p>
  </footer>

  <script>
    function formatRupiah(n) {
      return 'Rp ' + parseInt(n).toLocaleString('id-ID');
    }

    var currentHarga = 0;

    $(document).ready(function(){
      $("#idvinyl").load("prosesvinyl.php", "op=ambiloption");

      $("#idvinyl").change(function(){
        var id = $(this).val();
        if(id === "Pilih ID") {
          $("#productDetail").hide();
          $("#loadingHint").show();
          return;
        }
        $.ajax({
          url: "prosesvinyl.php",
          data: { idvinyl: id, op: "ambildata" },
          cache: false,
          success: function(msg){
            var data = msg.split("|");
            currentHarga = parseInt(data[2]);
            $("#nama").text(data[0]);
            $("#artis").text(data[1]);
            $("#hargaDisplay").text(formatRupiah(data[2]));
            $("#display").attr("src", data[3]);
            $("#productDetail").show();
            $("#loadingHint").hide();
          }
        });
      });

      $("#beli").click(function(){
        var jumlah = parseInt($("#jumlah").val()) || 1;
        if(jumlah < 1) jumlah = 1;
        var total = currentHarga * jumlah;

        $("#r-nama").text($("#nama").text());
        $("#r-artis").text($("#artis").text());
        $("#r-harga").text(formatRupiah(currentHarga));
        $("#r-jumlah").text(jumlah + " pcs");
        $("#r-total").text(formatRupiah(total));
        $("#display2").attr("src", $("#display").attr("src"));

        $("#receiptPlaceholder").hide();
        $("#receiptPanel").show();

        $('html, body').animate({ scrollTop: $("#receiptPanel").offset().top - 80 }, 400);
      });
    });
  </script>

</body>
</html>
