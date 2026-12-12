<?php

require_once "../config/Database.php";
require_once "../classes/Menu.php";

// Membuat koneksi database
$database = new Database();
$conn = $database->connect();

// Membuat object Menu
$menu = new Menu($conn);

// Mengambil ID menu dari URL
$id = $_GET["id"] ?? 0;

// Memeriksa ID
if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("ID menu tidak valid!");
}

// Menghapus menu
$hasil = $menu->hapusMenu($id);

if ($hasil) {
    echo "<script>
        alert('Menu berhasil dihapus atau dinonaktifkan!');
        window.location.href = '../index.php';
    </script>";
} else {
    echo "<script>
        alert('Menu gagal dihapus!');
        window.location.href = '../index.php';
    </script>";
}

exit;

?>