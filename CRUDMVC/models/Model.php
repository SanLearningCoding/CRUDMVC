<?php

class Buku {
    private $db;
    
    public function __construct() { 
        $this->db = Database::getInstance(); 
    }
    
    public function getAll() { 
        return $this->db->query("SELECT * FROM buku")->fetchAll(); 
    }
    
    public function getById($kode_buku) {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE kode_buku = ?");
        $stmt->execute([$kode_buku]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun_terbit, kategori, stok) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['kode_buku'], 
            $data['judul'], 
            $data['penulis'],
            $data['penerbit'], 
            $data['tahun_terbit'], 
            $data['kategori'],
            $data['stok']
        ]);
    }
    
    public function update($kode_buku, $data) {
        $stmt = $this->db->prepare("UPDATE buku SET judul = ?, penulis = ?, penerbit = ?, tahun_terbit = ?, kategori = ?, stok = ? WHERE kode_buku = ?");
        return $stmt->execute([
            $data['judul'], 
            $data['penulis'],
            $data['penerbit'], 
            $data['tahun_terbit'], 
            $data['kategori'],
            $data['stok'],
            $kode_buku
        ]);
    }
    
    public function delete($kode_buku) {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE kode_buku = ?");
        return $stmt->execute([$kode_buku]);
    }
    
    public function getStatusBuku($stok) {
        if ($stok == 0) {
            return "habis";
        } elseif ($stok <= 3) {
            return "stok menipis";
        } else {
            return "tersedia";
        }
    }
}
?>