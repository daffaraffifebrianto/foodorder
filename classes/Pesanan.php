
<?php

class Pesanan {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getMenu() {
        $query = "SELECT * FROM menu WHERE stok > 0";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hitungTotal($items) {
        $total = 0;

        foreach ($items as $item) {
            $total += $item["harga"] * $item["jumlah"];
        }

        return $total;
    }

    public function simpanPesanan($nama, $items) {

        if (empty(trim($nama))) {
            return "Nama pelanggan harus diisi!";
        }

        $pilihan = [];

        foreach ($items as $id => $jumlah) {

            if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
                return "ID menu tidak valid!";
            }

            if (!filter_var($jumlah, FILTER_VALIDATE_INT) && $jumlah !== "0") {
                return "Jumlah pesanan tidak valid!";
            }

            if ($jumlah < 0) {
                return "Jumlah tidak boleh negatif!";
            }

            if ($jumlah > 0) {
                $pilihan[$id] = $jumlah;
            }
        }

        if (empty($pilihan)) {
            return "Silakan pilih minimal satu makanan!";
        }

        try {
            $this->conn->beginTransaction();

            $total = 0;
            $dataMenu = [];

            foreach ($pilihan as $id => $jumlah) {

                $stmt = $this->conn->prepare(
                    "SELECT * FROM menu WHERE id_menu = ? FOR UPDATE"
                );

                $stmt->execute([$id]);
                $menu = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$menu) {
                    throw new Exception("Menu tidak ditemukan!");
                }

                if ($menu["stok"] < $jumlah) {
                    throw new Exception("Stok " . $menu["nama_menu"] . " tidak mencukupi!");
                }

                $subtotal = $menu["harga"] * $jumlah;
                $total += $subtotal;

                $dataMenu[$id] = [
                    "jumlah" => $jumlah,
                    "subtotal" => $subtotal
                ];
            }

            $stmt = $this->conn->prepare(
                "INSERT INTO pesanan (nama_pelanggan, total_harga)
                 VALUES (?, ?)"
            );

            $stmt->execute([$nama, $total]);

            $idPesanan = $this->conn->lastInsertId();

            foreach ($dataMenu as $id => $data) {

                $stmt = $this->conn->prepare(
                    "INSERT INTO detail_pesanan
                    (id_pesanan, id_menu, jumlah, subtotal)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $idPesanan,
                    $id,
                    $data["jumlah"],
                    $data["subtotal"]
                ]);

                $stmt = $this->conn->prepare(
                    "UPDATE menu SET stok = stok - ? WHERE id_menu = ?"
                );

                $stmt->execute([
                    $data["jumlah"],
                    $id
                ]);
            }

            $this->conn->commit();

            return $idPesanan;

        } catch (Exception $e) {

            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            return $e->getMessage();
        }
    }
}
