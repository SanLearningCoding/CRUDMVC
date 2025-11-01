<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Meja</h2>
    <a href="index.php?action=tables&method=create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Meja
    </a>
</div>

<div class="card">
    <div class="card-body">
        <!-- Info Pagination -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="mb-0 text-muted">
                Menampilkan <?php echo $tables->rowCount(); ?> dari <?php echo $totalTables; ?> meja
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nomor Meja</th>
                        <th>Kapasitas</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($tables->rowCount() > 0): ?>
                        <?php while ($row = $tables->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['table_number']; ?></td>
                            <td><?php echo $row['capacity']; ?> orang</td>
                            <td>
                                <span class="badge 
                                    <?php 
                                    switch($row['location']) {
                                        case 'indoor': echo 'bg-info'; break;
                                        case 'outdoor': echo 'bg-success'; break;
                                        case 'vip': echo 'bg-warning'; break;
                                        default: echo 'bg-secondary';
                                    }
                                    ?>">
                                    <?php echo ucfirst($row['location']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    <?php 
                                    switch($row['status']) {
                                        case 'available': echo 'bg-success'; break;
                                        case 'occupied': echo 'bg-danger'; break;
                                        case 'reserved': echo 'bg-warning'; break;
                                        case 'maintenance': echo 'bg-secondary'; break;
                                        default: echo 'bg-secondary';
                                    }
                                    ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="index.php?action=tables&method=edit&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="index.php?action=tables&method=delete&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus meja ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                <i class="fas fa-chair fa-2x mb-2"></i><br>
                                Tidak ada data meja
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
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="index.php?action=tables&page=<?php echo $page - 1; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="index.php?action=tables&page=<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="index.php?action=tables&page=<?php echo $page + 1; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>