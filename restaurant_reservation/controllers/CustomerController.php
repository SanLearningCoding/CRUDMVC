<?php
require_once 'Controller.php';
require_once 'models/CustomerModel.php';

class CustomerController extends Controller {
    public function __construct($db) {
        $model = new CustomerModel($db);
        parent::__construct($model, null);
    }

    public function index() {
        $page = $_GET['page'] ?? 1;
        $perPage = 5;
        
        $customers = $this->model->getPaginated($page, $perPage);
        $totalCustomers = $this->model->countAll();
        $totalPages = ceil($totalCustomers / $perPage);
        
        include 'views/customer/index.php';
    }

    public function create() {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone']
            ];

            if ($this->model->create($data)) {
                $this->showMessage('Pelanggan berhasil ditambahkan!', 'success');
                $this->redirect('index.php?action=customers');
                return;
            } else {
                $message = 'Gagal menambahkan pelanggan!';
                $message_type = 'danger';
            }
        }

        include 'views/customer/create.php';
    }

    public function edit($id) {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone']
            ];

            if ($this->model->update($id, $data)) {
                $this->showMessage('Pelanggan berhasil diupdate!', 'success');
                $this->redirect('index.php?action=customers');
                return;
            } else {
                $message = 'Gagal mengupdate pelanggan!';
                $message_type = 'danger';
            }
        }

        $customer = $this->model->getById($id);
        if (!$customer) {
            $this->showMessage('Pelanggan tidak ditemukan!', 'danger');
            $this->redirect('index.php?action=customers');
            return;
        }

        include 'views/customer/edit.php';
    }

    public function delete($id) {
        if ($this->model->softDelete($id)) {
            $this->showMessage('Pelanggan berhasil dihapus!', 'success');
        } else {
            $this->showMessage('Gagal menghapus pelanggan!', 'danger');
        }
        $this->redirect('index.php?action=customers');
    }
}
?>