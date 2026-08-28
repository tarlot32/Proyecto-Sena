<?php
// models/Producto.php - Modelo para la gestión de productos e insumos

class Producto {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // Obtener todos los productos con datos de categoría y proveedor
    public function obtenerTodos() {
        $sql = "SELECT p.*, c.nombre_categoria, pr.nombre_empresa 
                FROM productos p
                INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                LEFT JOIN proveedores pr ON p.id_proveedor = pr.id_proveedor
                ORDER BY p.id_producto DESC";
        $resultado = $this->conn->query($sql);
        if (!$resultado) {
            die("Error SQL (obtenerTodos productos): " . $this->conn->error);
        }
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Obtener un solo producto por ID
    public function obtenerPorId($id_producto) {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE id_producto = ? LIMIT 1");
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Crear un nuevo producto (sin precio_compra)
    public function crear($codigo, $nombre, $descripcion, $id_categoria, $id_proveedor, $precio_venta, $stock_actual, $stock_minimo) {
        $stmt = $this->conn->prepare("INSERT INTO productos (codigo, nombre, descripcion, id_categoria, id_proveedor, precio_venta, stock_actual, stock_minimo, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'activo')");
        if (!$stmt) {
            die("Error SQL Prepare (crear producto): " . $this->conn->error);
        }
        
        $id_prov = !empty($id_proveedor) ? intval($id_proveedor) : NULL;
        $stmt->bind_param("sssiidii", $codigo, $nombre, $descripcion, $id_categoria, $id_prov, $precio_venta, $stock_actual, $stock_minimo);
        $resultado = $stmt->execute();
        if (!$resultado) {
            die("Error de inserción MySQL: " . $stmt->error);
        }
        return $resultado;
    }

    // Actualizar un producto existente
    public function actualizar($id_producto, $codigo, $nombre, $descripcion, $id_categoria, $id_proveedor, $precio_venta, $stock_actual, $stock_minimo) {
        $stmt = $this->conn->prepare("UPDATE productos SET codigo = ?, nombre = ?, descripcion = ?, id_categoria = ?, id_proveedor = ?, precio_venta = ?, stock_actual = ?, stock_minimo = ? WHERE id_producto = ?");
        if (!$stmt) {
            die("Error SQL Prepare (actualizar producto): " . $this->conn->error);
        }

        $id_prov = !empty($id_proveedor) ? intval($id_proveedor) : NULL;
        $stmt->bind_param("sssiidiii", $codigo, $nombre, $descripcion, $id_categoria, $id_prov, $precio_venta, $stock_actual, $stock_minimo, $id_producto);
        $resultado = $stmt->execute();
        if (!$resultado) {
            die("Error de actualización MySQL: " . $stmt->error);
        }
        return $resultado;
    }

    // Eliminar producto por ID
    public function eliminar($id_producto) {
        $stmt = $this->conn->prepare("DELETE FROM productos WHERE id_producto = ?");
        if (!$stmt) {
            die("Error SQL Prepare (eliminar producto): " . $this->conn->error);
        }
        $stmt->bind_param("i", $id_producto);
        return $stmt->execute();
    }
}
?>
