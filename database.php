<?php
class Database {
    public $db;
    private $host = "localhost";
    private $username = "root";   
    private $password = ""; 
    private $database = "db_sepatu";

    public function __construct() {
        try {
            $this->db = new mysqli($this->host, $this->username, $this->password, $this->database);
            if ($this->db->connect_error) die("Koneksi Gagal.");
            $this->createTable();
        } catch (mysqli_sql_exception $e) {
            die("Kesalahan database.");
        }
    }

    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS produk (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            brand VARCHAR(50) NOT NULL,
            harga INT(12) NOT NULL,
            stok INT(5) NOT NULL,
            gambar VARCHAR(255)
        )";
        $this->db->query($sql);
    }

    public function insertProduk($nama, $brand, $harga, $stok, $gambar) {
        $stmt = $this->db->prepare("INSERT INTO produk (nama, brand, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiis", $nama, $brand, $harga, $stok, $gambar);
        return $stmt->execute();
    }

    public function getAllProduk() {
        $result = $this->db->query("SELECT * FROM produk ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProduk($id) {
        $stmt = $this->db->prepare("SELECT * FROM produk WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProduk($id, $nama, $brand, $harga, $stok, $gambar) {
        $stmt = $this->db->prepare("UPDATE produk SET nama=?, brand=?, harga=?, stok=?, gambar=? WHERE id=?");
        $stmt->bind_param("ssiissi", $nama, $brand, $harga, $stok, $gambar, $id);
        return $stmt->execute();
    }

    public function deleteProduk($id) {
        $stmt = $this->db->prepare("DELETE FROM produk WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    public function beliProduk($id) {
    $stmt = $this->db->prepare("UPDATE produk SET stok = stok - 1 WHERE id = ? AND stok > 0");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
    }
}