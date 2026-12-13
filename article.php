<?php
//file ini hanya potongan content untuk admin.php (login dan $conn ada di sana)
if (!isset($conn)) {
    header("location:admin.php?page=article");
    exit;
}

//pesan sekali tampil (setelah tambah/ubah/hapus)
$flash = $_SESSION['flash'] ?? "";
unset($_SESSION['flash']);
?>
<div class="container">
    <?php if ($flash != "") { ?>
        <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php } ?>

    <a href="article_form.php" class="btn btn-danger mb-3">
        <i class="bi bi-plus-lg"></i> Tambah Article
    </a>

    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-50">Isi</th>
                        <th class="w-50">Gambar</th>
                        <th class="w-25">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                        $hasil = $conn->query($sql);

                        $no = 1;
                        while ($row = $hasil->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row["judul"]) ?></strong>
                                <br>pada : <?= htmlspecialchars($row["tanggal"]) ?>
                                <br>oleh : <?= htmlspecialchars($row["username"] ?? '') ?>
                            </td>
                            <td><?= htmlspecialchars($row["isi"]) ?></td>
                            <td>
                                <?php
                                    if ($row["gambar"] != '') {
                                        if (file_exists('img/' . $row["gambar"] . '')) {
                                            echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid" alt="Gambar Artikel">';
                                        }
                                    }
                                ?>
                            </td>
                            <td>
                                <!-- untuk tombol aksi update dan delete -->
                                <a href="article_form.php?id=<?= (int) $row['id'] ?>" class="btn btn-success btn-sm mb-1" title="Ubah" aria-label="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="article_hapus.php" class="d-inline" onsubmit="return confirm('Yakin hapus article ini?')">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>" />
                                    <button type="submit" class="btn btn-danger btn-sm mb-1" title="Hapus" aria-label="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
