<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Data Reservasi</h2>
    <a href="index.php?action=reservations" class="btn btn-secondary">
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
                        <label for="customer_id" class="form-label">Pelanggan</label>
                        <select class="form-select" id="customer_id" name="customer_id" required>
                            <option value="">Pilih Pelanggan</option>
                            <?php 
                            $customers->execute(); // Reset pointer
                            while ($customer = $customers->fetch(PDO::FETCH_ASSOC)): 
                            ?>
                                <option value="<?php echo $customer['id']; ?>" 
                                    <?php echo $reservation['customer_id'] == $customer['id'] ? 'selected' : ''; ?>>
                                    <?php echo $customer['name']; ?> (<?php echo $customer['email']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="table_id" class="form-label">Meja</label>
                        <select class="form-select" id="table_id" name="table_id" required>
                            <option value="">Pilih Meja</option>
                            <?php 
                            $tables->execute(); // Reset pointer
                            while ($table = $tables->fetch(PDO::FETCH_ASSOC)): 
                            ?>
                                <option value="<?php echo $table['id']; ?>" 
                                    <?php echo $reservation['table_id'] == $table['id'] ? 'selected' : ''; ?>>
                                    <?php echo $table['table_number']; ?> - 
                                    <?php echo ucfirst($table['location']); ?> - 
                                    Kapasitas: <?php echo $table['capacity']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="reservation_date" class="form-label">Tanggal Reservasi</label>
                        <input type="date" class="form-control" id="reservation_date" name="reservation_date" 
                               value="<?php echo $reservation['reservation_date']; ?>" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="reservation_time" class="form-label">Waktu Reservasi</label>
                        <input type="time" class="form-control" id="reservation_time" name="reservation_time" 
                               value="<?php echo $reservation['reservation_time']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="party_size" class="form-label">Jumlah Orang</label>
                        <input type="number" class="form-control" id="party_size" name="party_size" 
                               value="<?php echo $reservation['party_size']; ?>" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" <?php echo $reservation['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $reservation['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $reservation['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="completed" <?php echo $reservation['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="special_requests" class="form-label">Permintaan Khusus</label>
                <textarea class="form-control" id="special_requests" name="special_requests" rows="3"><?php echo htmlspecialchars($reservation['special_requests']); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Reservasi
            </button>
            <a href="index.php?action=reservations" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>