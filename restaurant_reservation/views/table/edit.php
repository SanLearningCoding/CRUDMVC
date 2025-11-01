<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Data Meja</h2>
    <a href="index.php?action=tables" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="table_number" class="form-label">Nomor Meja</label>
                        <input type="text" class="form-control" id="table_number" name="table_number" 
                               value="<?php echo htmlspecialchars($table['table_number']); ?>" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Kapasitas</label>
                        <input type="number" class="form-control" id="capacity" name="capacity" 
                               value="<?php echo htmlspecialchars($table['capacity']); ?>" min="1" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi</label>
                        <select class="form-select" id="location" name="location" required>
                            <option value="indoor" <?php echo $table['location'] == 'indoor' ? 'selected' : ''; ?>>Indoor</option>
                            <option value="outdoor" <?php echo $table['location'] == 'outdoor' ? 'selected' : ''; ?>>Outdoor</option>
                            <option value="vip" <?php echo $table['location'] == 'vip' ? 'selected' : ''; ?>>VIP</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="available" <?php echo $table['status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                            <option value="occupied" <?php echo $table['status'] == 'occupied' ? 'selected' : ''; ?>>Occupied</option>
                            <option value="reserved" <?php echo $table['status'] == 'reserved' ? 'selected' : ''; ?>>Reserved</option>
                            <option value="maintenance" <?php echo $table['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Meja
            </button>
            <a href="index.php?action=tables" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>