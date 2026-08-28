<?php
// models/CierreCaja.php - Modelo de Cierre de Caja con Almacenamiento de Gastos Acumulados

class CierreCaja {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
        // Asegurar que exista la columna total_gastos en cierres_caja
        $checkCol = $this->conn->query("SHOW COLUMNS FROM cierres_caja LIKE 'total_gastos'");
        if ($checkCol && $checkCol->num_rows == 0) {
            $this->conn->query("ALTER TABLE cierres_caja ADD COLUMN total_gastos DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER monto_sistema");
        }
    }

    // Obtener la hora de la primera venta del turno actual (sin cerrar)
    public function obtenerHoraAperturaHoy() {
        $sql = "SELECT MIN(fecha_hora) AS primera_venta 
                FROM ventas 
                WHERE estado = 'confirmada' AND id_cierre IS NULL";
        $res = $this->conn->query($sql);
        if ($res) {
            $row = $res->fetch_assoc();
            if (!empty($row['primera_venta'])) {
                return date('Y-m-d\TH:i', strtotime($row['primera_venta']));
            }
        }
        return date('Y-m-d\T08:00');
    }

    // Obtener el conteo de ventas del turno actual sin cerrar
    public function obtenerConteoVentasHoy() {
        $sql = "SELECT COUNT(*) AS total_ventas 
                FROM ventas 
                WHERE estado = 'confirmada' AND id_cierre IS NULL";
        $res = $this->conn->query($sql);
        if ($res) {
            $row = $res->fetch_assoc();
            return intval($row['total_ventas'] ?? 0);
        }
        return 0;
    }

    // Obtener el total bruto de ventas del turno actual (sin descontar gastos)
    public function obtenerTotalVentasTurno() {
        $sql = "SELECT SUM(total) AS total_ventas 
                FROM ventas 
                WHERE estado = 'confirmada' AND id_cierre IS NULL";
        $res = $this->conn->query($sql);
        if ($res) {
            $row = $res->fetch_assoc();
            return floatval($row['total_ventas'] ?? 0);
        }
        return 0;
    }

    // Obtener el total de gastos/egresos acumulados durante el turno actual (desde el último cierre)
    public function obtenerTotalGastosTurno() {
        $sqlUltimoCierre = "SELECT MAX(hora_cierre) AS ultima_hora FROM cierres_caja";
        $resUltimo = $this->conn->query($sqlUltimoCierre);
        $ultimaHora = null;
        if ($resUltimo && $row = $resUltimo->fetch_assoc()) {
            $ultimaHora = $row['ultima_hora'];
        }

        if (!empty($ultimaHora)) {
            $sql = "SELECT SUM(monto) AS total_gastos FROM gastos WHERE fecha >= '{$ultimaHora}'";
        } else {
            $sql = "SELECT SUM(monto) AS total_gastos FROM gastos WHERE DATE(fecha) = CURDATE()";
        }

        $res = $this->conn->query($sql);
        if ($res) {
            $row = $res->fetch_assoc();
            return floatval($row['total_gastos'] ?? 0);
        }
        return 0;
    }

    // Obtener el monto neto en sistema (Ventas Brutas - Gastos Acumulados)
    public function obtenerMontoSistemaHoy() {
        $ventas = $this->obtenerTotalVentasTurno();
        $gastos = $this->obtenerTotalGastosTurno();
        return $ventas - $gastos;
    }

    // Obtener historial de cierres de caja con responsable
    public function obtenerTodos() {
        $sql = "SELECT c.*, u.nombre_completo AS responsable 
                FROM cierres_caja c
                INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                ORDER BY c.id_cierre DESC";
        $resultado = $this->conn->query($sql);
        if (!$resultado) {
            die("Error SQL (obtenerTodos cierres_caja): " . $this->conn->error);
        }
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Realizar Cierre de Caja e insertar datos completos en cierres_caja (incluyendo total_gastos)
    public function realizarCierre($id_usuario, $monto_fisico, $monto_sistema = null, $hora_apertura = null, $hora_cierre = null) {
        $this->conn->query("SET FOREIGN_KEY_CHECKS = 0;");

        $total_gastos = $this->obtenerTotalGastosTurno();

        // 1. Obtener o usar monto sistema del turno actual (Ventas - Gastos)
        if ($monto_sistema === null) {
            $monto_sistema = $this->obtenerMontoSistemaHoy();
        } else {
            $monto_sistema = floatval($monto_sistema);
        }

        $monto_fisico = floatval($monto_fisico);
        
        // 2. Cálculo automático de la diferencia
        $diferencia = $monto_fisico - $monto_sistema;

        // 3. Determinar estado de cierre automático
        if (abs($diferencia) < 0.01) {
            $estado_cierre = 'cuadrado';
            $diferencia = 0;
        } elseif ($diferencia < 0) {
            $estado_cierre = 'faltante';
        } else {
            $estado_cierre = 'sobrante';
        }

        $id_usuario = intval($id_usuario);
        $apertura_sql = !empty($hora_apertura) ? "'" . date('Y-m-d H:i:s', strtotime($hora_apertura)) . "'" : "NOW()";
        $cierre_sql = !empty($hora_cierre) ? "'" . date('Y-m-d H:i:s', strtotime($hora_cierre)) . "'" : "NOW()";

        // 4. Insertar en la tabla cierres_caja incluyendo total_gastos acumulados
        $sqlCierre = "INSERT INTO cierres_caja (fecha, id_usuario, monto_sistema, total_gastos, monto_fisico, diferencia, estado_cierre, hora_apertura, hora_cierre) 
                      VALUES (CURDATE(), {$id_usuario}, {$monto_sistema}, {$total_gastos}, {$monto_fisico}, {$diferencia}, '{$estado_cierre}', {$apertura_sql}, {$cierre_sql})";

        if (!$this->conn->query($sqlCierre)) {
            $this->conn->query("SET FOREIGN_KEY_CHECKS = 1;");
            $_SESSION['error'] = "Error MySQL al registrar cierre de caja: " . $this->conn->error;
            return false;
        }

        $id_cierre = $this->conn->insert_id;

        // 5. Vincular TODAS las ventas pendientes del turno al id_cierre (REINICIA VENTA Y MONTO DEL SISTEMA A 0)
        $this->conn->query("UPDATE ventas SET id_cierre = {$id_cierre} WHERE id_cierre IS NULL");

        $this->conn->query("SET FOREIGN_KEY_CHECKS = 1;");
        return $id_cierre;
    }
}
?>
