
<?php
require_once "../config/Database.php";

$database = new Database();
$conn = $database->connect();

$id = $_GET["id"] ?? 0;

if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("Nomor pesanan tidak valid!");
}

// Mengambil data pesanan
$stmt = $conn->prepare(
    "SELECT * FROM pesanan WHERE id_pesanan = ?"
);
$stmt->execute([$id]);
$pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pesanan) {
    die("Pesanan tidak ditemukan!");
}

// Mengambil detail pesanan
$stmt = $conn->prepare(
    "SELECT detail_pesanan.*, menu.nama_menu
     FROM detail_pesanan
     JOIN menu ON detail_pesanan.id_menu = menu.id_menu
     WHERE detail_pesanan.id_pesanan = ?"
);
$stmt->execute([$id]);
$detail = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pesanan - FoodOrder</title>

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

    <div class="receipt-card">

        <div class="receipt-header">
            <h2>FoodOrder</h2>
            <p>Struk Pemesanan Makanan</p>
            <h5>Pesanan Berhasil!</h5>
        </div>

        <hr>

        <div class="receipt-info">
            <p>
                <strong>Nomor Pesanan:</strong>
                #<?= $pesanan["id_pesanan"] ?>
            </p>

            <p>
                <strong>Nama Pelanggan:</strong>
                <?= htmlspecialchars($pesanan["nama_pelanggan"]) ?>
            </p>

            <p>
                <strong>Tanggal Pesanan:</strong>
                <?= date("d-m-Y H:i", strtotime($pesanan["tanggal_pesanan"])) ?>
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge bg-primary">
                    <?= htmlspecialchars($pesanan["status_pesanan"]) ?>
                </span>
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($detail as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item["nama_menu"]) ?></td>
                        <td><?= $item["jumlah"] ?></td>
                        <td>
                            Rp <?= number_format($item["subtotal"], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="receipt-total">
            <span>Total Pembayaran</span>
            <h3>
                Rp <?= number_format($pesanan["total_harga"], 0, ',', '.') ?>
            </h3>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-pink">
                Cetak Struk
            </button>

            <a href="../index.php" class="btn btn-secondary">
                Kembali ke Beranda
            </a>
        </div>

        <p class="receipt-thanks">
            Terima kasih telah memesan di FoodOrder!
        </p>

    </div>

</div>

<footer>
    FoodOrder &copy; 2026 | Sistem Pemesanan Makanan
</footer>

</body>
</html>
