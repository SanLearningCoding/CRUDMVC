<?php

class ViewRenderer {
    public static function render($view, $data = []) {
        extract($data);
        
        echo '<!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Sistem Perpustakaan</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f4f4f4; }
                .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
                .navbar { background: #333; padding: 10px; margin-bottom: 20px; }
                .navbar a { color: white; text-decoration: none; margin-right: 20px; padding: 5px 10px; }
                .navbar a:hover { background: #555; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; margin: 2px; }
                .btn-primary { background: #007bff; color: white; }
                .btn-edit { background: #28a745; color: white; }
                .btn-delete { background: #dc3545; color: white; }
                .btn-back { background: #6c757d; color: white; }
                .form-group { margin-bottom: 15px; }
                label { display: block; margin-bottom: 5px; }
                input { width: 100%; padding: 8px; border: 1px solid #ddd; }
                .status-habis { color: red; font-weight: bold; }
                .status-menipis { color: orange; font-weight: bold; }
                .status-tersedia { color: green; font-weight: bold; }
            </style>
        </head>
        <body>';

        echo '<div class="navbar">
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=buku">Data Buku</a>
        </div>';

        echo '<div class="container">';
        
        switch($view) {
            case 'home':
                self::renderHome();
                break;
            case 'buku_list':
                self::renderBukuList($buku);
                break;
            case 'buku_form':
                self::renderBukuForm();
                break;
            case 'buku_edit':
                self::renderBukuEdit($buku);
                break;
            case 'buku_delete':
                self::renderBukuDelete($buku);
                break;
            default:
                echo "<h1>Halaman tidak ditemukan</h1>";
        }
        
        echo '</div></body></html>';
    }
    
    private static function renderHome() {
    echo '<h1>Perpustakaan</h1>';
    }
    
    private static function renderBukuList($buku) {
        echo '<h1>Data Buku</h1>
        <a href="index.php?page=createBuku" class="btn btn-primary">Tambah Buku Baru</a>
        
        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>';

        if (!empty($buku)) {
            foreach ($buku as $b) {
                $statusClass = 'status-tersedia';
                if ($b['status'] == 'habis') $statusClass = 'status-habis';
                elseif ($b['status'] == 'stok menipis') $statusClass = 'status-menipis';
                
                echo "<tr>
                    <td>{$b['kode_buku']}</td>
                    <td>{$b['judul']}</td>
                    <td>{$b['penulis']}</td>
                    <td>{$b['penerbit']}</td>
                    <td>{$b['tahun_terbit']}</td>
                    <td>{$b['kategori']}</td>
                    <td>{$b['stok']}</td>
                    <td><span class='{$statusClass}'>{$b['status']}</span></td>
                    <td>
                        <a href='index.php?page=editBuku&kode_buku={$b['kode_buku']}' class='btn btn-edit'>Edit</a>
                        <a href='index.php?page=deleteBuku&kode_buku={$b['kode_buku']}' class='btn btn-delete'>Hapus</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Tidak ada data buku</td></tr>";
        }

        echo '</tbody></table>';
    }
    
    private static function renderBukuForm() {
        echo '<h1>Tambah Buku Baru</h1>
        <form action="index.php?page=createBuku" method="POST">
            <div class="form-group">
                <label>Kode Buku:</label>
                <input type="text" name="kode_buku" required>
            </div>
            <div class="form-group">
                <label>Judul:</label>
                <input type="text" name="judul" required>
            </div>
            <div class="form-group">
                <label>Penulis:</label>
                <input type="text" name="penulis" required>
            </div>
            <div class="form-group">
                <label>Penerbit:</label>
                <input type="text" name="penerbit" required>
            </div>
            <div class="form-group">
                <label>Tahun Terbit:</label>
                <input type="text" name="tahun_terbit" required>
            </div>
            <div class="form-group">
                <label>Kategori:</label>
                <input type="text" name="kategori" required>
            </div>
            <div class="form-group">
                <label>Stok:</label>
                <input type="number" name="stok" required>
            </div>
            <div class="form-group">
                <a href="index.php?page=buku" class="btn btn-back">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>';
    }
    
    private static function renderBukuEdit($buku) {
        echo '<h1>Edit Buku</h1>
        <form action="index.php?page=editBuku" method="POST">
            <input type="hidden" name="kode_buku" value="' . $buku['kode_buku'] . '">
            
            <div class="form-group">
                <label>Kode Buku:</label>
                <input type="text" value="' . $buku['kode_buku'] . '" disabled>
                <small>Kode buku tidak dapat diubah</small>
            </div>
            <div class="form-group">
                <label>Judul:</label>
                <input type="text" name="judul" value="' . $buku['judul'] . '" required>
            </div>
            <div class="form-group">
                <label>Penulis:</label>
                <input type="text" name="penulis" value="' . $buku['penulis'] . '" required>
            </div>
            <div class="form-group">
                <label>Penerbit:</label>
                <input type="text" name="penerbit" value="' . $buku['penerbit'] . '" required>
            </div>
            <div class="form-group">
                <label>Tahun Terbit:</label>
                <input type="number" name="tahun_terbit" value="' . $buku['tahun_terbit'] . '" required>
            </div>
            <div class="form-group">
                <label>Kategori:</label>
                <input type="text" name="kategori" value="' . $buku['kategori'] . '" required>
            </div>
            <div class="form-group">
                <label>Stok:</label>
                <input type="number" name="stok" value="' . $buku['stok'] . '" required>
            </div>
            <div class="form-group">
                <a href="index.php?page=buku" class="btn btn-back">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>';
    }
    
    private static function renderBukuDelete($buku) {
        echo '<h1>Hapus Buku</h1>
        <div style="background: #ffe6e6; padding: 15px; border: 1px solid red; margin: 10px 0;">
            <h3>Konfirmasi Penghapusan</h3>
            <p>Apakah Anda yakin ingin menghapus buku ini?</p>
        </div>

        <div style="background: #f9f9f9; padding: 15px; margin: 10px 0;">
            <p><strong>Kode Buku:</strong> ' . $buku['kode_buku'] . '</p>
            <p><strong>Judul:</strong> ' . $buku['judul'] . '</p>
            <p><strong>Penulis:</strong> ' . $buku['penulis'] . '</p>
        </div>

        <form action="index.php?page=deleteBuku" method="POST">
            <input type="hidden" name="kode_buku" value="' . $buku['kode_buku'] . '">
            <button type="submit" class="btn btn-delete">Ya, Hapus</button>
            <a href="index.php?page=buku" class="btn btn-back">Batal</a>
        </form>';
    }
}
?>