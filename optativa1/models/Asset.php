<?php
class Asset {
    private $conn;
    private $table_name = "assets";

    public $id;
    public $name;
    public $category_id;
    public $total_stock;
    public $available_stock;
    public $price_per_hour;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Leer todos los activos
    public function read() {
        $query = "SELECT a.*, c.name as category_name 
                  FROM " . $this->table_name . " a
                  LEFT JOIN categories c ON a.category_id = c.id
                  ORDER BY a.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Crear activo
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET name=:name, category_id=:category_id, total_stock=:total_stock, 
                      available_stock=:available_stock, price_per_hour=:price_per_hour, status=:status";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":total_stock", $this->total_stock);
        $stmt->bindParam(":available_stock", $this->available_stock);
        $stmt->bindParam(":price_per_hour", $this->price_per_hour);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Actualizar activo
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET name=:name, category_id=:category_id, total_stock=:total_stock, 
                      available_stock=:available_stock, price_per_hour=:price_per_hour, status=:status
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":total_stock", $this->total_stock);
        $stmt->bindParam(":available_stock", $this->available_stock);
        $stmt->bindParam(":price_per_hour", $this->price_per_hour);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Eliminar activo
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
