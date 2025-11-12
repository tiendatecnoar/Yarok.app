<?php
require_once __DIR__.'/includes/db_connect.php';

echo "=== VERIFICACIÓN DE ESTADOS Y FLUJOS ===\n\n";

// Verificar estados disponibles en offers
echo "Estados disponibles en tabla offers:\n";
$stmt = $pdo->query("SHOW COLUMNS FROM offers WHERE Field = 'estado'");
$column = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Estado enum: " . $column['Type'] . "\n\n";

// Verificar estados disponibles en operations
echo "Estados disponibles en tabla operations:\n";
$stmt = $pdo->query("SHOW COLUMNS FROM operations WHERE Field = 'estado'");
$column = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Estado enum: " . $column['Type'] . "\n\n";

// Verificar si hay usuarios de prueba
echo "Usuarios disponibles:\n";
$stmt = $pdo->query("SELECT id, nombre, email, credit_balance, yarok_balance FROM users LIMIT 5");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($users as $user) {
    echo "ID: {$user['id']}, Nombre: {$user['nombre']}, Email: {$user['email']}, Créditos: {$user['credit_balance']}, YAROK: {$user['yarok_balance']}\n";
}
echo "\n";

// Verificar si hay ofertas de prueba
echo "Ofertas existentes:\n";
$stmt = $pdo->query("SELECT id, user_id, tipo, monto_usd, precio_ars, estado, barrio FROM offers LIMIT 5");
$offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($offers)) {
    echo "No hay ofertas. Creando ofertas de prueba...\n";

    // Crear ofertas de prueba
    $userId = $users[0]['id'] ?? 1;
    $stmt = $pdo->prepare("INSERT INTO offers (user_id, tipo, monto_usd, precio_ars, barrio, direccion, horario, duracion_minutes, expira_en) VALUES (?, 'venta', 100, 950, 'Palermo', 'Av. Santa Fe 2000', '09:00-18:00', 60, DATE_ADD(NOW(), INTERVAL 1 DAY))");
    $stmt->execute([$userId]);
    $offerId1 = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO offers (user_id, tipo, monto_usd, precio_ars, barrio, direccion, horario, duracion_minutes, expira_en) VALUES (?, 'compra', 50, 960, 'Recoleta', 'Av. Callao 1500', '10:00-16:00', 45, DATE_ADD(NOW(), INTERVAL 1 DAY))");
    $stmt->execute([$userId]);
    $offerId2 = $pdo->lastInsertId();

    echo "Creadas ofertas de prueba: Venta ID=$offerId1, Compra ID=$offerId2\n";
} else {
    foreach($offers as $offer) {
        echo "ID: {$offer['id']}, Tipo: {$offer['tipo']}, Monto: {$offer['monto_usd']} USD, Precio: {$offer['precio_ars']} ARS, Estado: {$offer['estado']}, Barrio: {$offer['barrio']}\n";
    }
}
echo "\n";

// Verificar operaciones existentes
echo "Operaciones existentes:\n";
$stmt = $pdo->query("SELECT id, offer_id, comprador_id, vendedor_id, monto_usd, precio_ars, estado FROM operations LIMIT 5");
$operations = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($operations)) {
    echo "No hay operaciones. Esto es normal si no se han realizado transacciones.\n";
} else {
    foreach($operations as $op) {
        echo "ID: {$op['id']}, Offer: {$op['offer_id']}, Comprador: {$op['comprador_id']}, Vendedor: {$op['vendedor_id']}, Monto: {$op['monto_usd']} USD, Estado: {$op['estado']}\n";
    }
}
echo "\n";

// Verificar restricciones de estado
echo "=== PRUEBAS DE CAMBIOS DE ESTADO ===\n";

// Probar cambiar estado de oferta a 'pausada'
if (!empty($offers)) {
    $offerId = $offers[0]['id'];
    echo "Probando cambiar oferta ID=$offerId a estado 'pausada'...\n";
    try {
        $stmt = $pdo->prepare("UPDATE offers SET estado = 'pausada' WHERE id = ?");
        $result = $stmt->execute([$offerId]);
        if ($result) {
            echo "✅ Estado cambiado exitosamente a 'pausada'\n";

            // Probar cambiar de vuelta a 'activa'
            $stmt = $pdo->prepare("UPDATE offers SET estado = 'activa' WHERE id = ?");
            $result = $stmt->execute([$offerId]);
            if ($result) {
                echo "✅ Estado cambiado exitosamente a 'activa'\n";
            } else {
                echo "❌ Error al cambiar estado a 'activa'\n";
            }
        } else {
            echo "❌ Error al cambiar estado a 'pausada'\n";
        }
    } catch (Exception $e) {
        echo "❌ Error en cambio de estado: " . $e->getMessage() . "\n";
    }
}

// Verificar si hay problemas con las claves foráneas
echo "\n=== VERIFICACIÓN DE CLAVES FORÁNEAS ===\n";
$foreignKeys = [
    'offers.user_id -> users.id',
    'operations.offer_id -> offers.id',
    'operations.comprador_id -> users.id',
    'operations.vendedor_id -> users.id'
];

foreach($foreignKeys as $fk) {
    echo "Verificando FK: $fk\n";
    list($table, $column, , $refTable, $refColumn) = explode(' ', str_replace(['.', '->'], ' ', $fk));

    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM $table t LEFT JOIN $refTable r ON t.$column = r.$refColumn WHERE t.$column IS NOT NULL AND r.$refColumn IS NULL");
        $stmt->execute();
        $orphans = $stmt->fetch()['total'];

        if ($orphans > 0) {
            echo "❌ Encontrados $orphans registros huérfanos en $table.$column\n";
        } else {
            echo "✅ FK correcta: $fk\n";
        }
    } catch (Exception $e) {
        echo "❌ Error verificando FK $fk: " . $e->getMessage() . "\n";
    }
}

echo "\n=== RESUMEN DE PROBLEMAS ENCONTRADOS ===\n";
echo "Si ves errores arriba, esos son los problemas que impiden que los flujos funcionen correctamente.\n";
echo "Los principales problemas suelen ser:\n";
echo "1. Estados no permitidos en los enums\n";
echo "2. Registros huérfanos (claves foráneas rotas)\n";
echo "3. Tipos de datos incorrectos\n";
echo "4. Constraints de NOT NULL violadas\n";
?>