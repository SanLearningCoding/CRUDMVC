<?php
require_once 'Model.php';

class MenuModel extends Model {
    public function __construct($db) {
        parent::__construct($db, 'menu_items');
    }

    public function getAllWithCategory() {
        $query = "SELECT mi.*, mc.name as category_name 
                  FROM menu_items mi
                  JOIN menu_categories mc ON mi.category_id = mc.id
                  WHERE mi.deleted_at IS NULL
                  ORDER BY mc.name, mi.name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getPaginatedWithCategory($page = 1, $perPage = 5) {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT mi.*, mc.name as category_name 
                  FROM menu_items mi
                  JOIN menu_categories mc ON mi.category_id = mc.id
                  WHERE mi.deleted_at IS NULL
                  ORDER BY mc.name, mi.name
                  LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getCategories() {
        $query = "SELECT * FROM menu_categories WHERE deleted_at IS NULL ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getByCategory($category_id) {
        $query = "SELECT * FROM menu_items 
                  WHERE category_id = ? AND deleted_at IS NULL AND is_available = 1
                  ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $category_id);
        $stmt->execute();
        return $stmt;
    }
}
?>