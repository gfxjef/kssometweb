<?php
// Configuración
$destinatario = "ventas@kossomet.com";
$asunto = "Nuevo mensaje de contacto desde la web KOSSOMET";

// Verificar que es una petición POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Obtener y limpiar datos del formulario
    $nombres = isset($_POST['nombres']) ? trim($_POST['nombres']) : '';
    $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';
    $ruc = isset($_POST['ruc']) ? trim($_POST['ruc']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';
    
    // Validar campos requeridos
    if (empty($nombres) || empty($dni) || empty($telefono) || empty($email) || empty($mensaje)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Todos los campos marcados son obligatorios.']);
        exit;
    }
    
    // Validar formato de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'El email no tiene un formato válido.']);
        exit;
    }
    
    // Crear el contenido del email
    $contenido = "
    ========================================
    NUEVO MENSAJE DE CONTACTO - KOSSOMET
    ========================================
    
    DATOS DEL CONTACTO:
    -------------------
    Nombres: {$nombres}
    DNI: {$dni}
    RUC: {$ruc}
    Teléfono: {$telefono}
    Email: {$email}
    
    MENSAJE:
    --------
    {$mensaje}
    
    ========================================
    Fecha y hora: " . date('d/m/Y H:i:s') . "
    IP del cliente: " . $_SERVER['REMOTE_ADDR'] . "
    ========================================
    ";
    
    // Configurar headers del email
    $headers = "From: no-reply@kossomet.com\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Enviar el email
    if (mail($destinatario, $asunto, $contenido, $headers)) {
        // Éxito
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Mensaje enviado correctamente.']);
    } else {
        // Error al enviar
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al enviar el mensaje. Inténtelo más tarde.']);
    }
    
} else {
    // Método no permitido
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>