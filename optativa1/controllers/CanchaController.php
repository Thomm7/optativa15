<?php
require_once 'config/database.php';

class CanchaController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index() {
        $page = 'canchas';
        include_once 'views/layout.php';
    }
}
?>
