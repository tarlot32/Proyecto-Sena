<?php
// controllers/VentaController.php - Controlador de Ventas POS
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Venta.php';

$ventaModel = new Venta($conn);
$action = $_GET['action'] ?? '';

if ($action === 'registrar') {
    $id_usuario = $_SESSION['usuario_id'] ?? 0;
    $metodo_pago = trim($_POST['metodo_pago'] ?? 'efectivo');
    $productos_json = $_POST['productos_json'] ?? '[]';

    $detalles = json_decode($productos_json, true);

    if (empty($detalles) || !is_array($detalles)) {
        $_SESSION['error'] = 'Debe agregar al menos un producto a la venta.';
        header('Location: ../views/ventas/index.php');
        exit;
    }

    // Manejo de Evidencia Nequi si fue subida
    $ruta_evidencia = null;
    if ($metodo_pago === 'nequi' && isset($_FILES['evidencia_nequi']) && $_FILES['evidencia_nequi']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['evidencia_nequi']['tmp_name'];
        $fileName = $_FILES['evidencia_nequi']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $extensionesPermitidas = array('jpg', 'jpeg', 'png', 'webp');
        if (in_array($fileExtension, $extensionesPermitidas)) {
            $uploadFileDir = __DIR__ . '/../public/img/evidencias/';
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $ruta_evidencia = 'public/img/evidencias/' . $newFileName;
            }
        }
    }

    $id_venta = $ventaModel->registrarVenta($id_usuario, $metodo_pago, $detalles, $ruta_evidencia);

    if ($id_venta) {
        $_SESSION['mensaje'] = "¡Venta Registrada! Se ha procesado la venta #{$id_venta} exitosamente en el sistema POS. Recibo generado y stock actualizado.";
    }

    header('Location: ../views/ventas/index.php');
    exit;
}
?>
