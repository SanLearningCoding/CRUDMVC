<?php
session_start();
require_once 'config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Get action and method from URL
$action = $_GET['action'] ?? 'dashboard';
$method = $_GET['method'] ?? 'index';
$id = $_GET['id'] ?? null;
$table = $_GET['table'] ?? null;

// Route requests
switch ($action) {
    case 'reservations':
        require_once 'controllers/ReservationController.php';
        $controller = new ReservationController($db);
        break;
    case 'customers':
        require_once 'controllers/CustomerController.php';
        $controller = new CustomerController($db);
        break;
    case 'tables':
        require_once 'controllers/TableController.php';
        $controller = new TableController($db);
        break;
    case 'menu':
        require_once 'controllers/MenuController.php';
        $controller = new MenuController($db);
        break;
    case 'recyclebin':
        require_once 'controllers/RecycleBinController.php';
        $controller = new RecycleBinController($db);
        break;
    default:
        // Show dashboard
        include 'views/dashboard.php';
        exit;
}

// Execute controller method
try {
    if (method_exists($controller, $method)) {
        // Handle RecycleBinController special methods
        if ($action === 'recyclebin' && ($method === 'restore' || $method === 'hardDelete')) {
            $table = $_GET['table'] ?? null;
            if ($table && $id) {
                $controller->$method($table, $id);
            } else {
                throw new Exception("Parameter table dan id diperlukan untuk method $method!");
            }
        }
        // Handle standard methods with id parameter
        else if ($id) {
            $controller->$method($id);
        } else {
            $controller->$method();
        }
    } else {
        // Jika method tidak ditemukan, redirect ke index
        $this->redirect('index.php?action=' . $action);
    }
} catch (Exception $e) {
    // Log error
    error_log("Router Error: " . $e->getMessage());
    
    // Show user-friendly error message
    echo "<div class='container mt-5'>";
    echo "<div class='alert alert-danger'>";
    echo "<h4>Terjadi Kesalahan</h4>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
    echo "<a href='index.php?action=dashboard' class='btn btn-primary'>Kembali ke Dashboard</a>";
    echo "</div>";
}
?>