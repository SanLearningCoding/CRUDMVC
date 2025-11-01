<?php
require_once 'Controller.php';
require_once 'models/RecycleBinModel.php';
require_once 'models/CustomerModel.php';
require_once 'models/TableModel.php';
require_once 'models/MenuModel.php';
require_once 'models/ReservationModel.php';

class RecycleBinController extends Controller {
    private $models = [];

    public function __construct($db) {
        $model = new RecycleBinModel($db);
        parent::__construct($model, null);
        
        // Initialize models for each table
        $this->models['customers'] = new CustomerModel($db);
        $this->models['tables'] = new TableModel($db);
        $this->models['menu_items'] = new MenuModel($db);
        $this->models['reservations'] = new ReservationModel($db);
    }

    public function index() {
        $page = $_GET['page'] ?? 1;
        $perPage = 5;
        
        $deletedItems = $this->model->getAllDeleted();
        
        // Manual pagination for recycle bin since it combines multiple tables
        $totalItems = count($deletedItems);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $paginatedItems = array_slice($deletedItems, $offset, $perPage);
        
        include 'views/recyclebin/index.php';
    }

    public function restore($table, $id) {
        if (isset($this->models[$table])) {
            if ($this->models[$table]->restore($id)) {
                $this->showMessage('Data berhasil direstore!', 'success');
            } else {
                $this->showMessage('Gagal merestore data!', 'danger');
            }
        } else {
            $this->showMessage('Tabel tidak valid!', 'danger');
        }
        $this->redirect('index.php?action=recyclebin');
    }

    public function hardDelete($table, $id) {
        if (isset($this->models[$table])) {
            if ($this->models[$table]->hardDelete($id)) {
                $this->showMessage('Data berhasil dihapus permanen!', 'success');
            } else {
                $this->showMessage('Gagal menghapus data permanen!', 'danger');
            }
        } else {
            $this->showMessage('Tabel tidak valid!', 'danger');
        }
        $this->redirect('index.php?action=recyclebin');
    }
}
?>