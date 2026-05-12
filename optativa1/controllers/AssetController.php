<?php
require_once 'config/database.php';
require_once 'models/Asset.php';

class AssetController {
    private $db;
    private $asset;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->asset = new Asset($this->db);
    }

    public function index() {
        // Obtener datos para la vista
        $stmt = $this->asset->read();
        $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Cargar la vista
        $page = 'inventario';
        include_once 'views/layout.php';
    }

    // Aquí irían los métodos para crear, editar y eliminar activos (API o POST)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->asset->name = $_POST['name'];
            $this->asset->category_id = $_POST['category_id'];
            $this->asset->total_stock = $_POST['total_stock'];
            $this->asset->available_stock = $_POST['total_stock']; // Inicialmente disponible
            $this->asset->price_per_hour = $_POST['price_per_hour'];
            $this->asset->status = 'Disponible';

            if($this->asset->create()) {
                header("Location: index.php?page=inventario&success=1");
            } else {
                header("Location: index.php?page=inventario&error=1");
            }
        }
    }
}
?>
