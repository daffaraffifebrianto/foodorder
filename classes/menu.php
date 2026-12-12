
<?php

class Menu {

    // Property (Encapsulation)
    private $conn;
    private $nama_menu;
    private $kategori;
    private $harga;
    private $stok;

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    // Method 1: Mengambil semua data menu
    public function getAllMenu() {

        $query = "SELECT * FROM menu ORDER BY id_menu DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method 2: Menambahkan menu
    public function tambahMenu($nama, $kategori, $harga, $stok, $deskripsi) {

        if (empty($nama) || empty($kategori)) {
            return "Nama dan kategori harus diisi!";
        }

        if ($harga <= 0 || $stok < 0) {
            return "Harga atau stok tidak valid!";
        }

        $query = "INSERT INTO menu
                  (nama_menu, kategori, harga, stok, deskripsi)
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            $nama,
            $kategori,
            $harga,
            $stok,
            $deskripsi
        ]);

        return "Menu berhasil ditambahkan!";
    }

    // Method 3: Menghapus menu
    public function hapusMenu($id) {

    try {

        // Memeriksa apakah menu sudah pernah dipesan
        $query = "SELECT COUNT(*) FROM detail_pesanan
                  WHERE id_menu = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);

        $jumlahPesanan = $stmt->fetchColumn();

        if ($jumlahPesanan > 0) {

            // Jika pernah dipesan, stok dijadikan 0
            $query = "UPDATE menu
                      SET stok = 0
                      WHERE id_menu = ?";

            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$id]);

        } else {

            // Jika belum pernah dipesan, hapus permanen
            $query = "DELETE FROM menu
                      WHERE id_menu = ?";

            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$id]);

        }

    } catch (PDOException $e) {

        return false;

    }
}

    // Mengubah data menu
    public function updateMenu($id, $nama_menu, $kategori, $harga, $stok) {

        $query = "UPDATE menu
                  SET nama_menu = ?,
                      kategori = ?,
                      harga = ?,
                      stok = ?
                  WHERE id_menu = ?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $nama_menu,
            $kategori,
            $harga,
            $stok,
            $id
        ]);
    }
    public function getMenuById($id) {
    $query = "SELECT * FROM menu WHERE id_menu = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}
