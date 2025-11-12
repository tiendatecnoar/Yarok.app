<?php
echo "🔍 Verificación de archivos en servidor...\n\n";

echo "📂 Ruta actual del script: " . __DIR__ . "\n";
echo "📂 Ruta del proyecto (../): " . dirname(__DIR__) . "\n\n";

// Verificar .env
$env_path = __DIR__ . '/.env';
echo "🔍 Buscando .env en: $env_path\n";
if (file_exists($env_path)) {
    echo "✅ .env encontrado\n";
    echo "📄 Contenido (primeras líneas):\n";
    $lines = file($env_path);
    for ($i = 0; $i < min(5, count($lines)); $i++) {
        echo "  " . trim($lines[$i]) . "\n";
    }
} else {
    echo "❌ .env NO encontrado en public_html/\n";
    echo "📁 Archivos en public_html/:\n";
    $root_files = scandir(__DIR__);
    foreach ($root_files as $file) {
        if ($file[0] !== '.') {
            echo "  - $file\n";
        }
    }
}

echo "\n";

// Verificar includes
$includes_path = __DIR__ . '/';
echo "🔍 Buscando archivos en includes/: $includes_path\n";
if (is_dir($includes_path)) {
    echo "✅ Carpeta includes/ existe\n";
    $include_files = scandir($includes_path);
    $found = [];
    foreach ($include_files as $file) {
        if ($file === 'env_loader.php' || $file === 'db_connect.php') {
            $found[] = $file;
            echo "✅ $file encontrado\n";
        }
    }
    if (empty($found)) {
        echo "❌ Ni env_loader.php ni db_connect.php encontrados en includes/\n";
        echo "📁 Archivos en includes/:\n";
        foreach ($include_files as $file) {
            if ($file[0] !== '.') {
                echo "  - $file\n";
            }
        }
    }
} else {
    echo "❌ Carpeta includes/ NO existe\n";
}

echo "\n🏁 Verificación completada.\n";
?>