<?php include 'views/layout/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1>Dashboard Sistem Reservasi Restoran</h1>
        <p class="lead">Selamat datang di sistem manajemen reservasi restoran</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>Reservasi</h4>
                        <h2>20</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>Pelanggan</h4>
                        <h2>20</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>Meja</h4>
                        <h2>20</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chair fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>Menu</h4>
                        <h2>20</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-utensils fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Reservasi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php
                    // Sample recent reservations
                    $recentReservations = [
                        ['customer' => 'Ahmad Fauzi', 'date' => '15/01/2024', 'time' => '18:00', 'status' => 'confirmed'],
                        ['customer' => 'Siti Rahayu', 'date' => '15/01/2024', 'time' => '19:30', 'status' => 'confirmed'],
                        ['customer' => 'Budi Santoso', 'date' => '16/01/2024', 'time' => '20:00', 'status' => 'pending'],
                    ];
                    
                    foreach ($recentReservations as $reservation):
                    ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1"><?php echo $reservation['customer']; ?></h6>
                            <small class="text-<?php echo $reservation['status'] === 'confirmed' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($reservation['status']); ?>
                            </small>
                        </div>
                        <p class="mb-1"><?php echo $reservation['date']; ?> - <?php echo $reservation['time']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Statistik Sistem</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Total Reservasi Bulan Ini
                        <span class="badge bg-primary rounded-pill">15</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Meja Tersedia
                        <span class="badge bg-success rounded-pill">18</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Reservasi Pending
                        <span class="badge bg-warning rounded-pill">3</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Data di Recycle Bin
                        <span class="badge bg-danger rounded-pill">0</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>