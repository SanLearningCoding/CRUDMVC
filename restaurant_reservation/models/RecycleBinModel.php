<?php
require_once 'Model.php';

class RecycleBinModel extends Model {
    public function __construct($db) {
        parent::__construct($db, '');
    }

    public function getAllDeleted() {
        $tables = ['customers', 'tables', 'menu_items', 'reservations', 'menu_categories'];
        $allDeleted = [];

        foreach ($tables as $table) {
            $query = "SELECT *, '$table' as source_table FROM $table WHERE deleted_at IS NOT NULL";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $allDeleted[] = $row;
            }
        }

        return $allDeleted;
    }

    // Override countAll untuk RecycleBinModel
    public function countAll() {
        $tables = ['customers', 'tables', 'menu_items', 'reservations', 'menu_categories'];
        $total = 0;

        foreach ($tables as $table) {
            $query = "SELECT COUNT(*) as count FROM $table WHERE deleted_at IS NOT NULL";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $total += $result['count'];
        }

        return $total;
    }
}
?>