<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel — Disku</title>
  <link rel="stylesheet" href="style.css">
  <script src="jquery-3.7.1.js"></script>
</head>
<body>

  <header class="site-header">
    <a href="indexmain.html" class="site-logo"><span class="logo-dot"></span>Disku</a>
    <nav class="site-nav">
      <a href="indexmain.html">Beranda</a>
      <a href="index1.php">Produk</a>
      <a href="login.php">Login</a>
      <a href="signup.php">Sign Up</a>
      <a href="tentang.html">Tentang</a>
    </nav>
  </header>

  <!-- Page Header -->
  <div style="background:var(--black);border-bottom:1px solid var(--groove);padding:2.5rem 2rem 2rem">
    <div style="max-width:1100px;margin:0 auto">
      <p class="hero-eyebrow" style="margin-bottom:0.4rem">Dashboard</p>
      <h1 style="font-size:2rem;margin-bottom:0">Admin Panel</h1>
    </div>
  </div>

  <div class="main-wrap">

    <div style="display:flex;gap:1rem;margin-bottom:2.5rem;flex-wrap:wrap">
      <button onclick="showTab('vinyl')" id="tab-vinyl" class="btn btn-primary btn-sm">&#9679; Manajemen Produk</button>
      <button onclick="showTab('user')" id="tab-user" class="btn btn-outline btn-sm">&#9675; Manajemen User</button>
    </div>

    <!-- ══ TAB: VINYL ══ -->
    <div id="section-vinyl">
      <p class="section-title" style="font-size:1.3rem;margin-bottom:0.3rem">Manajemen Produk Vinyl</p>
      <p class="section-subtitle">Tambah, edit, dan hapus data vinyl di katalog</p>
      <div class="section-divider"></div>

      <div class="admin-grid">

        <!-- Select + Fields -->
        <div class="admin-panel">
          <div class="admin-panel-title">
            Data Vinyl <span class="badge">CRUD</span>
          </div>

          <label class="form-label">Pilih ID Vinyl</label>
          <select id="idvinyl" name="idvinyl" class="admin-select">
            <option>Pilih ID</option>
          </select>

          <div id="formvinyl">
            <a class="admin-link" id="linktambah">+ Tambah Data Baru</a>
            <div class="admin-id-input" id="formid">
              <label class="form-label">ID Baru</label>
              <input type="text" id="idbaru" name="idbaru" class="form-control" placeholder="Contoh: 7">
            </div>

            <div class="form-group">
              <label class="form-label">Nama Album</label>
              <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama album">
            </div>
            <div class="form-group">
              <label class="form-label">Artis</label>
              <input type="text" id="artis" name="artis" class="form-control" placeholder="Nama artis">
            </div>
            <div class="form-group">
              <label class="form-label">Harga (Rp)</label>
              <input type="number" id="harga" name="harga" class="form-control" placeholder="Contoh: 250000">
            </div>
            <div class="form-group">
              <label class="form-label">URL Gambar</label>
              <input type="text" id="gambar" name="gambar" class="form-control" placeholder="https://...">
            </div>
          </div>

          <div class="admin-btn-row">
            <button class="btn btn-primary btn-sm" id="tupdate">Update</button>
            <button class="btn btn-danger btn-sm" id="tdelete">Hapus</button>
            <button class="btn btn-outline btn-sm" id="ttambah">Tambah</button>
          </div>
          <div class="admin-status" id="status"></div>
        </div>

        <!-- Preview -->
        <div class="admin-panel">
          <div class="admin-panel-title">Preview Produk</div>
          <img id="display" class="admin-img-preview" src="" alt="Preview gambar">
          <div style="background:var(--charcoal);border:1px solid var(--groove);border-radius:2px;padding:1rem">
            <div style="font-family:var(--font-mono);font-size:0.65rem;color:var(--mustard);margin-bottom:0.4rem">VINYL PREVIEW</div>
            <div style="font-family:var(--font-display);font-size:1.1rem;font-weight:700" id="prev-nama">—</div>
            <div style="font-size:0.8rem;color:var(--light-gray);margin-bottom:0.5rem" id="prev-artis">—</div>
            <div style="font-family:var(--font-mono);color:var(--mustard);font-size:0.95rem" id="prev-harga">—</div>
          </div>
        </div>

      </div>
    </div>

    <!-- ══ TAB: USER ══ -->
    <div id="section-user" style="display:none">
      <p class="section-title" style="font-size:1.3rem;margin-bottom:0.3rem">Manajemen User</p>
      <p class="section-subtitle">Tambah, edit, dan hapus data pengguna terdaftar</p>
      <div class="section-divider"></div>

      <div class="admin-grid">

        <div class="admin-panel">
          <div class="admin-panel-title">
            Data User <span class="badge">CRUD</span>
          </div>

          <label class="form-label">Pilih ID User</label>
          <select id="iduser" name="iduser" class="admin-select">
            <option>Pilih ID</option>
          </select>

          <div id="formuser">
            <a class="admin-link" id="linktambahuser">+ Tambah User Baru</a>
            <div class="admin-id-input" id="formiduser">
              <label class="form-label">ID Baru</label>
              <input type="text" id="idbaruuser" name="idbaruuser" class="form-control" placeholder="Contoh: 102">
            </div>

            <div class="form-group">
              <label class="form-label">Username</label>
              <input type="text" id="user" name="user" class="form-control" placeholder="Username">
            </div>
            <div class="form-group">
              <label class="form-label">Email</label>
              <input type="text" id="email" name="email" class="form-control" placeholder="email@example.com">
            </div>
            <div class="form-group">
              <label class="form-label">Password</label>
              <input type="text" id="password" name="password" class="form-control" placeholder="Password">
            </div>
            <div class="form-group">
              <label class="form-label">No. HP</label>
              <input type="text" id="hp" name="hp" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
              <label class="form-label">Alamat</label>
              <input type="text" id="alamat" name="alamat" class="form-control" placeholder="Jl. Contoh...">
            </div>
          </div>

          <div class="admin-btn-row">
            <button class="btn btn-primary btn-sm" id="dupdate">Update</button>
            <button class="btn btn-danger btn-sm" id="ddelete">Hapus</button>
            <button class="btn btn-outline btn-sm" id="dtambah">Tambah</button>
          </div>
          <div class="admin-status" id="status2"></div>
        </div>

        <!-- Info Panel -->
        <div class="admin-panel" style="display:flex;align-items:center;justify-content:center;text-align:center;color:var(--mid-gray);min-height:300px">
          <div>
            <div style="font-size:3rem;margin-bottom:1rem;opacity:0.3">&#128100;</div>
            <p style="font-size:0.85rem">Pilih ID user untuk<br>melihat dan mengedit data.</p>
          </div>
        </div>

      </div>
    </div>

  </div>

  <footer class="site-footer">
    <p class="footer-copy">&copy; 2025 Disku Admin Panel.</p>
  </footer>

  <script>
    function showTab(tab) {
      if(tab === 'vinyl') {
        $('#section-vinyl').show(); $('#section-user').hide();
        $('#tab-vinyl').addClass('btn-primary').removeClass('btn-outline');
        $('#tab-user').addClass('btn-outline').removeClass('btn-primary');
      } else {
        $('#section-vinyl').hide(); $('#section-user').show();
        $('#tab-user').addClass('btn-primary').removeClass('btn-outline');
        $('#tab-vinyl').addClass('btn-outline').removeClass('btn-primary');
      }
    }

    function formatRupiah(n) {
      return 'Rp ' + parseInt(n).toLocaleString('id-ID');
    }

    $(document).ready(function(){

      // ── Vinyl CRUD ──────────────────────────────
      $("#idvinyl").load("prosesvinyl.php", "op=ambiloption");

      $("#idvinyl").change(function(){
        var id = $(this).val();
        if(id === "Pilih ID") return;
        $.ajax({
          url: "prosesvinyl.php",
          data: { idvinyl: id, op: "ambildata" },
          cache: false,
          success: function(msg){
            var d = msg.split("|");
            $("#nama").val(d[0]); $("#prev-nama").text(d[0]);
            $("#artis").val(d[1]); $("#prev-artis").text(d[1]);
            $("#harga").val(d[2]); $("#prev-harga").text(formatRupiah(d[2]));
            $("#gambar").val(d[3]);
            $("#display").attr("src", d[3]);
          }
        });
      });

      $("#gambar").on("input", function(){
        $("#display").attr("src", $(this).val());
      });
      $("#nama").on("input", function(){ $("#prev-nama").text($(this).val() || "—"); });
      $("#artis").on("input", function(){ $("#prev-artis").text($(this).val() || "—"); });
      $("#harga").on("input", function(){ var v=$(this).val(); $("#prev-harga").text(v ? formatRupiah(v) : "—"); });

      $("#tupdate").click(function(){
        var id = $("#idvinyl").val();
        if(id === "Pilih ID") { alert("Pilih dulu ID"); return; }
        $("#status").text("Memperbarui data...");
        $.ajax({
          url: "prosesvinyl.php",
          data: "op=update&id="+id+"&nama="+encodeURIComponent($("#nama").val())+"&artis="+encodeURIComponent($("#artis").val())+"&harga="+$("#harga").val()+"&gambar="+encodeURIComponent($("#gambar").val()),
          cache: false,
          success: function(msg){ $("#status").text(msg === "sukses" ? "✓ Update berhasil" : "✗ " + msg); }
        });
      });

      $("#tdelete").click(function(){
        var id = $("#idvinyl").val();
        if(id === "Pilih ID") { alert("Pilih dulu ID"); return; }
        if(!confirm("Yakin hapus vinyl ID " + id + "?")) return;
        $("#status").text("Menghapus...");
        $.ajax({
          url: "prosesvinyl.php",
          data: "op=delete&id=" + id,
          cache: false,
          success: function(msg){
            $("#status").text(msg === "sukses" ? "✓ Data dihapus" : "✗ " + msg);
            $("#idvinyl").load("prosesvinyl.php", "op=ambiloption");
            $("#nama,#artis,#harga,#gambar").val("");
            $("#display").attr("src","");
            $("#prev-nama,#prev-artis,#prev-harga").text("—");
          }
        });
      });

      $("#linktambah").click(function(){
        $("#formid").toggle();
        $("#idbaru").val("");
      });

      $("#ttambah").click(function(){
        var idbaru = $("#idbaru").val();
        if(!idbaru) { alert("Isi ID baru terlebih dahulu"); return; }
        $("#status").text("Menambahkan...");
        $.ajax({
          type: "GET",
          url: "prosesvinyl.php",
          data: "op=tambah&idbaru="+encodeURIComponent(idbaru)+"&nama="+encodeURIComponent($("#nama").val())+"&artis="+encodeURIComponent($("#artis").val())+"&harga="+$("#harga").val()+"&gambar="+encodeURIComponent($("#gambar").val()),
          cache: false,
          success: function(msg){
            $("#status").text(msg === "sukses" ? "✓ Data ditambahkan" : "✗ " + msg);
            if(msg === "sukses") {
              $("#idvinyl").load("prosesvinyl.php", "op=ambiloption");
              $("#formid").hide();
              $("#idbaru").val("");
            }
          }
        });
      });

      // ── User CRUD ──────────────────────────────
      $("#iduser").load("prosesus.php", "op=ambiloption");

      $("#iduser").change(function(){
        var id = $(this).val();
        if(id === "Pilih ID") return;
        $.ajax({
          url: "prosesus.php",
          data: { iduser: id, op: "ambildata" },
          cache: false,
          success: function(msg){
            var d = msg.split("|");
            $("#user").val(d[0]);
            $("#email").val(d[1]);
            $("#password").val(d[2]);
            $("#hp").val(d[3]);
            $("#alamat").val(d[4]);
          }
        });
      });

      $("#dupdate").click(function(){
        var id = $("#iduser").val();
        if(id === "Pilih ID") { alert("Pilih dulu ID"); return; }
        $("#status2").text("Memperbarui...");
        $.ajax({
          url: "prosesus.php",
          data: "op=update&iduser="+encodeURIComponent(id)+"&user="+encodeURIComponent($("#user").val())+"&email="+encodeURIComponent($("#email").val())+"&password="+encodeURIComponent($("#password").val())+"&hp="+encodeURIComponent($("#hp").val())+"&alamat="+encodeURIComponent($("#alamat").val()),
          cache: false,
          success: function(msg){ $("#status2").text(msg === "sukses" ? "✓ Update berhasil" : "✗ " + msg); }
        });
      });

      $("#ddelete").click(function(){
        var id = $("#iduser").val();
        if(id === "Pilih ID") { alert("Pilih dulu ID"); return; }
        if(!confirm("Yakin hapus user ID " + id + "?")) return;
        $("#status2").text("Menghapus...");
        $.ajax({
          url: "prosesus.php",
          data: "op=delete&iduser=" + encodeURIComponent(id),
          cache: false,
          success: function(msg){
            $("#status2").text(msg === "sukses" ? "✓ User dihapus" : "✗ " + msg);
            $("#iduser").load("prosesus.php", "op=ambiloption");
            $("#user,#email,#password,#hp,#alamat").val("");
          }
        });
      });

      $("#linktambahuser").click(function(){
        $("#formiduser").toggle();
        $("#idbaruuser").val("");
      });

      $("#dtambah").click(function(){
        var id = $("#idbaruuser").val();
        if(!id) { alert("Isi ID baru terlebih dahulu"); return; }
        $("#status2").text("Menambahkan...");
        $.ajax({
          type: "GET",
          url: "prosesus.php",
          data: "op=tambah&idbaruuser="+encodeURIComponent(id)+"&user="+encodeURIComponent($("#user").val())+"&email="+encodeURIComponent($("#email").val())+"&password="+encodeURIComponent($("#password").val())+"&hp="+encodeURIComponent($("#hp").val())+"&alamat="+encodeURIComponent($("#alamat").val()),
          cache: false,
          success: function(msg){
            $("#status2").text(msg === "sukses" ? "✓ User ditambahkan" : "✗ " + msg);
            if(msg === "sukses") {
              $("#iduser").load("prosesus.php", "op=ambiloption");
              $("#formiduser").hide();
              $("#idbaruuser").val("");
            }
          }
        });
      });

    });
  </script>
</body>
</html>
