<?php
require_once 'Controller.php';
require_once 'models/MenuModel.php';

class MenuController extends Controller {
    public function __construct($db) {
        $model = new MenuModel($db);
        parent::__construct($model, null);
    }

    public function index() {
        $page = $_GET['page'] ?? 1;
        $perPage = 5;
        
        $menuItems = $this->model->getPaginatedWithCategory($page, $perPage);
        $totalMenuItems = $this->model->countAll();
        $totalPages = ceil($totalMenuItems / $perPage);
        
        include 'views/menu/index.php';
    }

    public function create() {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'category_id' => $_POST['category_id'],
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'is_available' => isset($_POST['is_available']) ? 1 : 0
            ];

            if ($this->model->create($data)) {
                $message = 'Menu item berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menambahkan menu item!';
                $message_type = 'danger';
            }
        }

        $categories = $this->model->getCategories();
        include 'views/menu/create.php';
    }

    public function edit($id) {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'category_id' => $_POST['category_id'],
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'is_available' => isset($_POST['is_available']) ? 1 : 0
            ];

            if ($this->model->update($id, $data)) {
                $message = 'Menu item berhasil diupdate!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mengupdate menu item!';
                $message_type = 'danger';
            }
        }

        $menuItem = $this->model->getById($id);
        $categories = $this->model->getCategories();
        include 'views/menu/edit.php';
    }

    public function delete($id) {
        if ($this->model->softDelete($id)) {
            $this->showMessage('Menu item berhasil dihapus!', 'success');
        } else {
            $this->showMessage('Gagal menghapus menu item!', 'danger');
        }
        $this->redirect('index.php?action=menu');
    }
}
?>