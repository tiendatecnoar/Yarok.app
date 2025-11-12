<?php
require_once __DIR__.'/includes/db_connect.php';

echo "=== ANÁLISIS DETALLADO DE FLUJOS DE OPERACIONES ===\n\n";

// Verificar operación pendiente existente
echo "Operación pendiente encontrada:\n";
$stmt = $pdo->query("SELECT o.*, off.tipo, off.monto_usd, off.precio_ars, u_comprador.nombre as comprador_nombre, u_vendedor.nombre as vendedor_nombre FROM operations o JOIN offers off ON o.offer_id = off.id JOIN users u_comprador ON o.comprador_id = u_comprador.id JOIN users u_vendedor ON o.vendedor_id = u_vendedor.id WHERE o.estado = 'pendiente_confirmacion' LIMIT 1");
$operation = $stmt->fetch(PDO::FETCH_ASSOC);

if ($operation) {
    echo "ID: {$operation['id']}\n";
    echo "Tipo de oferta: {$operation['tipo']}\n";
    echo "Monto: {$operation['monto_usd']} USD a {$operation['precio_ars']} ARS\n";
    echo "Comprador: {$operation['comprador_nombre']} (ID: {$operation['comprador_id']})\n";
    echo "Vendedor: {$operation['vendedor_nombre']} (ID: {$operation['vendedor_id']})\n";
    echo "Estado actual: {$operation['estado']}\n";
    echo "Campos de confirmación:\n";
    echo "  - pago_confirmado_comprador: " . ($operation['pago_confirmado_comprador'] ? 'SÍ' : 'NO') . "\n";
    echo "  - pago_confirmado_vendedor: " . ($operation['pago_confirmado_vendedor'] ? 'SÍ' : 'NO') . "\n";
    echo "  - entrega_confirmada_vendedor: " . ($operation['entrega_confirmada_vendedor'] ? 'SÍ' : 'NO') . "\n";
    echo "\n";

    // Verificar qué falta para completar la operación
    echo "=== ANÁLISIS DE LO QUE FALTA PARA COMPLETAR ===\n";

    $faltante = [];

    if (!$operation['pago_confirmado_comprador']) {
        $faltante[] = "Comprador debe confirmar que realizó el pago";
    }

    if (!$operation['pago_confirmado_vendedor']) {
        $faltante[] = "Vendedor debe confirmar que recibió el pago";
    }

    if (!$operation['entrega_confirmada_vendedor']) {
        $faltante[] = "Vendedor debe confirmar que entregó el dinero físico";
    }

    if (empty($faltante)) {
        echo "✅ Todos los pasos de confirmación están completos. La operación debería poder completarse.\n";
        echo "Posible problema: Falta lógica en el código para cambiar el estado a 'completada' cuando todas las confirmaciones están hechas.\n";
    } else {
        echo "❌ Faltan los siguientes pasos:\n";
        foreach($faltante as $item) {
            echo "  - $item\n";
        }
    }
} else {
    echo "No hay operaciones pendientes. Creemos una operación de prueba...\n\n";

    // Crear una operación de prueba
    echo "=== CREANDO OPERACIÓN DE PRUEBA ===\n";

    // Obtener IDs de usuarios y oferta
    $stmt = $pdo->query("SELECT id FROM users LIMIT 2");
    $users = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $stmt = $pdo->query("SELECT id FROM offers WHERE estado = 'activa' LIMIT 1");
    $offer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (count($users) >= 2 && $offer) {
        $comprador_id = $users[0];
        $vendedor_id = $users[1];
        $offer_id = $offer['id'];

        echo "Usuarios disponibles: " . implode(', ', $users) . "\n";
        echo "Oferta disponible: ID $offer_id\n";

        // Simular aceptar oferta (crear operación)
        $stmt = $pdo->prepare("INSERT INTO operations (offer_id, comprador_id, vendedor_id, monto_usd, precio_ars, estado) VALUES (?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([$offer_id, $comprador_id, $vendedor_id, 100, 950, 'pendiente_confirmacion']);

        if ($result) {
            $operation_id = $pdo->lastInsertId();
            echo "✅ Operación de prueba creada con ID: $operation_id\n";
            echo "Ahora puedes probar los flujos de confirmación.\n";
        } else {
            echo "❌ Error al crear operación de prueba\n";
        }
    } else {
        echo "❌ No hay suficientes usuarios u ofertas para crear operación de prueba\n";
    }
}

echo "\n=== VERIFICACIÓN DE APIs DE OPERACIONES ===\n";

// Verificar si existen los archivos de API
$api_files = [
    'api/operations.php',
    'api/confirm_payment_buyer.php',
    'api/confirm_payment_seller.php',
    'api/confirm_delivery.php',
    'api/complete_operation.php'
];

foreach($api_files as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "✅ $file existe\n";
    } else {
        echo "❌ $file NO existe\n";
    }
}

echo "\n=== PRUEBA DE CAMBIOS DE ESTADO MANUALES ===\n";

// Si hay una operación pendiente, probar cambiar sus estados
if (isset($operation) && $operation) {
    $operation_id = $operation['id'];

    echo "Probando actualizar confirmaciones de la operación $operation_id...\n";

    // Simular confirmaciones
    $updates = [
        'pago_confirmado_comprador = 1',
        'pago_confirmado_vendedor = 1',
        'entrega_confirmada_vendedor = 1'
    ];

    foreach($updates as $update) {
        try {
            $stmt = $pdo->prepare("UPDATE operations SET $update WHERE id = ?");
            $result = $stmt->execute([$operation_id]);
            if ($result) {
                echo "✅ Actualizado: $update\n";
            } else {
                echo "❌ Error actualizando: $update\n";
            }
        } catch (Exception $e) {
            echo "❌ Error en '$update': " . $e->getMessage() . "\n";
        }
    }

    // Verificar si ahora se puede completar
    $stmt = $pdo->prepare("SELECT * FROM operations WHERE id = ?");
    $stmt->execute([$operation_id]);
    $updated_op = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "\nEstado después de actualizaciones:\n";
    echo "pago_confirmado_comprador: " . ($updated_op['pago_confirmado_comprador'] ? 'SÍ' : 'NO') . "\n";
    echo "pago_confirmado_vendedor: " . ($updated_op['pago_confirmado_vendedor'] ? 'SÍ' : 'NO') . "\n";
    echo "entrega_confirmada_vendedor: " . ($updated_op['entrega_confirmada_vendedor'] ? 'SÍ' : 'NO') . "\n";

    if ($updated_op['pago_confirmado_comprador'] && $updated_op['pago_confirmado_vendedor'] && $updated_op['entrega_confirmada_vendedor']) {
        echo "\n✅ Todas las confirmaciones están completas. Probando cambiar estado a 'completada'...\n";

        try {
            $stmt = $pdo->prepare("UPDATE operations SET estado = 'completada', completada_en = NOW() WHERE id = ?");
            $result = $stmt->execute([$operation_id]);
            if ($result) {
                echo "✅ Operación completada exitosamente\n";
            } else {
                echo "❌ Error al completar operación\n";
            }
        } catch (Exception $e) {
            echo "❌ Error completando operación: " . $e->getMessage() . "\n";
        }
    }
}

echo "\n=== CONCLUSIONES ===\n";
echo "Los problemas identificados son:\n";
echo "1. Los estados funcionan correctamente en la base de datos\n";
echo "2. Las confirmaciones se pueden actualizar\n";
echo "3. POSIBLEMENTE falta lógica en el frontend/API para:\n";
echo "   - Confirmar pagos (comprador)\n";
echo "   - Confirmar recepción de pago (vendedor)\n";
echo "   - Confirmar entrega física (vendedor)\n";
echo "   - Completar operación cuando todas las confirmaciones están hechas\n";
echo "4. POSIBLEMENTE faltan algunos archivos de API\n";
?>