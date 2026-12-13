<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

//jika ada ?id= berarti mode ubah, jika tidak berarti mode tambah
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$data = ['judul' => '', 'isi' => '', 'gambar' => ''];

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        header("location:admin.php?page=article");
        exit;
    }
    $data = $row;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $gambarBaru = $data['gambar'];
    $gambarLama = $data['gambar'];

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi tidak boleh kosong.";
    }

    //proses upload gambar (opsional)
    if ($error === "" && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['gambar'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $boleh = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            $error = "Upload gambar gagal.";
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $error = "Ukuran gambar maksimal 2 MB.";
        } elseif (!in_array($ext, $boleh) || @getimagesize($f['tmp_name']) === false) {
            $error = "File harus berupa gambar (jpg, png, gif, webp).";
        } else {
            //nama acak supaya tidak bentrok dan tidak bisa ditebak
            $namaFile = bin2hex(random_bytes(8)) . "." . $ext;
            if (move_uploaded_file($f['tmp_name'], "img/" . $namaFile)) {
                $gambarBaru = $namaFile;
            } else {
                $error = "Gambar gagal disimpan ke folder img.";
            }
        }
    }

    if ($error === "") {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, username=? WHERE id=?");
            $stmt->bind_param("ssssi", $judul, $isi, $gambarBaru, $_SESSION['username'], $id);
            $stmt->execute();

            //hapus gambar lama jika diganti
            if ($gambarBaru !== $gambarLama && !empty($gambarLama) && is_file("img/" . $gambarLama)) {
                unlink("img/" . $gambarLama);
            }
            $_SESSION['flash'] = "Article berhasil diubah.";
        } else {
            $tanggal = date("Y-m-d H:i:s");
            $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $judul, $isi, $gambarBaru, $tanggal, $_SESSION['username']);
            $stmt->execute();
            $_SESSION['flash'] = "Article berhasil ditambahkan.";
        }
        header("location:admin.php?page=article");
        exit;
    }

    //jika error, isi form tetap seperti yang diketik
    $data['judul'] = $judul;
    $data['isi'] = $isi;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $id > 0 ? "Ubah" : "Tambah" ?> Article | Jurnalku</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
  </head>
  <body class="bg-danger-subtle">
    <div class="container py-4">
      <div class="col-12 col-md-8 m-auto">
        <div class="card border-0 shadow rounded-4">
          <div class="card-body">
            <h4 class="mb-3"><?= $id > 0 ? "Ubah" : "Tambah" ?> Article</h4>

            <?php if ($error != "") { ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php } ?>

            <form method="post" enctype="multipart/form-data">
              <input type="hidden" name="id" value="<?= $id ?>" />

              <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" maxlength="255" required
                       value="<?= htmlspecialchars($data['judul']) ?>" />
              </div>

              <div class="mb-3">
                <label for="isi" class="form-label">Isi</label>
                <textarea class="form-control" id="isi" name="isi" rows="8" required><?= htmlspecialchars($data['isi']) ?></textarea>
              </div>

              <div class="mb-3">
                <label for="gambar" class="form-label">Gambar (opsional, maks 2 MB)</label>
                <?php if (!empty($data['gambar']) && is_file("img/" . $data['gambar'])) { ?>
                  <div class="mb-2">
                    <img src="img/<?= htmlspecialchars($data['gambar']) ?>" alt="" class="img-thumbnail" style="max-width: 200px" />
                    <div class="form-text">Pilih file baru hanya jika ingin mengganti gambar.</div>
                  </div>
                <?php } ?>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" />
              </div>

              <button type="submit" class="btn btn-danger">Simpan</button>
              <a href="admin.php?page=article" class="btn btn-outline-secondary">Batal</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
