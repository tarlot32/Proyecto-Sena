<?php
// models/Reporte.php - Modelo para la Generación de Analítica y Reportes de Ventas

class Reporte {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    /**
     * Obtiene los productos más vendidos ordenados por cantidad de unidades vendidas.
     * @param int $limite
     * @return array
     */
    public function obtenerProductosMasVendidos($limite = 10) {
        $limite = intval($limite);
        $sql = "SELECT 
                    p.id_producto,
                    p.codigo,
                    p.nombre,
                    p.precio_venta,
                    p.stock_actual,
                    c.nombre_categoria,
                    COALESCE(SUM(dv.cantidad), 0) AS total_unidades,
                    COALESCE(SUM(dv.subtotal), 0) AS total_recaudado
                FROM productos p
                INNER JOIN detalle_ventas dv ON p.id_producto = dv.id_producto
                INNER JOIN ventas v ON dv.id_venta = v.id_venta
                LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
                WHERE v.estado = 'confirmada'
                GROUP BY p.id_producto, p.codigo, p.nombre, p.precio_venta, p.stock_actual, c.nombre_categoria
                ORDER BY total_unidades DESC, total_recaudado DESC
                LIMIT {$limite}";

        $res = $this->conn->query($sql);
        if (!$res) {
            // Si la consulta falla o no hay datos con JOIN estricto, intenta consulta amplia
            return [];
        }

        return $res->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Obtiene el acumulado de ventas por mes de los últimos N meses para el gráfico de barras.
     * @param int $meses
     * @return array
     */
    public function obtenerVentasUltimosMeses($meses = 6) {
        $meses = intval($meses);
        $sql = "SELECT 
                    DATE_FORMAT(fecha_hora, '%Y-%m') AS anio_mes,
                    YEAR(fecha_hora) AS anio,
                    MONTH(fecha_hora) AS mes_num,
                    COUNT(id_venta) AS cantidad_ventas,
                    COALESCE(SUM(total), 0) AS total_mes
                FROM ventas
                WHERE estado = 'confirmada'
                  AND fecha_hora >= DATE_SUB(CURDATE(), INTERVAL {$meses} MONTH)
                GROUP BY DATE_FORMAT(fecha_hora, '%Y-%m'), YEAR(fecha_hora), MONTH(fecha_hora)
                ORDER BY anio_mes ASC";

        $res = $this->conn->query($sql);
        if (!$res) {
            return [];
        }

        $mesesNombres = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $datos = [];
        while ($row = $res->fetch_assoc()) {
            $num = intval($row['mes_num']);
            $nombreMes = ($mesesNombres[$num] ?? 'Mes ' . $num) . ' ' . $row['anio'];
            $row['mes_nombre'] = $nombreMes;
            $datos[] = $row;
        }

        return $datos;
    }

    /**
     * Obtiene métricas clave generales para el módulo de reportes.
     * @return array
     */
    public function obtenerMeticasGenerales() {
        // Total histórico o general recaudado
        $sqlTotal = "SELECT COALESCE(SUM(total), 0) AS total_historico, COUNT(id_venta) AS total_ordenes FROM ventas WHERE estado = 'confirmada'";
        $resTotal = $this->conn->query($sqlTotal);
        $dataTotal = $resTotal ? $resTotal->fetch_assoc() : ['total_historico' => 0, 'total_ordenes' => 0];

        // Total unidades vendidas
        $sqlUnidades = "SELECT COALESCE(SUM(dv.cantidad), 0) AS unidades_totales 
                        FROM detalle_ventas dv 
                        INNER JOIN ventas v ON dv.id_venta = v.id_venta 
                        WHERE v.estado = 'confirmada'";
        $resUnidades = $this->conn->query($sqlUnidades);
        $dataUnidades = $resUnidades ? $resUnidades->fetch_assoc() : ['unidades_totales' => 0];

        // Producto más vendido (Top 1)
        $topProd = $this->obtenerProductosMasVendidos(1);
        $productoEstrella = !empty($topProd) ? $topProd[0]['nombre'] : 'Sin registro';

        return [
            'total_historico' => floatval($dataTotal['total_historico']),
            'total_ordenes' => intval($dataTotal['total_ordenes']),
            'unidades_totales' => intval($dataUnidades['unidades_totales']),
            'producto_estrella' => $productoEstrella
        ];
    }
}
?>
