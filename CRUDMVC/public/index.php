<?php

header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); 
header("Pragma: no-cache");

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../controllers/Controller.php';

$page = $_GET['page'] ?? 'home';

$controller = new MainController();

$allowedMethods = ['home', 'buku', 'createBuku', 'editBuku', 'deleteBuku'];

if (in_array($page, $allowedMethods) && method_exists($controller, $page)) {
    $controller->$page();
} else {
    http_response_code(404);
    echo "Halaman tidak ditemukan";
}
?>