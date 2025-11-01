<?php
require_once 'Model.php';

class CustomerModel extends Model {
    public function __construct($db) {
        parent::__construct($db, 'customers');
    }

    public function getCustomerReservations($customer_id) {
        $query = "SELECT COUNT(*) as reservation_count FROM reservations 
                  WHERE customer_id = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $customer_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>