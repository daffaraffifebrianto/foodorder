<?php

require_once 'config/Database.php';
require_once 'classes/Menu.php';

// Membuat koneksi database
$database = new Database();
$conn = $database->connect();

// Membuat object Menu
$menu = new Menu($conn);

// Mengambil semua data menu
$dataMenu = $menu->getAllMenu();

// Memastikan data berbentuk array
if (!is_array($dataMenu)) {
    $dataMenu = [];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FoodOrder - Daftar Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css?v=7">
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">FoodOrder</a>
        <span class="text-white">Sistem Pemesanan Makanan</span>
    </div>
</nav>

<div class="container">

    <div class="page-title">
        <h1>Daftar Menu Makanan dan Minuman</h1>
        <p>Temukan dan pilih menu favoritmu di FoodOrder.</p>
    </div>

    <div class="d-flex gap-2 mb-4 flex-wrap">

        <a href="pages/pesan.php" class="btn btn-pink">
            Pesan Makanan
        </a>

        <a href="pages/tambah_menu.php" class="btn btn-primary">
            + Tambah Menu
        </a>

    </div>

    <div class="card p-4">

        <h3 class="mb-3">Daftar Menu</h3>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($dataMenu) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataMenu as $row): ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($row['nama_menu']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['kategori']); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <?= $row['stok']; ?>
                                </td>

                                <td>
                                    <a href="pages/edit_menu.php?id=<?= $row['id_menu']; ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="pages/hapus_menu.php?id=<?= $row['id_menu']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus menu ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada menu tersedia.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<footer>
    FoodOrder &copy; 2026 | Sistem Pemesanan Makanan
</footer>

</body>
</html>