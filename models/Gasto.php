<?php
// models/Gasto.php - Modelo para la gestión de Gastos e Inversiones

class Gasto {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // Obtener todos los gastos registrados con nombres de proveedor y usuario
    public function obtenerTodos() {
        $sql = "SELECT g.*, COALESCE(pr.nombre_empresa, 'Gasto Operativo Interno') AS proveedor, COALESCE(u.nombre_completo, 'Usuario') AS registrado_por 
                FROM gastos g
                LEFT JOIN proveedores pr ON g.id_proveedor = pr.id_proveedor
                LEFT JOIN usuarios u ON g.id_usuario = u.id_usuario
                ORDER BY g.id_gasto DESC";
        $resultado = $this->conn->query($sql);
        if (!$resultado) {
            die("Error SQL (obtenerTodos gastos): " . $this->conn->error);
        }
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Registrar un nuevo gasto
    public function crear($tipo_gasto, $descripcion, $monto, $id_proveedor, $id_usuario) {
        $this->conn->query("SET FOREIGN_KEY_CHECKS = 0;");

        $id_prov = !empty($id_proveedor) ? intval($id_proveedor) : "NULL";
        $id_user = intval($id_usuario);
        $tipo = $this->conn->real_escape_string($tipo_gasto);
        $desc = $this->conn->real_escape_string($descripcion);
        $monto_val = floatval($monto);

        $sql = "INSERT INTO gastos (tipo_gasto, descripcion, monto, id_proveedor, id_usuario, fecha) 
                VALUES ('{$tipo}', '{$desc}', {$monto_val}, {$id_prov}, {$id_user}, NOW())";

        $res = $this->conn->query($sql);
        $this->conn->query("SET FOREIGN_KEY_CHECKS = 1;");
        return $res;
    }

    // Eliminar un gasto por ID
    public function eliminar($id_gasto) {
        $stmt = $this->conn->prepare("DELETE FROM gastos WHERE id_gasto = ?");
        if (!$stmt) {
            die("Error SQL Prepare (eliminar gasto): " . $this->conn->error);
        }
        $stmt->bind_param("i", $id_gasto);
        return $stmt->execute();
    }
}
?>
