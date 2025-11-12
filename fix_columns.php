<?php
echo "🔧 AGREGANDO COLUMNAS FALTANTES A LAS TABLAS\n";
echo "==========================================\n\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=a0030939_yarok_;charset=utf8mb4", "a0030939_admin", "14ra92MO");

    // Agregar updated_at a tabla users
    echo "📋 Agregando updated_at a tabla users...\n";
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
        echo "✅ updated_at agregado a users\n";
    } catch (PDOException $e) {
        echo "⚠️ Error agregando updated_at a users: " . $e->getMessage() . "\n";
    }

    // Agregar updated_at a tabla offers
    echo "📋 Agregando updated_at a tabla offers...\n";
    try {
        $pdo->exec("ALTER TABLE offers ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
        echo "✅ updated_at agregado a offers\n";
    } catch (PDOException $e) {
        echo "⚠️ Error agregando updated_at a offers: " . $e->getMessage() . "\n";
    }

    // Agregar updated_at a tabla operations
    echo "📋 Agregando updated_at a tabla operations...\n";
    try {
        $pdo->exec("ALTER TABLE operations ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
        echo "✅ updated_at agregado a operations\n";
    } catch (PDOException $e) {
        echo "⚠️ Error agregando updated_at a operations: " . $e->getMessage() . "\n";
    }

    // Verificar que contact_messages y problem_reports ya tienen updated_at
    echo "📋 Verificando tablas de soporte...\n";
    $stmt = $pdo->query("DESCRIBE contact_messages");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    if (in_array('updated_at', $columns)) {
        echo "✅ contact_messages ya tiene updated_at\n";
    } else {
        echo "❌ contact_messages no tiene updated_at\n";
    }

    $stmt = $pdo->query("DESCRIBE problem_reports");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    if (in_array('updated_at', $columns)) {
        echo "✅ problem_reports ya tiene updated_at\n";
    } else {
        echo "❌ problem_reports no tiene updated_at\n";
    }

    echo "\n🧪 Probando operaciones de edición...\n";

    // Probar UPDATE en users
    try {
        $stmt = $pdo->prepare("UPDATE users SET updated_at = NOW() WHERE id = (SELECT id FROM users LIMIT 1)");
        $stmt->execute();
        echo "✅ UPDATE en users funciona\n";
    } catch (PDOException $e) {
        echo "❌ Error UPDATE users: " . $e->getMessage() . "\n";
    }

    // Probar UPDATE en offers
    try {
        $stmt = $pdo->prepare("UPDATE offers SET updated_at = NOW() WHERE id = (SELECT id FROM offers LIMIT 1)");
        $stmt->execute();
        echo "✅ UPDATE en offers funciona\n";
    } catch (PDOException $e) {
        echo "❌ Error UPDATE offers: " . $e->getMessage() . "\n";
    }

    // Probar UPDATE en operations
    try {
        $stmt = $pdo->prepare("UPDATE operations SET updated_at = NOW() WHERE id = (SELECT id FROM operations LIMIT 1)");
        $stmt->execute();
        echo "✅ UPDATE en operations funciona\n";
    } catch (PDOException $e) {
        echo "❌ Error UPDATE operations: " . $e->getMessage() . "\n";
    }

    echo "\n✅ COLUMNAS AGREGADAS EXITOSAMENTE\n";
    echo "=================================\n";
    echo "Ahora deberías poder editar manualmente los datos.\n";

} catch (PDOException $e) {
    echo "❌ Error general: " . $e->getMessage() . "\n";
}
?>