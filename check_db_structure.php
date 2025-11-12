<?php
require_once __DIR__.'/includes/db_connect.php';

$tables = ['offers', 'operations', 'users', 'trading_pairs', 'orders', 'trades'];

foreach($tables as $table) {
    echo "=== TABLA: $table ===\n";
    try {
        $stmt = $pdo->query("DESCRIBE $table");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach($columns as $col) {
            echo $col['Field'] . ' - ' . $col['Type'] . ' - ' . ($col['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . ' - ' . ($col['Default'] ? 'DEFAULT: ' . $col['Default'] : 'NO DEFAULT') . ' - ' . ($col['Key'] ? 'KEY: ' . $col['Key'] : '') . "\n";
        }
    } catch (Exception $e) {
        echo "Error al describir tabla $table: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

// Verificar datos de ejemplo
echo "=== DATOS DE EJEMPLO ===\n";

echo "Ofertas activas:\n";
try {
    $stmt = $pdo->query("SELECT id, user_id, tipo, monto, precio, estado, created_at FROM offers WHERE estado = 'activa' LIMIT 5");
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($offers as $offer) {
        echo "ID: {$offer['id']}, Tipo: {$offer['tipo']}, Monto: {$offer['monto']}, Precio: {$offer['precio']}, Estado: {$offer['estado']}\n";
    }
} catch (Exception $e) {
    echo "Error al consultar ofertas: " . $e->getMessage() . "\n";
}

echo "\nOperaciones pendientes:\n";
try {
    $stmt = $pdo->query("SELECT id, offer_id, buyer_id, seller_id, estado, created_at FROM operations WHERE estado IN ('pendiente_confirmacion', 'en_proceso') LIMIT 5");
    $operations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($operations as $op) {
        echo "ID: {$op['id']}, Offer: {$op['offer_id']}, Buyer: {$op['buyer_id']}, Seller: {$op['seller_id']}, Estado: {$op['estado']}\n";
    }
} catch (Exception $e) {
    echo "Error al consultar operaciones: " . $e->getMessage() . "\n";
}

echo "\nValores únicos en columna 'estado' de offers:\n";
try {
    $stmt = $pdo->query("SELECT DISTINCT estado FROM offers");
    $estados = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Estados encontrados: " . implode(', ', $estados) . "\n";
} catch (Exception $e) {
    echo "Error al consultar estados: " . $e->getMessage() . "\n";
}

echo "\nValores únicos en columna 'estado' de operations:\n";
try {
    $stmt = $pdo->query("SELECT DISTINCT estado FROM operations");
    $estados = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Estados encontrados: " . implode(', ', $estados) . "\n";
} catch (Exception $e) {
    echo "Error al consultar estados: " . $e->getMessage() . "\n";
}
?>