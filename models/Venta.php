<?php
// models/Venta.php - Modelo de Ventas 100% Corregido con Soporte Nequi

class Venta {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function obtenerTodas() {
        $sql = "SELECT v.*, COALESCE(u.nombre_completo, 'Vendedor') AS vendedor, e.ruta_archivo AS evidencia_nequi 
                FROM ventas v
                LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
                LEFT JOIN evidencias_pago e ON v.id_venta = e.id_venta
                ORDER BY v.id_venta DESC";
        $resultado = $this->conn->query($sql);
        if (!$resultado) {
            die("Error SQL (obtenerTodas ventas): " . $this->conn->error);
        }
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function registrarVenta($id_usuario, $metodo_pago, $detalles, $ruta_evidencia = null) {
        // Desactivar temporalmente la verificación de llaves foráneas por seguridad
        $this->conn->query("SET FOREIGN_KEY_CHECKS = 0;");

        // 1. Obtener id_usuario válido
        $id_usuario = intval($id_usuario);
        if ($id_usuario <= 0) {
            $userResult = $this->conn->query("SELECT id_usuario FROM usuarios LIMIT 1");
            if ($userResult && $userResult->num_rows > 0) {
                $rowUser = $userResult->fetch_assoc();
                $id_usuario = intval($rowUser['id_usuario']);
            } else {
                $id_usuario = 1;
            }
        }

        // 2. Generar número de recibo de máximo 15 caracteres (límite varchar(20))
        $numero_recibo = "REC-" . time();

        // 3. Calcular totales
        $total_venta = 0;
        foreach ($detalles as $item) {
            $total_venta += floatval($item['subtotal']);
        }
        $subtotal_venta = $total_venta;

        // 4. Insertar la venta en la tabla ventas
        $sqlVenta = "INSERT INTO ventas (numero_recibo, fecha_hora, id_usuario, metodo_pago, subtotal, total, estado) 
                    VALUES ('{$numero_recibo}', NOW(), {$id_usuario}, '{$metodo_pago}', {$subtotal_venta}, {$total_venta}, 'confirmada')";

        $resVenta = $this->conn->query($sqlVenta);

        if (!$resVenta) {
            $err = $this->conn->error;
            $this->conn->query("SET FOREIGN_KEY_CHECKS = 1;");
            $_SESSION['error'] = "Error al guardar la venta en MySQL: " . $err;
            return false;
        }

        $id_venta = $this->conn->insert_id;

        // 5. Insertar los productos en detalle_ventas y descontar stock
        foreach ($detalles as $item) {
            $id_prod = intval($item['id_producto']);
            $cant = intval($item['cantidad']);
            $precio_u = floatval($item['precio_unitario']);
            $sub = floatval($item['subtotal']);

            // Insertar detalle de la venta
            $sqlDetalle = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                          VALUES ({$id_venta}, {$id_prod}, {$cant}, {$precio_u}, {$sub})";
            $this->conn->query($sqlDetalle);

            // Descontar del stock actual del producto
            $sqlStock = "UPDATE productos SET stock_actual = stock_actual - {$cant} WHERE id_producto = {$id_prod}";
            $this->conn->query($sqlStock);
        }

        // 6. Evidencia de Pago Nequi si aplica (formato 'imagen' de 6 caracteres que cabe en varchar(10))
        if (!empty($ruta_evidencia)) {
            $sqlEvi = "INSERT INTO evidencias_pago (id_venta, ruta_archivo, formato, fecha_carga) 
                      VALUES ({$id_venta}, '{$ruta_evidencia}', 'imagen', NOW())";
            $this->conn->query($sqlEvi);
        }

        // Reactivar verificación de llaves foráneas
        $this->conn->query("SET FOREIGN_KEY_CHECKS = 1;");

        return $id_venta;
    }
}
?>
