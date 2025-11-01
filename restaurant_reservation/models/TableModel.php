<?php
require_once 'Model.php';

class TableModel extends Model {
    public function __construct($db) {
        parent::__construct($db, 'tables');
    }
}
?>