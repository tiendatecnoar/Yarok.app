<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Incluir archivos necesarios
require_once '../includes/db_connect.php';
require_once '../includes/email_sender.php';

try {
    // Obtener datos del POST
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        throw new Exception('Datos inválidos');
    }

    // Validar campos requeridos
    $required_fields = ['name', 'email', 'category', 'subject', 'message'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            throw new Exception("Campo requerido faltante: $field");
        }
    }

    // Validar email
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Email inválido');
    }

    // Validar categoría
    $valid_categories = [
        'general', 'registro', 'operaciones', 'seguridad', 'tecnico', 'sugerencias', 'otro'
    ];
    if (!in_array($input['category'], $valid_categories)) {
        throw new Exception('Categoría inválida');
    }

    // Sanitizar datos
    $name = trim($input['name']);
    $email = trim($input['email']);
    $category = $input['category'];
    $subject = trim($input['subject']);
    $message = trim($input['message']);
    $phone = isset($input['phone']) ? trim($input['phone']) : null;
    $priority = isset($input['priority']) ? $input['priority'] : 'normal';

    // Generar ID único para el contacto
    $contact_id = 'CON-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));

    // Insertar en base de datos
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (
            contact_id, name, email, phone, category, subject, message, priority, status, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
    ");

    $stmt->execute([
        $contact_id, $name, $email, $phone, $category, $subject, $message, $priority
    ]);

    // Determinar email de destino según categoría
    $category_emails = [
        'general' => getenv('ADMIN_EMAIL') ?: 'admin@yarok.app',
        'registro' => getenv('ADMIN_EMAIL') ?: 'admin@yarok.app',
        'operaciones' => getenv('ADMIN_EMAIL') ?: 'admin@yarok.app',
        'seguridad' => getenv('ADMIN_EMAIL') ?: 'admin@yarok.app',
        'tecnico' => getenv('ADMIN_EMAIL') ?: 'admin@yarok.app',
        'sugerencias' => getenv('ADMIN_EMAIL') ?: 'admin@yarok.app',
        'otro' => getenv('ADMIN_EMAIL') ?: 'admin@yarok.app'
    ];

    $recipient_email = $category_emails[$category] ?? getenv('ADMIN_EMAIL') ?: 'admin@yarok.app';

    // Enviar email de confirmación al usuario
    $user_subject = "Mensaje Recibido - $contact_id";
    $user_message = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <h2 style='color: #00A884;'>Mensaje Recibido</h2>
        <p>Hola <strong>$name</strong>,</p>
        <p>Hemos recibido tu mensaje exitosamente.</p>

        <div style='background: #f0f9ff; padding: 20px; border-radius: 8px; margin: 20px 0;'>
            <h3 style='margin-top: 0; color: #0369a1;'>Detalles del Mensaje:</h3>
            <p><strong>ID del Mensaje:</strong> $contact_id</p>
            <p><strong>Categoría:</strong> " . ucfirst($category) . "</p>
            <p><strong>Asunto:</strong> $subject</p>
            <p><strong>Fecha:</strong> " . date('d/m/Y H:i') . "</p>
        </div>

        <p><strong>¿Qué sucede ahora?</strong></p>
        <ul>
            <li>Revisaremos tu mensaje en las próximas 24 horas</li>
            <li>Si es necesario, te contactaremos para más información</li>
            <li>Te responderemos lo antes posible</li>
        </ul>

        <p>Gracias por contactarnos.</p>

        <hr style='margin: 30px 0; border: none; border-top: 1px solid #e5e7eb;'>
        <p style='color: #6b7280; font-size: 12px;'>
            Este es un mensaje automático. Por favor no respondas a este email.
        </p>
    </div>
    ";

    send_email($email, $user_subject, $user_message);

    // Enviar notificación al equipo correspondiente
    $team_subject = "Nuevo Mensaje de Contacto - $contact_id";
    $team_message = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <h2 style='color: #00A884;'>Nuevo Mensaje de Contacto</h2>

        <div style='background: #ecfdf5; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #00A884;'>
            <h3 style='margin-top: 0; color: #065f46;'>Detalles del Mensaje:</h3>
            <p><strong>ID:</strong> $contact_id</p>
            <p><strong>Nombre:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            " . ($phone ? "<p><strong>Teléfono:</strong> $phone</p>" : "") . "
            <p><strong>Categoría:</strong> " . ucfirst($category) . "</p>
            <p><strong>Prioridad:</strong> " . ucfirst($priority) . "</p>
            <p><strong>Asunto:</strong> $subject</p>
            <p><strong>Fecha:</strong> " . date('d/m/Y H:i') . "</p>
        </div>

        <div style='background: #f9fafb; padding: 20px; border-radius: 8px; margin: 20px 0;'>
            <h3 style='margin-top: 0; color: #374151;'>Mensaje:</h3>
            <p style='white-space: pre-line;'>$message</p>
        </div>

        <div style='text-align: center; margin: 30px 0;'>
            <a href='mailto:$email?subject=Re: $subject - $contact_id'
               style='background: #00A884; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; margin-right: 10px;'>
               Responder por Email
            </a>
            <a href='" . $_SERVER['HTTP_HOST'] . "/admin/contact_messages.php?id=$contact_id'
               style='background: #6b7280; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;'>
               Ver en Panel Admin
            </a>
        </div>
    </div>
    ";

    send_email($recipient_email, $team_subject, $team_message);

    // También enviar copia a administradores para seguimiento
    $admin_stmt = $pdo->prepare("SELECT email FROM users WHERE role = 'admin' AND email_notifications = 1");
    $admin_stmt->execute();
    $admins = $admin_stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($admins as $admin_email) {
        send_email($admin_email, $team_subject, $team_message);
    }

    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'contact_id' => $contact_id,
        'message' => 'Mensaje enviado exitosamente'
    ]);

} catch (Exception $e) {
    error_log("Error en contact.php: " . $e->getMessage());

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

// Si se accede directamente al archivo, mostrar página HTML
if (basename($_SERVER['PHP_SELF']) === 'contact.php' && $_SERVER['REQUEST_METHOD'] === 'GET') {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#00A884">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Contacto - Yarok.app</title>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center">
    <div class="max-w-md mx-auto p-6 bg-gray-800 rounded-2xl shadow-md">
        <h1 class="text-2xl font-bold text-emerald-400 text-center mb-4">Contacto</h1>
        <p class="text-gray-300 text-center">Esta es la API de contacto. Para enviar un mensaje, usa el formulario en la página principal.</p>
        <div class="text-center mt-6">
            <a href="../contacto.php" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-emerald-700 transition">
                Ir al Formulario de Contacto
            </a>
        </div>
    </div>
</body>
</html>
<?php
}
?>