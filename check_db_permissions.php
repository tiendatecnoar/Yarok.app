<?php
// Verificar estructura de tablas críticas
try {
    $pdo = new PDO("mysql:host=localhost;dbname=a0030939_yarok_;charset=utf8mb4", "a0030939_admin", "14ra92MO");
    
    $tables = ['users', 'offers', 'operations', 'contact_messages', 'problem_reports'];
    
    foreach ($tables as $table) {
        echo "📋 Estructura de $table:\n";
        $stmt = $pdo->query("DESCRIBE `$table`");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($columns as $col) {
            echo "  - {$col['Field']}: {$col['Type']} ({$col['Key']})\n";
        }
        echo "\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>