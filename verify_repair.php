<?php
echo "🔧 LIMPIANDO DUPLICADOS EN SYSTEM_SETTINGS\n";
echo "=========================================\n\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=a0030939_yarok_;charset=utf8mb4", "a0030939_admin", "14ra92MO");

    // Verificar duplicados en setting_key
    echo "📋 Verificando duplicados en setting_key...\n";
    $stmt = $pdo->query("SELECT setting_key, COUNT(*) as count FROM system_settings GROUP BY setting_key HAVING count > 1");
    $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($duplicates)) {
        echo "Duplicados encontrados:\n";
        foreach ($duplicates as $dup) {
            echo "- '{$dup['setting_key']}': {$dup['count']} veces\n";
        }

        // Eliminar filas con setting_key vacío (excepto una)
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM system_settings WHERE setting_key = '' OR setting_key IS NULL");
        $empty_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($empty_count > 1) {
            // Mantener solo una fila vacía y eliminar las demás
            $pdo->exec("DELETE t1 FROM system_settings t1 INNER JOIN system_settings t2 WHERE t1.id > t2.id AND (t1.setting_key = '' OR t1.setting_key IS NULL) AND (t2.setting_key = '' OR t2.setting_key IS NULL)");
            echo "✅ Eliminadas filas duplicadas con setting_key vacío\n";
        }
    } else {
        echo "✅ No hay duplicados en setting_key\n";
    }

    // Ahora intentar agregar la clave primaria
    echo "📋 Intentando agregar clave primaria...\n";
    $stmt = $pdo->query("SHOW KEYS FROM system_settings WHERE Key_name = 'PRIMARY'");
    $has_primary = $stmt->rowCount() > 0;

    if (!$has_primary) {
        try {
            $pdo->exec("ALTER TABLE system_settings ADD PRIMARY KEY (setting_key)");
            echo "✅ Clave primaria agregada exitosamente a system_settings\n";
        } catch (PDOException $e) {
            echo "❌ Error agregando clave primaria: " . $e->getMessage() . "\n";
        }
    } else {
        echo "✅ system_settings ya tiene clave primaria\n";
    }

    echo "\n✅ LIMPIEZA COMPLETADA\n";
    echo "======================\n";
    echo "Ahora phpMyAdmin debería funcionar correctamente.\n";

} catch (PDOException $e) {
    echo "❌ Error general: " . $e->getMessage() . "\n";
}
?>