<?php
require_once 'Model.php';

class ReservationModel extends Model {
    public function __construct($db) {
        parent::__construct($db, 'reservations');
    }

    public function getAllWithDetails() {
        $query = "SELECT r.*, c.name as customer_name, c.email, c.phone, 
                         t.table_number, t.capacity, t.location
                  FROM reservations r
                  JOIN customers c ON r.customer_id = c.id
                  JOIN tables t ON r.table_id = t.id
                  WHERE r.deleted_at IS NULL
                  ORDER BY r.reservation_date DESC, r.reservation_time DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getPaginatedWithDetails($page = 1, $perPage = 5) {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT r.*, c.name as customer_name, c.email, c.phone, 
                         t.table_number, t.capacity, t.location
                  FROM reservations r
                  JOIN customers c ON r.customer_id = c.id
                  JOIN tables t ON r.table_id = t.id
                  WHERE r.deleted_at IS NULL
                  ORDER BY r.reservation_date DESC, r.reservation_time DESC
                  LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getByIdWithDetails($id) {
        $query = "SELECT r.*, c.name as customer_name, c.email, c.phone, 
                         t.table_number, t.capacity, t.location
                  FROM reservations r
                  JOIN customers c ON r.customer_id = c.id
                  JOIN tables t ON r.table_id = t.id
                  WHERE r.id = ? AND r.deleted_at IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAvailableTables($date, $time, $party_size) {
        $query = "SELECT * FROM tables 
                  WHERE capacity >= ? 
                  AND status = 'available'
                  AND deleted_at IS NULL
                  AND id NOT IN (
                      SELECT table_id FROM reservations 
                      WHERE reservation_date = ? 
                      AND reservation_time = ?
                      AND status IN ('pending', 'confirmed')
                      AND deleted_at IS NULL
                  )";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $party_size);
        $stmt->bindParam(2, $date);
        $stmt->bindParam(3, $time);
        $stmt->execute();
        return $stmt;
    }
}
?>