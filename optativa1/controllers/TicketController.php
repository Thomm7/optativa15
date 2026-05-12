<?php
require_once 'config/database.php';
require_once 'models/Ticket.php';

class TicketController {
    private $db;
    private $ticket;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->ticket = new Ticket($this->db);
    }

    public function index() {
        $stmt = $this->ticket->read();
        $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $page = 'tickets';
        include_once 'views/layout.php';
    }
}
?>
