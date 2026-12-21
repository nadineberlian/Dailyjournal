<?php
//file ini dipanggil lewat AJAX dari article.php, outputnya hanya baris <tr> untuk <tbody>
session_start();

//hanya user yang sudah login yang boleh mengakses data
if (!isset($_SESSION['username'])) {
    http_response_code(403);
    exit;
}

//memanggil file koneksi
include "koneksi.php";

//mengambil keyword yang dikirim (post) dari search box
$keyword = trim($_POST['keyword'] ?? '');

//karakter wildcard milik LIKE (% dan _) dianggap teks biasa
$like = '%' . addcslashes($keyword, '\\%_') . '%';

//pencarian berdasarkan keyword pada field judul, isi, tanggal, dan username
$sql = "SELECT * FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $like, $like, $like, $like);
$stmt->execute();
$hasil = $stmt->get_result();

//escape teks lalu beri highlight pada bagian yang cocok dengan keyword
function highlight($teks, $keyword)
{
    $aman = htmlspecialchars((string) $teks);
    if ($keyword === '') {
        return $aman;
    }
    $kw = htmlspecialchars($keyword);
    return str_ireplace($kw, '<span class="bg-danger-subtle">' . $kw . '</span>', $aman);
}

$no = 1;
while ($row = $hasil->fetch_assoc()) {
?>
    <tr>
        <td><?= $no++ ?></td>
        <td>
            <strong><?= highlight($row["judul"], $keyword) ?></strong>
            <br>pada : <?= highlight($row["tanggal"], $keyword) ?>
            <br>oleh : <?= highlight($row["username"] ?? '', $keyword) ?>
        </td>
        <td><?= highlight($row["isi"], $keyword) ?></td>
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

//jika tidak ada data yang cocok
if ($no === 1) {
    echo '<tr><td colspan="5" class="text-center text-muted">Data tidak ditemukan</td></tr>';
}
?>
