<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Reservasi Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar bg-dark">
                <div class="position-sticky pt-3">
                    <h4 class="text-white text-center mb-4">
                        <i class="fas fa-utensils"></i> Restoran
                    </h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?action=dashboard">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?action=reservations">
                                <i class="fas fa-calendar-check"></i> Reservasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?action=customers">
                                <i class="fas fa-users"></i> Pelanggan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?action=tables">
                                <i class="fas fa-chair"></i> Meja
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?action=menu">
                                <i class="fas fa-utensils"></i> Menu
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="index.php?action=recyclebin">
                                <i class="fas fa-trash-restore"></i> Recycle Bin
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 main-content">
                <nav class="navbar navbar-light bg-light mb-4">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">
                            <?php
                            $title = "Dashboard";
                            if (isset($_GET['action'])) {
                                $action = $_GET['action'];
                                $titles = [
                                    'dashboard' => 'Dashboard',
                                    'reservations' => 'Manajemen Reservasi',
                                    'customers' => 'Manajemen Pelanggan',
                                    'tables' => 'Manajemen Meja',
                                    'menu' => 'Manajemen Menu',
                                    'recyclebin' => 'Recycle Bin'
                                ];
                                $title = $titles[$action] ?? 'Dashboard';
                            }
                            echo $title;
                            ?>
                        </span>
                    </div>
                </nav>

                <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php 
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                endif; ?>