<?php
// models/categorias.php - Modelo con reporte detallado de errores MySQL

class Categoria {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function obtenerTodas() {
        $sql = "SELECT * FROM categorias ORDER BY id_categoria DESC";
        $resultado = $this->conn->query($sql);
        if (!$resultado) {
            die("Error SQL (obtenerTodas): " . $this->conn->error);
        }
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function crear($nombre_categoria, $descripcion) {
        $stmt = $this->conn->prepare("INSERT INTO categorias (nombre_categoria, descripcion) VALUES (?, ?)");
        if (!$stmt) {
            die("Error SQL Prepare (crear categoria): " . $this->conn->error);
        }
        $stmt->bind_param("ss", $nombre_categoria, $descripcion);
        $resultado = $stmt->execute();
        if (!$resultado) {
            die("Error de inserción MySQL: " . $stmt->error);
        }
        return $resultado;
    }

    public function eliminar($id_categoria) {
        $stmt = $this->conn->prepare("DELETE FROM categorias WHERE id_categoria = ?");
        if (!$stmt) {
            die("Error SQL Prepare (eliminar categoria): " . $this->conn->error);
        }
        $stmt->bind_param("i", $id_categoria);
        return $stmt->execute();
    }
}
?>
