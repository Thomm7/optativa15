<?php
require_once 'config/database.php';

class ReservationController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!isset($_SESSION['user_id'])) {
                header("Location: index.php?page=login");
                exit;
            }

            $user_id = $_SESSION['user_id'];
            $cancha = isset($_POST['cancha']) ? $_POST['cancha'] : '';
            $fecha = isset($_POST['fecha']) ? $_POST['fecha'] : '';
            $hora = isset($_POST['hora']) ? $_POST['hora'] : '';
            $duracion = isset($_POST['duracion']) ? (int)str_replace('dur', '', $_POST['duracion']) : 1;
            
            // Calculamos un total aproximado si viene del frontend
            $total = isset($_POST['total']) ? (float)$_POST['total'] : 0.00;

            $query = "INSERT INTO reservations (user_id, cancha, fecha, hora, duracion, total) VALUES (:user_id, :cancha, :fecha, :hora, :duracion, :total)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":cancha", $cancha);
            $stmt->bindParam(":fecha", $fecha);
            $stmt->bindParam(":hora", $hora);
            $stmt->bindParam(":duracion", $duracion);
            $stmt->bindParam(":total", $total);

            if($stmt->execute()) {
                // Redirigir con mensaje de éxito
                header("Location: index.html?success=1");
            } else {
                // Falló
                header("Location: index.html?error=1");
            }
        }
    }
}
?>
