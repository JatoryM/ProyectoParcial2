<?php
require_once __DIR__ . '/../config/Database.php';

class Equipo {
    private $conn;
    private $table_name = "equipos";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function leerTodos() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function crear($marca, $modelo, $precio, $stock) {
        $query = "INSERT INTO " . $this->table_name . " (marca, modelo, precio, stock) VALUES (:marca, :modelo, :precio, :stock)";
        $stmt = $this->conn->prepare($query);
        
        // Sanitización básica backend
        $marca = htmlspecialchars(strip_tags($marca));
        $modelo = htmlspecialchars(strip_tags($modelo));
        
        $stmt->bindParam(":marca", $marca);
        $stmt->bindParam(":modelo", $modelo);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":stock", $stock);
        
        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Obtener un solo registro por su ID
    public function leerUno($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar registro existente
    public function actualizar($id, $marca, $modelo, $precio, $stock) {
        $query = "UPDATE " . $this->table_name . " 
                  SET marca = :marca, modelo = :modelo, precio = :precio, stock = :stock 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $marca = htmlspecialchars(strip_tags($marca));
        $modelo = htmlspecialchars(strip_tags($modelo));
        
        $stmt->bindParam(":marca", $marca);
        $stmt->bindParam(":modelo", $modelo);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":stock", $stock);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }
}
?>