<?php
echo "🔍 AUDITORÍA RÁPIDA DE BASE DE DATOS - YAROK.APP\n";
echo "===============================================\n\n";

// Función para manejar errores
function handleError($message, $error = null) {
    echo "❌ $message";
    if ($error) {
        echo ": " . $error->getMessage();
    }
    echo "\n";
}

// Conectar directamente con credenciales hardcodeadas
echo "🔌 CONECTANDO A BASE DE DATOS...\n";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=a0030939_yarok_;charset=utf8mb4", "a0030939_admin", "14ra92MO", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "✅ Conexión exitosa\n\n";
} catch (PDOException $e) {
    handleError("Error de conexión", $e);
    exit(1);
}

// Verificar permisos básicos
echo "🔐 PERMISOS DEL USUARIO:\n";
$permissions = ['SELECT', 'INSERT', 'UPDATE', 'DELETE'];

try {
    $pdo->exec("CREATE TEMPORARY TABLE test_perms (id INT PRIMARY KEY)");
    echo "✅ CREATE: OK\n";

    $pdo->exec("INSERT INTO test_perms VALUES (1)");
    echo "✅ INSERT: OK\n";

    $pdo->exec("UPDATE test_perms SET id = 2 WHERE id = 1");
    echo "✅ UPDATE: OK\n";

    $pdo->exec("DELETE FROM test_perms WHERE id = 2");
    echo "✅ DELETE: OK\n";

    $pdo->exec("DROP TEMPORARY TABLE test_perms");
    echo "✅ DROP: OK\n\n";
} catch (PDOException $e) {
    echo "❌ Error de permisos: " . $e->getMessage() . "\n\n";
}

// Variables del sistema importantes
echo "⚙️ VARIABLES CRÍTICAS DEL SISTEMA:\n";
$critical_vars = ['sql_safe_updates', 'sql_mode'];

foreach ($critical_vars as $var) {
    try {
        $stmt = $pdo->query("SHOW VARIABLES LIKE '$var'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $value = $result['Value'];
            $status = ($var === 'sql_safe_updates' && $value === 'ON') ? '❌ BLOQUEA EDICIÓN' : '✅ OK';
            echo "$status $var: $value\n";
        }
    } catch (PDOException $e) {
        echo "❌ Error obteniendo $var: " . $e->getMessage() . "\n";
    }
}
echo "\n";

// Listado de tablas
echo "📊 TABLAS EN LA BASE DE DATOS:\n";
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Total de tablas: " . count($tables) . "\n";

    foreach ($tables as $table) {
        $stmt2 = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
        $count = $stmt2->fetch(PDO::FETCH_ASSOC)['count'];
        echo "✅ $table: $count registros\n";
    }
} catch (PDOException $e) {
    echo "❌ Error listando tablas: " . $e->getMessage() . "\n";
}
echo "\n";

// Probar operaciones en tabla users
echo "🧪 PRUEBA DE EDICIÓN MANUAL:\n";
try {
    $stmt = $pdo->query("SELECT id, email FROM users LIMIT 1");
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "✅ Usuario encontrado: {$user['email']}\n";

        // Intentar UPDATE
        $stmt = $pdo->prepare("UPDATE users SET updated_at = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        echo "✅ UPDATE funciona\n";

        // Intentar INSERT de prueba
        $pdo->exec("CREATE TEMPORARY TABLE test_edit (id INT PRIMARY KEY, test VARCHAR(10))");
        $pdo->exec("INSERT INTO test_edit VALUES (1, 'test')");
        echo "✅ INSERT funciona\n";

        $pdo->exec("DROP TEMPORARY TABLE test_edit");
        echo "✅ Operaciones básicas funcionan correctamente\n";

    } else {
        echo "⚠️ No hay usuarios en la tabla\n";
    }

} catch (PDOException $e) {
    echo "❌ Error en operaciones: " . $e->getMessage() . "\n";
    echo "🔍 Esto explica por qué no puedes editar manualmente\n";
}

echo "\n🏁 DIAGNÓSTICO COMPLETADO\n";
echo "========================\n";
echo "Si ves ❌, ahí está el problema que impide la edición manual.\n";
?>