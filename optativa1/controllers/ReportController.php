<?php
require_once 'config/database.php';

class ReportController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index() {
        // Consultas simples para reportes
        $queryAssets = "SELECT COUNT(*) as total FROM assets";
        $stmtAssets = $this->db->prepare($queryAssets);
        $stmtAssets->execute();
        $totalAssets = $stmtAssets->fetch(PDO::FETCH_ASSOC)['total'];

        $queryTickets = "SELECT status, COUNT(*) as count FROM tickets GROUP BY status";
        $stmtTickets = $this->db->prepare($queryTickets);
        $stmtTickets->execute();
        $ticketStats = $stmtTickets->fetchAll(PDO::FETCH_ASSOC);

        $page = 'reportes';
        include_once 'views/layout.php';
    }
}
?>
