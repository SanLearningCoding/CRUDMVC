<?php
require_once 'Controller.php';
require_once 'models/TableModel.php';

class TableController extends Controller {
    public function __construct($db) {
        $model = new TableModel($db);
        parent::__construct($model, null);
    }

    public function index() {
        $page = $_GET['page'] ?? 1;
        $perPage = 5;
        
        $tables = $this->model->getPaginated($page, $perPage);
        $totalTables = $this->model->countAll();
        $totalPages = ceil($totalTables / $perPage);
        
        include 'views/table/index.php';
    }

    public function create() {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'table_number' => $_POST['table_number'],
                'capacity' => $_POST['capacity'],
                'location' => $_POST['location'],
                'status' => $_POST['status']
            ];

            if ($this->model->create($data)) {
                $message = 'Meja berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menambahkan meja!';
                $message_type = 'danger';
            }
        }

        include 'views/table/create.php';
    }

    public function edit($id) {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'table_number' => $_POST['table_number'],
                'capacity' => $_POST['capacity'],
                'location' => $_POST['location'],
                'status' => $_POST['status']
            ];

            if ($this->model->update($id, $data)) {
                $message = 'Meja berhasil diupdate!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mengupdate meja!';
                $message_type = 'danger';
            }
        }

        $table = $this->model->getById($id);
        include 'views/table/edit.php';
    }

    public function delete($id) {
        if ($this->model->softDelete($id)) {
            $this->showMessage('Meja berhasil dihapus!', 'success');
        } else {
            $this->showMessage('Gagal menghapus meja!', 'danger');
        }
        $this->redirect('index.php?action=tables');
    }
}
?>