<?php
echo "=== PRUEBA FINAL DE APIs DE CONFIRMACIÓN ===\n\n";

// Usar la operación de prueba creada (ID 10002)
$operation_id = 10002;

// Función para probar API con curl
function testAPI($apiFile, $userId, $operationId, $description) {
    echo "Probando $apiFile ($description)...\n";

    // Iniciar sesión curl para mantener cookies
    static $ch = null;
    if ($ch === null) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_COOKIEJAR, ''); // Habilitar cookies
        curl_setopt($ch, CURLOPT_COOKIEFILE, ''); // Habilitar cookies
    }

    // Primero obtener la página de login para establecer sesión
    curl_setopt($ch, CURLOPT_URL, "http://localhost/yarok.app/public/login.php");
    curl_setopt($ch, CURLOPT_POST, false);
    curl_exec($ch); // Solo para obtener cookies de sesión

    // Simular login (esto es simplificado, en producción usarías credenciales reales)
    curl_setopt($ch, CURLOPT_URL, "http://localhost/yarok.app/api/auth.php");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'email' => 'test@example.com',
        'password' => 'testpass'
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_exec($ch); // Login

    // Ahora probar la API específica
    curl_setopt($ch, CURLOPT_URL, "http://localhost/yarok.app/api/$apiFile");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['operation_id' => $operationId]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $data = json_decode($response, true);

    if ($data && $data['success']) {
        echo "✅ ÉXITO: {$data['message']}\n";
        return true;
    } else {
        echo "❌ FALLÓ (HTTP $httpCode): " . ($data['message'] ?? 'Error desconocido') . "\n";
        echo "   Respuesta completa: $response\n";
        return false;
    }
}

// Verificar que Apache/XAMPP esté corriendo
echo "Verificando que el servidor esté corriendo...\n";
$ch = curl_init("http://localhost/yarok.app/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Seguir redirects
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    echo "❌ El servidor Apache/XAMPP no está corriendo (HTTP $httpCode)\n";
    echo "Por favor inicia XAMPP y ejecuta 'apache_start.bat' o similar.\n";
    exit;
}
echo "✅ Servidor corriendo correctamente\n\n";

// Probar las APIs
echo "Probando flujo de confirmaciones...\n\n";

try {
    // 1. Comprador confirma envío de pago
    testAPI('confirm_payment_buyer.php', 1, $operation_id, 'comprador confirma envío de pago');
    echo "\n";

    // 2. Vendedor confirma recepción
    testAPI('confirm_payment_seller.php', 31, $operation_id, 'vendedor confirma recepción de pago');
    echo "\n";

    // 3. Vendedor confirma entrega física
    testAPI('confirm_delivery.php', 31, $operation_id, 'vendedor confirma entrega física');
    echo "\n";

    // 4. Completar operación
    testAPI('complete_operation.php', 1, $operation_id, 'completar operación');
    echo "\n";

    echo "=== PRUEBA COMPLETADA ===\n";
    echo "Si todas las pruebas pasaron, ¡las APIs funcionan correctamente!\n";

} catch (Exception $e) {
    echo "❌ Error durante las pruebas: " . $e->getMessage() . "\n";
}

echo "\nNota: Esta prueba requiere que XAMPP/Apache esté corriendo en localhost.\n";
?>