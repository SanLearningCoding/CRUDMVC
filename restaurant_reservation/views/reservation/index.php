<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Reservasi</h2>
    <a href="index.php?action=reservations&method=create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Reservasi
    </a>
</div>

<div class="card">
    <div class="card-body">
        <!-- Info Pagination -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="mb-0 text-muted">
                Menampilkan <?php echo $reservations->rowCount(); ?> dari <?php echo $totalReservations; ?> reservasi
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Meja</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Jumlah Orang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($reservations->rowCount() > 0): ?>
                        <?php while ($row = $reservations->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo $row['customer_name']; ?></strong><br>
                                <small class="text-muted"><?php echo $row['email']; ?></small>
                            </td>
                            <td>
                                <?php echo $row['table_number']; ?><br>
                                <small class="text-muted"><?php echo ucfirst($row['location']); ?> (<?php echo $row['capacity']; ?> orang)</small>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($row['reservation_date'])); ?></td>
                            <td><?php echo date('H:i', strtotime($row['reservation_time'])); ?></td>
                            <td><?php echo $row['party_size']; ?></td>
                            <td>
                                <span class="badge 
                                    <?php 
                                    switch($row['status']) {
                                        case 'confirmed': echo 'bg-success'; break;
                                        case 'pending': echo 'bg-warning'; break;
                                        case 'cancelled': echo 'bg-danger'; break;
                                        case 'completed': echo 'bg-info'; break;
                                        default: echo 'bg-secondary';
                                    }
                                    ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="index.php?action=reservations&method=edit&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="index.php?action=reservations&method=delete&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus reservasi ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                Tidak ada data reservasi
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <!-- Previous Page -->
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="index.php?action=reservations&page=<?php echo $page - 1; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                
                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="index.php?action=reservations&page=<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <!-- Next Page -->
                <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="index.php?action=reservations&page=<?php echo $page + 1; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>