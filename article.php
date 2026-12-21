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

    <div class="row mb-3">
        <div class="col-md-6">
            <a href="article_form.php" class="btn btn-danger">
                <i class="bi bi-plus-lg"></i> Tambah Article
            </a>
        </div>
        <div class="col-md-6">
            <input type="text" id="search" class="form-control" placeholder="Ketik minimal 3 karakter untuk mencari..." autocomplete="off">
        </div>
    </div>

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
                <tbody id="result">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        //kirim keyword ke article_search.php (POST), hasilnya ditampilkan di <tbody id="result">
        function loadData(keyword) {
            $.ajax({
                url: "article_search.php",
                method: "POST",
                data: { keyword: keyword },
                success: function (hasil) {
                    $("#result").html(hasil);
                }
            });
        }

        //saat halaman dibuka keyword kosong, jadi semua data tampil
        loadData("");

        //request hanya dikirim jika keyword kosong atau minimal 3 karakter
        $("#search").on("keyup", function () {
            var keyword = $(this).val().trim();
            if (keyword.length == 0 || keyword.length >= 3) {
                loadData(keyword);
            }
        });
    });
</script>
