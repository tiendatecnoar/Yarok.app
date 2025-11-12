<?php
echo "🔍 Debug de conexión a BD...\n\n";

// Verificar si el archivo .env existe
$env_path = __DIR__ . '/../.env';
if (file_exists($env_path)) {
    echo "✅ Archivo .env encontrado\n";
} else {
    echo "❌ Archivo .env NO encontrado en: $env_path\n";
}

// Verificar si env_loader.php existe
$loader_path = __DIR__ . '/../includes/env_loader.php';
if (file_exists($loader_path)) {
    echo "✅ env_loader.php encontrado\n";
} else {
    echo "❌ env_loader.php NO encontrado\n";
}

// Intentar cargar env_loader
try {
    require_once '../includes/env_loader.php';
    echo "✅ env_loader.php cargado correctamente\n";
} catch (Exception $e) {
    echo "❌ Error cargando env_loader.php: " . $e->getMessage() . "\n";
}

// Verificar variables de entorno
$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');

echo "📋 Variables de entorno:\n";
echo "  DB_HOST: " . ($host ?: 'NO DEFINIDA') . "\n";
echo "  DB_NAME: " . ($dbname ?: 'NO DEFINIDA') . "\n";
echo "  DB_USER: " . ($user ?: 'NO DEFINIDA') . "\n";
echo "  DB_PASS: " . ($pass ? 'DEFINIDA' : 'NO DEFINIDA') . "\n";

// Intentar conectar
echo "\n🔌 Intentando conectar a BD...\n";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexión exitosa a BD: $dbname\n";

    // Probar una query simple
    $stmt = $pdo->query("SELECT 1 as test");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Query de prueba exitosa: " . $result['test'] . "\n";

} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "\n";
}

echo "\n🏁 Debug completado.\n";
?>