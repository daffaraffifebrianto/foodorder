<?php

require_once "../config/Database.php";
require_once "../classes/Menu.php";

$database = new Database();
$conn = $database->connect();

$menu = new Menu($conn);

$id = $_GET["id"] ?? 0;

if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("ID menu tidak valid!");
}

$data = $menu->getMenuById($id);

if (!$data) {
    die("Menu tidak ditemukan!");
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_menu = trim($_POST["nama_menu"]);
    $kategori = trim($_POST["kategori"]);
    $harga = $_POST["harga"];
    $stok = $_POST["stok"];

    $hasil = $menu->updateMenu(
        $id,
        $nama_menu,
        $kategori,
        $harga,
        $stok
    );

    if ($hasil) {
        echo "<script>
            alert('Menu berhasil diperbarui!');
            window.location.href = '../index.php';
        </script>";
        exit;
    } else {
        $pesan = "Gagal memperbarui menu!";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Menu - FoodOrder</title>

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
        <h1>Edit Menu</h1>
        <p>Perbarui informasi makanan dan minuman.</p>
    </div>

    <div class="card p-4">

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="nama_menu"
                    class="form-control"
                    value="<?= htmlspecialchars($data['nama_menu']) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="Makanan"
                        <?= $data['kategori'] == 'Makanan' ? 'selected' : '' ?>>
                        Makanan
                    </option>

                    <option value="Minuman"
                        <?= $data['kategori'] == 'Minuman' ? 'selected' : '' ?>>
                        Minuman
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga"
                    class="form-control"
                    min="1"
                    value="<?= htmlspecialchars($data['harga']) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok"
                    class="form-control"
                    min="0"
                    value="<?= htmlspecialchars($data['stok']) ?>"
                    required>
            </div>

            <button type="submit" class="btn btn-pink">
                Simpan Perubahan
            </button>

            <a href="../index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<footer>
    FoodOrder &copy; 2026 | Sistem Pemesanan Makanan
</footer>

</body>
</html>