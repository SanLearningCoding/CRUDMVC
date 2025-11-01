<?php
require_once 'Controller.php';
require_once 'models/ReservationModel.php';
require_once 'models/CustomerModel.php';
require_once 'models/TableModel.php';

class ReservationController extends Controller {
    private $customerModel;
    private $tableModel;

    public function __construct($db) {
        $model = new ReservationModel($db);
        $this->customerModel = new CustomerModel($db);
        $this->tableModel = new TableModel($db);
        parent::__construct($model, null);
    }

    public function index() {
        $page = $_GET['page'] ?? 1;
        $perPage = 5;
        
        $reservations = $this->model->getPaginatedWithDetails($page, $perPage);
        $totalReservations = $this->model->countAll();
        $totalPages = ceil($totalReservations / $perPage);
        
        include 'views/reservation/index.php';
    }

    public function create() {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'customer_id' => $_POST['customer_id'],
                'table_id' => $_POST['table_id'],
                'reservation_date' => $_POST['reservation_date'],
                'reservation_time' => $_POST['reservation_time'],
                'party_size' => $_POST['party_size'],
                'special_requests' => $_POST['special_requests'],
                'status' => $_POST['status']
            ];

            if ($this->model->create($data)) {
                $message = 'Reservasi berhasil dibuat!';
                $message_type = 'success';
            } else {
                $message = 'Gagal membuat reservasi!';
                $message_type = 'danger';
            }
        }

        $customers = $this->customerModel->getAll();
        $tables = $this->tableModel->getAll();
        include 'views/reservation/create.php';
    }

    public function edit($id) {
        $message = '';
        $message_type = '';

        if ($_POST) {
            $data = [
                'customer_id' => $_POST['customer_id'],
                'table_id' => $_POST['table_id'],
                'reservation_date' => $_POST['reservation_date'],
                'reservation_time' => $_POST['reservation_time'],
                'party_size' => $_POST['party_size'],
                'special_requests' => $_POST['special_requests'],
                'status' => $_POST['status']
            ];

            if ($this->model->update($id, $data)) {
                $message = 'Reservasi berhasil diupdate!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mengupdate reservasi!';
                $message_type = 'danger';
            }
        }

        $reservation = $this->model->getByIdWithDetails($id);
        $customers = $this->customerModel->getAll();
        $tables = $this->tableModel->getAll();
        include 'views/reservation/edit.php';
    }

    public function delete($id) {
        if ($this->model->softDelete($id)) {
            $this->showMessage('Reservasi berhasil dihapus!', 'success');
        } else {
            $this->showMessage('Gagal menghapus reservasi!', 'danger');
        }
        $this->redirect('index.php?action=reservations');
    }

    public function checkAvailability() {
    if ($_POST) {
        $date = $_POST['date'];
        $time = $_POST['time'];
        $party_size = $_POST['party_size'];
        
        $availableTables = $this->model->getAvailableTables($date, $time, $party_size);
        
        echo "<h5>Meja Tersedia:</h5>";
        if ($availableTables->rowCount() > 0) {
            echo "<ul class='list-group'>";
            while ($table = $availableTables->fetch(PDO::FETCH_ASSOC)) {
                echo "<li class='list-group-item'>";
                echo "Meja {$table['table_number']} - {$table['location']} - Kapasitas: {$table['capacity']} orang";
                echo "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p class='text-danger'>Tidak ada meja yang tersedia pada waktu tersebut.</p>";
        }
    }
}
}
?>