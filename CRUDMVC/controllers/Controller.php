<?php

require_once __DIR__ . '/../models/Model.php';
require_once __DIR__ . '/../views/View.php';

class MainController {
    
    private function renderView($view, $data = []) {
        ViewRenderer::render($view, $data);
    }

    public function home() {
        $this->renderView('home');
    }

    public function buku() {
        $buku_model = new Buku();
        $buku_data = $buku_model->getAll();
        
        foreach ($buku_data as &$buku) {
            $buku['status'] = $buku_model->getStatusBuku($buku['stok']);
        }
        
        $data = ['buku' => $buku_data];
        $this->renderView('buku_list', $data);
    }

    public function createBuku() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $buku_model = new Buku();
            if ($buku_model->create($_POST)) {
                header('Location: index.php?page=buku');
                exit();
            }
        } else {
            $this->renderView('buku_form');
        }
    }
    
    public function editBuku() {
        $buku_model = new Buku();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $kode_buku = $_POST['kode_buku'];
            if ($buku_model->update($kode_buku, $_POST)) {
                header('Location: index.php?page=buku');
                exit();
            }
        } else {
            $kode_buku = $_GET['kode_buku'] ?? '';
            $buku = $buku_model->getById($kode_buku);
            if ($buku) {
                $data = ['buku' => $buku];
                $this->renderView('buku_edit', $data);
            } else {
                header('Location: index.php?page=buku');
                exit();
            }
        }
    }
    
    public function deleteBuku() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $kode_buku = $_POST['kode_buku'];
            $buku_model = new Buku();
            
            if ($buku_model->delete($kode_buku)) {
                header('Location: index.php?page=buku');
                exit();
            }
        } else {
            $kode_buku = $_GET['kode_buku'] ?? '';
            $buku_model = new Buku();
            $buku = $buku_model->getById($kode_buku);
            
            if ($buku) {
                $data = ['buku' => $buku];
                $this->renderView('buku_delete', $data);
            } else {
                header('Location: index.php?page=buku');
                exit();
            }
        }
    }
}
?>