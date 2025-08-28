<?php
// form.php

// Fungsi sederhana untuk mencegah XSS saat menampilkan kembali input
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// Ambil data GET (jika ada)
$get_nama   = $_GET['nama_get']   ?? '';
$get_kelas  = $_GET['kelas_get']  ?? '';

// Ambil data POST (jika ada)
$post_email = $_POST['email_post'] ?? '';
$post_role  = $_POST['role_post']  ?? '';

// Cek apakah form GET dikirim
$submitted_get  = isset($_GET['submit_get']);
// Cek apakah form POST dikirim
$submitted_post = isset($_POST['submit_post']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Demo Form GET & POST (PHP)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font: 16px/1.5 system-ui, -apple-system, Segoe UI, Roboto, sans-serif; padding: 24px; }
    .wrap { display: grid; gap: 24px; max-width: 900px; margin: 0 auto; }
    .card { border: 1px solid #ddd; border-radius: 12px; padding: 18px; }
    .row { display: grid; gap: 12px; margin-top: 12px; }
    label { font-weight: 600; }
    input, select, button { padding: 10px; border-radius: 8px; border: 1px solid #ccc; }
    button { cursor: pointer; }
    code { background: #f6f8fa; padding: 2px 6px; border-radius: 6px; }
    .result { background: #f9fff3; border: 1px solid #d6f0a3; padding: 12px; border-radius: 8px; margin-top: 12px; }
    .muted { color: #666; font-size: 14px; }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Form HTML + Superglobal PHP</h1>

    <!-- ================== FORM GET ================== -->
    <div class="card">
      <h2>Form</h2>
      <form action="" method="get" class="row">
        <div>
          <label for="nama_get">Nama</label><br>
          <input type="text" id="nama_get" name="nama_get" placeholder="Misal: Roy" value="<?= e($get_nama) ?>">
        </div>

        <div>
          <label for="kelas_get">Kelas</label><br>
          <select id="kelas_get" name="kelas_get">
            <option value="">-- Pilih kelas --</option>
            <option value="A" <?= $get_kelas==='A'?'selected':''; ?>>A</option>
            <option value="B" <?= $get_kelas==='B'?'selected':''; ?>>B</option>
            <option value="C" <?= $get_kelas==='C'?'selected':''; ?>>C</option>
          </select>
        </div>

        <div>
          <button type="submit" name="submit_get" value="1">Kirim via GET</button>
        </div>
      </form>

      <?php if ($submitted_get): ?>
        <div class="result">
          <strong>Hasil dari $_GET:</strong>
          <ul>
            <li><code>$_GET["nama_get"]</code> = <strong><?= e($get_nama) ?></strong></li>
            <li><code>$_GET["kelas_get"]</code> = <strong><?= e($get_kelas) ?></strong></li>
          </ul>
        </div>
      <?php endif; ?>
    </div>

    <!-- ================== FORM POST ================== -->
    <div class="card">
      <h2>Form</h2>
      <form action="" method="post" class="row">
        <div>
          <label for="email_post">Email</label><br>
          <input type="email" id="email_post" name="email_post" placeholder="namaakun@example.com" value="<?= e($post_email) ?>">
        </div>

        <div>
          <label for="role_post">Role</label><br>
          <select id="role_post" name="role_post">
            <option value="">-- Pilih role --</option>
            <option value="admin"  <?= $post_role==='admin'?'selected':''; ?>>Admin</option>
            <option value="editor" <?= $post_role==='editor'?'selected':''; ?>>Editor</option>
            <option value="user"   <?= $post_role==='user'?'selected':''; ?>>User</option>
          </select>
        </div>

        <div>
          <button type="submit" name="submit_post" value="1">Kirim via POST</button>
        </div>
      </form>

      <?php if ($submitted_post): ?>
        <div class="result">
          <strong>Hasil dari $_POST:</strong>
          <ul>
            <li><code>$_POST["email_post"]</code> = <strong><?= e($post_email) ?></strong></li>
            <li><code>$_POST["role_post"]</code>  = <strong><?= e($post_role) ?></strong></li>
          </ul>
        </div>
      <?php endif; ?>
    </div>

</body>
</html>
