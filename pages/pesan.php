
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../config/Database.php";
require_once "../classes/Pesanan.php";

$database = new Database();
$conn = $database->connect();

$pesanan = new Pesanan($conn);
$dataMenu = $pesanan->getMenu();

$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama_pelanggan"] ?? "");
    $jumlah = $_POST["jumlah"] ?? [];

    $hasil = $pesanan->simpanPesanan($nama, $jumlah);

    if (is_numeric($hasil) && $hasil > 0) {

        echo "<script>
            window.location.href = 'struk.php?id=" . (int)$hasil . "';
        </script>";

        exit;

    } else {

        $pesanError = "Pesanan gagal: " . $hasil;

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Form Pemesanan Makanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css?v=7">
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="../index.php">FoodOrder</a>
        <a href="../index.php" class="nav-link">Beranda</a>
    </div>
</nav>

<div class="container">

    <div class="page-title">
        <h1>Form Pemesanan Makanan</h1>
        <p>Silakan isi data dan pilih menu makanan favoritmu.</p>
    </div>

    <?php if ($pesanError != ""): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($pesanError) ?>
        </div>
    <?php endif; ?>

    <div class="card p-4">

        <form method="POST">

            <div class="mb-4">
                <label class="form-label">Nama Pelanggan</label>

                <input
                    type="text"
                    name="nama_pelanggan"
                    class="form-control"
                    placeholder="Masukkan nama pelanggan"
                    required>
            </div>

            <h3 class="mb-3">Pilih Menu Makanan dan Minuman</h3>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Jumlah Pesanan</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($dataMenu as $menu): ?>

                        <tr>
                            <td><?= htmlspecialchars($menu["nama_menu"]) ?></td>

                            <td>
                                Rp <?= number_format($menu["harga"], 0, ',', '.') ?>
                            </td>

                            <td><?= $menu["stok"] ?></td>

                            <td>
                                <input
                                    type="number"
                                    name="jumlah[<?= $menu["id_menu"] ?>]"
                                    class="form-control"
                                    min="0"
                                    max="<?= $menu["stok"] ?>"
                                    value="0">
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="d-flex gap-2 mt-3">

                <button type="submit" class="btn btn-pink">
                    Buat Pesanan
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
