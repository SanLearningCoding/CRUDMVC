<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Recycle Bin</h2>
    <div>
        <span class="badge bg-secondary">Total Data Terhapus: <?php echo $totalItems; ?></span>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <!-- Info Pagination -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="mb-0 text-muted">
                Menampilkan <?php echo count($paginatedItems); ?> dari <?php echo $totalItems; ?> data terhapus
            </p>
        </div>

        <?php if (empty($paginatedItems)): ?>
            <div class="text-center py-4">
                <i class="fas fa-trash fa-3x text-muted mb-3"></i>
                <p class="text-muted">Tidak ada data yang dihapus</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Tabel</th>
                            <th>ID</th>
                            <th>Data</th>
                            <th>Dihapus Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($paginatedItems as $item): ?>
                        <tr>
                            <td>
                                <span class="badge bg-info"><?php echo ucfirst($item['source_table']); ?></span>
                            </td>
                            <td><?php echo $item['id']; ?></td>
                            <td>
                                <?php
                                $displayData = '';
                                if ($item['source_table'] === 'customers') {
                                    $displayData = $item['name'] . ' (' . $item['email'] . ')';
                                } elseif ($item['source_table'] === 'tables') {
                                    $displayData = 'Meja ' . $item['table_number'] . ' - Kapasitas: ' . $item['capacity'];
                                } elseif ($item['source_table'] === 'menu_items') {
                                    $displayData = $item['name'] . ' - Rp ' . number_format($item['price'], 0, ',', '.');
                                } elseif ($item['source_table'] === 'reservations') {
                                    $displayData = 'Reservasi ID: ' . $item['id'] . ' - ' . $item['reservation_date'];
                                } else {
                                    $displayData = 'Data ID: ' . $item['id'];
                                }
                                echo $displayData;
                                ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($item['deleted_at'])); ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="index.php?action=recyclebin&method=restore&table=<?php echo $item['source_table']; ?>&id=<?php echo $item['id']; ?>" 
                                       class="btn btn-sm btn-success" 
                                       onclick="return confirm('Yakin ingin merestore data ini?')"
                                       title="Restore">
                                        <i class="fas fa-undo"></i> Restore
                                    </a>
                                    <a href="index.php?action=recyclebin&method=hardDelete&table=<?php echo $item['source_table']; ?>&id=<?php echo $item['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus permanen? Data tidak dapat dikembalikan!')"
                                       title="Hapus Permanen">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="index.php?action=recyclebin&page=<?php echo $page - 1; ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="index.php?action=recyclebin&page=<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="index.php?action=recyclebin&page=<?php echo $page + 1; ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>