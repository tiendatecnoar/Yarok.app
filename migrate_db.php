<?php
require_once 'includes/db_connect.php';

// Configuración de base local (localhost)
$local_host = 'localhost';
$local_dbname = 'yarok_app';
$local_user = 'root';
$local_pass = '';

try {
    // Conectar a base local
    $local_pdo = new PDO("mysql:host=$local_host;dbname=$local_dbname;charset=utf8mb4", $local_user, $local_pass);
    $local_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Conectar a base de producción (hardcodeado para Ferozo)
    $prod_host = 'a0030939.ferozo.com';
    $prod_dbname = 'a0030939_yarok_';
    $prod_user = 'a0030939_admin';
    $prod_pass = '14ra92MO';

    $prod_pdo = new PDO("mysql:host=$prod_host;dbname=$prod_dbname;charset=utf8mb4", $prod_user, $prod_pass);
    $prod_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conectado a ambas bases de datos.\n";

    // Obtener todas las tablas de la base local
    $local_tables = $local_pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas en localhost: " . implode(', ', $local_tables) . "\n";

    // Obtener tablas de producción
    $prod_tables = $prod_pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas en producción: " . implode(', ', $prod_tables) . "\n";

    $tables = $local_tables;

    // Deshabilitar foreign key checks en producción
    $prod_pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    // Para cada tabla, dropear en producción y copiar estructura y datos
    foreach ($tables as $table) {
        echo "Migrando tabla: $table\n";

        try {
            // Dropear tabla en producción si existe
            $prod_pdo->exec("DROP TABLE IF EXISTS `$table`");

            // Obtener CREATE TABLE de local
            $create_stmt = $local_pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
            $create_sql = $create_stmt['Create Table'];

            // Crear tabla en producción
            $prod_pdo->exec($create_sql);

            // Copiar datos
            $data = $local_pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($data)) {
                $columns = array_keys($data[0]);
                $placeholders = str_repeat('?,', count($columns) - 1) . '?';
                $insert_sql = "INSERT INTO `$table` (" . implode(',', array_map(function($col) { return "`$col`"; }, $columns)) . ") VALUES ($placeholders)";
                $stmt = $prod_pdo->prepare($insert_sql);

                foreach ($data as $row) {
                    $stmt->execute(array_values($row));
                }
            }

            echo "Tabla $table migrada.\n";
        } catch (PDOException $e) {
            echo "Error migrando tabla $table: " . $e->getMessage() . "\n";
            continue;
        }
    }

    // Rehabilitar foreign key checks
    $prod_pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo "Migración completada exitosamente.\n";

} catch (PDOException $e) {
    die("Error en migración: " . $e->getMessage());
}
?>