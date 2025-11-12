<?php
require_once 'includes/db_connect.php';

echo "=== PRUEBA FINAL DE APIs DE CONFIRMACIÓN ===\n\n";

// Usar la operación de prueba creada (ID 10002)
$operation_id = 10002;

// Simular sesión de usuario
$_SESSION['user_id'] = 1; // Usuario 1 como comprador

echo "Probando flujo completo de confirmaciones para operación ID: $operation_id\n\n";

// 1. Verificar estado inicial
$stmt = $pdo->prepare("SELECT * FROM operations WHERE id = ?");
$stmt->execute([$operation_id]);
$operation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$operation) {
    echo "❌ Operación no encontrada\n";
    exit;
}

echo "Estado inicial:\n";
echo "- Estado: {$operation['estado']}\n";
echo "- Pago confirmado comprador: " . ($operation['pago_confirmado_comprador'] ? 'SÍ' : 'NO') . "\n";
echo "- Pago confirmado vendedor: " . ($operation['pago_confirmado_vendedor'] ? 'SÍ' : 'NO') . "\n";
echo "- Entrega confirmada vendedor: " . ($operation['entrega_confirmada_vendedor'] ? 'SÍ' : 'NO') . "\n\n";

// 2. Probar confirm_payment_buyer.php (comprador confirma envío de pago)
echo "1. Probando confirm_payment_buyer.php (comprador confirma envío)...\n";
$_SESSION['user_id'] = $operation['comprador_id']; // Cambiar a comprador

// Simular POST request con JSON
$_SERVER['REQUEST_METHOD'] = 'POST';
file_put_contents('php://input', json_encode(['operation_id' => $operation_id]));

// Cambiar al directorio api para que las rutas relativas funcionen
chdir('api');
ob_start();
include 'confirm_payment_buyer.php';
chdir('..'); // Volver al directorio raíz
$response = ob_get_clean();
$data = json_decode($response, true);

if ($data && $data['success']) {
    echo "✅ Confirmación de pago del comprador: ÉXITO\n";
} else {
    echo "❌ Confirmación de pago del comprador: FALLÓ - " . ($data['message'] ?? 'Error desconocido') . "\n";
}

// 3. Verificar estado después de confirmación del comprador
$stmt->execute([$operation_id]);
$operation = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Estado después de confirmación del comprador:\n";
echo "- Pago confirmado comprador: " . ($operation['pago_confirmado_comprador'] ? 'SÍ' : 'NO') . "\n\n";

// 4. Probar confirm_payment_seller.php (vendedor confirma recepción)
echo "2. Probando confirm_payment_seller.php (vendedor confirma recepción)...\n";
$_SESSION['user_id'] = $operation['vendedor_id']; // Cambiar a vendedor

// Simular POST request con JSON
$_SERVER['REQUEST_METHOD'] = 'POST';
file_put_contents('php://input', json_encode(['operation_id' => $operation_id]));

// Cambiar al directorio api para que las rutas relativas funcionen
chdir('api');
ob_start();
include 'confirm_payment_seller.php';
chdir('..'); // Volver al directorio raíz
$response = ob_get_clean();
$data = json_decode($response, true);

if ($data && $data['success']) {
    echo "✅ Confirmación de recepción del vendedor: ÉXITO\n";
} else {
    echo "❌ Confirmación de recepción del vendedor: FALLÓ - " . ($data['message'] ?? 'Error desconocido') . "\n";
}

// 5. Verificar estado después de confirmación del vendedor
$stmt->execute([$operation_id]);
$operation = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Estado después de confirmación del vendedor:\n";
echo "- Pago confirmado vendedor: " . ($operation['pago_confirmado_vendedor'] ? 'SÍ' : 'NO') . "\n";
echo "- Estado de operación: {$operation['estado']}\n\n";

// 6. Probar confirm_delivery.php (vendedor confirma entrega física)
echo "3. Probando confirm_delivery.php (vendedor confirma entrega física)...\n";
$_SESSION['user_id'] = $operation['vendedor_id']; // Mantener como vendedor

// Simular POST request con JSON
$_SERVER['REQUEST_METHOD'] = 'POST';
file_put_contents('php://input', json_encode(['operation_id' => $operation_id]));

// Cambiar al directorio api para que las rutas relativas funcionen
chdir('api');
ob_start();
include 'confirm_delivery.php';
chdir('..'); // Volver al directorio raíz
$response = ob_get_clean();
$data = json_decode($response, true);

if ($data && $data['success']) {
    echo "✅ Confirmación de entrega del vendedor: ÉXITO\n";
} else {
    echo "❌ Confirmación de entrega del vendedor: FALLÓ - " . ($data['message'] ?? 'Error desconocido') . "\n";
}

// 7. Verificar estado después de confirmación de entrega
$stmt->execute([$operation_id]);
$operation = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Estado después de confirmación de entrega:\n";
echo "- Entrega confirmada vendedor: " . ($operation['entrega_confirmada_vendedor'] ? 'SÍ' : 'NO') . "\n";
echo "- Estado de operación: {$operation['estado']}\n\n";

// 8. Probar complete_operation.php (completar operación)
echo "4. Probando complete_operation.php (completar operación)...\n";
// Puede ser llamado por cualquiera de las partes
$_SESSION['user_id'] = $operation['comprador_id']; // Cambiar a comprador para probar

// Simular POST request con JSON
$_SERVER['REQUEST_METHOD'] = 'POST';
file_put_contents('php://input', json_encode(['operation_id' => $operation_id]));

// Cambiar al directorio api para que las rutas relativas funcionen
chdir('api');
ob_start();
include 'complete_operation.php';
chdir('..'); // Volver al directorio raíz
$response = ob_get_clean();
$data = json_decode($response, true);

if ($data && $data['success']) {
    echo "✅ Completación de operación: ÉXITO\n";
} else {
    echo "❌ Completación de operación: FALLÓ - " . ($data['message'] ?? 'Error desconocido') . "\n";
}

// 9. Verificar estado final
$stmt->execute([$operation_id]);
$operation = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Estado final:\n";
echo "- Estado: {$operation['estado']}\n";
echo "- Completada en: " . ($operation['completada_en'] ?? 'No completada') . "\n\n";

echo "=== RESUMEN DE PRUEBA ===\n";
if ($operation['estado'] === 'completada') {
    echo "✅ FLUJO COMPLETO EXITOSO: La operación se completó correctamente\n";
    echo "🎉 Las APIs de confirmación funcionan correctamente\n";
} else {
    echo "❌ FLUJO INCOMPLETO: La operación no se completó\n";
    echo "🔍 Revisa los logs de error para más detalles\n";
}

echo "\n=== LIMPIEZA ===\n";
// Limpiar la operación de prueba
$stmt = $pdo->prepare("DELETE FROM operations WHERE id = ?");
$stmt->execute([$operation_id]);
echo "Operación de prueba eliminada\n";
?>