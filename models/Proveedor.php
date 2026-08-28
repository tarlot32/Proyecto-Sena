<?php
// models/Proveedor.php - Modelo para interactuar con la tabla proveedores

class Proveedor {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // Obtener todos los proveedores
    public function obtenerTodos() {
        $sql = "SELECT * FROM proveedores ORDER BY id_proveedor DESC";
        $resultado = $this->conn->query($sql);
        if (!$resultado) {
            die("Error SQL (obtenerTodos proveedores): " . $this->conn->error);
        }
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Crear un nuevo proveedor
    public function crear($nombre_empresa, $contacto, $telefono, $direccion) {
        $stmt = $this->conn->prepare("INSERT INTO proveedores (nombre_empresa, contacto, telefono, direccion) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            die("Error SQL Prepare (crear proveedor): " . $this->conn->error);
        }
        $stmt->bind_param("ssss", $nombre_empresa, $contacto, $telefono, $direccion);
        $resultado = $stmt->execute();
        if (!$resultado) {
            die("Error de inserción MySQL: " . $stmt->error);
        }
        return $resultado;
    }

    // Eliminar un proveedor por ID
    public function eliminar($id_proveedor) {
        $stmt = $this->conn->prepare("DELETE FROM proveedores WHERE id_proveedor = ?");
        if (!$stmt) {
            die("Error SQL Prepare (eliminar proveedor): " . $this->conn->error);
        }
        $stmt->bind_param("i", $id_proveedor);
        return $stmt->execute();
    }
}
?>
