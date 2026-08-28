<?php
// models/Usuario.php - Modelo de Gestión de Usuarios

class Usuario {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // Obtener todos los usuarios con su rol
    public function obtenerTodos() {
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario DESC";
        $resultado = $this->conn->query($sql);
        if (!$resultado) {
            die("Error SQL (obtenerTodos usuarios): " . $this->conn->error);
        }
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Obtener un usuario por ID
    public function obtenerPorId($id_usuario) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE id_usuario = ? LIMIT 1");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Obtener un usuario por Correo
    public function obtenerPorCorreo($correo) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE correo = ? LIMIT 1");
        if (!$stmt) {
            die("Error SQL Prepare: " . $this->conn->error);
        }
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Registrar un nuevo usuario
    public function registrar($nombre_completo, $correo, $contrasena_hash, $id_rol) {
        $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre_completo, correo, contrasena_hash, id_rol, estado) VALUES (?, ?, ?, ?, 'activo')");
        if (!$stmt) {
            die("Error SQL Prepare (registrar usuario): " . $this->conn->error);
        }
        $stmt->bind_param("sssi", $nombre_completo, $correo, $contrasena_hash, $id_rol);
        return $stmt->execute();
    }

    // Actualizar usuario existente
    public function actualizar($id_usuario, $nombre_completo, $correo, $id_rol, $estado, $contrasena_hash = null) {
        if (!empty($contrasena_hash)) {
            $stmt = $this->conn->prepare("UPDATE usuarios SET nombre_completo = ?, correo = ?, id_rol = ?, estado = ?, contrasena_hash = ? WHERE id_usuario = ?");
            $stmt->bind_param("ssissi", $nombre_completo, $correo, $id_rol, $estado, $contrasena_hash, $id_usuario);
        } else {
            $stmt = $this->conn->prepare("UPDATE usuarios SET nombre_completo = ?, correo = ?, id_rol = ?, estado = ? WHERE id_usuario = ?");
            $stmt->bind_param("ssisi", $nombre_completo, $correo, $id_rol, $estado, $id_usuario);
        }
        return $stmt->execute();
    }

    // Eliminar usuario por ID
    public function eliminar($id_usuario) {
        $stmt = $this->conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        if (!$stmt) {
            die("Error SQL Prepare (eliminar usuario): " . $this->conn->error);
        }
        $stmt->bind_param("i", $id_usuario);
        return $stmt->execute();
    }
}
?>
