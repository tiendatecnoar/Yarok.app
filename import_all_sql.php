<?php
require_once '../includes/db_connect.php';

// Directorio con los archivos SQL
$sql_dir = __DIR__ . '/';

$files = [
    'schema.sql',
    'support_tables.sql',
    'trading_schema.sql',
    'trading_seed.sql',
    'trading_updates.sql',
    'create_disputes_system.sql',
    'create_missing_tables.sql',
    'migration_preserve_operations.sql',
    'migration_reputation.sql',
    'migration_reputation_system.sql',
    'migration_subscriptions.sql',
    'add_acepta_transferencia.sql',
    'add_alias_referrer.sql',
    'add_payment_confirmation_fields.sql',
    'add_verification_token.sql',
    'alter_users.sql',
    'remove_launchpad.sql'
];

foreach ($files as $file) {
    $file_path = $sql_dir . $file;
    if (file_exists($file_path)) {
        echo "Importando $file...\n";
        $sql = file_get_contents($file_path);
        try {
            $pdo->exec($sql);
            echo "Archivo $file importado exitosamente.\n";
        } catch (PDOException $e) {
            echo "Error importando $file: " . $e->getMessage() . "\n";
        }
    } else {
        echo "Archivo $file no encontrado.\n";
    }
}

echo "Importación completada.\n";
?>