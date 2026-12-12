<?php

require_once "../config/Database.php";
require_once "../classes/Menu.php";

$database = new Database();
$conn = $database->connect();

$menu = new Menu($conn);

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_menu = trim($_POST["nama_menu"]);
    $kategori = trim($_POST["kategori"]);
    $harga = $_POST["harga"];
    $stok = $_POST["stok"];
    $deskripsi = trim($_POST["deskripsi"]);

    $hasil = $menu->tambahMenu(
        $nama_menu,
        $kategori,
        $harga,
        $stok,
        $deskripsi
    );

    if ($hasil) {
        echo "<script>
            alert('Menu berhasil ditambahkan!');
            window.location.href = '../index.php';
        </script>";
        exit;
    } else {
        $pesan = "Menu gagal ditambahkan!";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Menu - FoodOrder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css?v=7">
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="../index.php">FoodOrder</a>
        <a href="../index.php" class="nav-link">Beranda</a>
    </div>
</nav>

<div class="container">

    <div class="page-title">
        <h1>Tambah Menu</h1>
        <p>Tambahkan makanan dan minuman baru ke daftar FoodOrder.</p>
    </div>

    <div class="card p-4">

        <h3 class="mb-4">Form Tambah Menu</h3>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text"
                       name="nama_menu"
                       class="form-control"
                       placeholder="Masukkan nama makanan atau minuman"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       placeholder="Contoh: 20000"
                       min="1"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Stok</label>
                <input type="number"
                       name="stok"
                       class="form-control"
                       placeholder="Masukkan jumlah stok"
                       min="0"
                       required>
            </div>
            <div class="mb-4">
    <label class="form-label">Deskripsi Menu</label>
    <textarea
        name="deskripsi"
        class="form-control"
        rows="3"
        placeholder="Masukkan deskripsi menu"></textarea>
</div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink">
                    Simpan Menu
                </button>

                <a href="../index.php" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

<footer>
    FoodOrder &copy; 2026 | Sistem Pemesanan Makanan
</footer>

</body>
</html>