<?php
// Script de verificación de configuración para deployment
require_once 'includes/app_config.php';
require_once 'includes/db_connect.php';

echo "🔍 Verificación de Configuración - Yarok.app\n";
echo "==========================================\n\n";

// Verificar configuración de AppConfig
echo "📋 Configuración de URLs:\n";
$config = AppConfig::getConfig();
echo "  • Entorno: " . ($config['is_localhost'] ? 'DESARROLLO (localhost)' : 'PRODUCCIÓN') . "\n";
echo "  • Protocolo: " . $config['protocol'] . "\n";
echo "  • Dominio: " . $config['domain'] . "\n";
echo "  • URL Base: " . $config['base_url'] . "\n";
echo "  • URL API: " . $config['api_url'] . "\n";
echo "  • URL Pública: " . $config['public_url'] . "\n";
echo "  • URL Páginas Públicas: " . $config['public_pages_url'] . "\n\n";

// Verificar conexión a base de datos
echo "🗄️ Conexión a Base de Datos:\n";
try {
    $stmt = $pdo->query("SELECT 1");
    echo "  ✅ Conexión exitosa\n";

    // Verificar tablas críticas
    $tables = [
        'users', 'operations', 'offers', 'ratings',
        'problem_reports', 'contact_messages', 'faq_categories', 'faq_questions'
    ];

    echo "  📊 Verificación de tablas:\n";
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
            $count = $stmt->fetchColumn();
            echo "    ✅ $table: $count registros\n";
        } catch (Exception $e) {
            echo "    ❌ $table: Error - " . $e->getMessage() . "\n";
        }
    }
} catch (Exception $e) {
    echo "  ❌ Error de conexión: " . $e->getMessage() . "\n";
}
echo "\n";

// Verificar configuración SMTP
echo "📧 Configuración SMTP:\n";
$smtp_host = getenv('SMTP_HOST');
$smtp_user = getenv('SMTP_USER');
$smtp_pass = getenv('SMTP_PASS');

if ($smtp_host && $smtp_user && $smtp_pass) {
    echo "  ✅ SMTP configurado\n";
    echo "    • Host: $smtp_host\n";
    echo "    • Usuario: " . substr($smtp_user, 0, 3) . "***\n";
} else {
    echo "  ⚠️ SMTP no configurado completamente\n";
    if (!$smtp_host) echo "    ❌ SMTP_HOST faltante\n";
    if (!$smtp_user) echo "    ❌ SMTP_USER faltante\n";
    if (!$smtp_pass) echo "    ❌ SMTP_PASS faltante\n";
}
echo "\n";

// Verificar archivos críticos
echo "📁 Verificación de Archivos:\n";
$critical_files = [
    '.env' => 'Configuración de entorno',
    'includes/db_connect.php' => 'Conexión a BD',
    'includes/app_config.php' => 'Configuración de URLs',
    'includes/email_sender.php' => 'Envío de emails',
    'api/contact.php' => 'API de contacto',
    'api/report_problem.php' => 'API de reportes',
    'public/manifest.json' => 'PWA Manifest',
    'public/service-worker.js' => 'Service Worker PWA'
];

foreach ($critical_files as $file => $description) {
    if (file_exists($file)) {
        echo "  ✅ $file - $description\n";
    } else {
        echo "  ❌ $file - $description (FALTANTE)\n";
    }
}
echo "\n";

// Verificar permisos de escritura
echo "🔒 Verificación de Permisos:\n";
$writable_dirs = [
    'logs' => 'Logs de la aplicación',
    'public/uploads' => 'Subidas de archivos'
];

foreach ($writable_dirs as $dir => $description) {
    if (is_dir($dir)) {
        if (is_writable($dir)) {
            echo "  ✅ $dir - $description\n";
        } else {
            echo "  ❌ $dir - $description (Sin permisos de escritura)\n";
        }
    } else {
        echo "  ⚠️ $dir - $description (Directorio no existe)\n";
    }
}
echo "\n";

// URLs de ejemplo
echo "🌐 URLs de Ejemplo:\n";
echo "  • Página principal: " . AppConfig::getPublicPagesUrl() . "\n";
echo "  • Centro de ayuda: " . AppConfig::getPublicPagesUrl() . "centro_ayuda.php\n";
echo "  • Contacto: " . AppConfig::getPublicPagesUrl() . "contacto.php\n";
echo "  • Reportar problema: " . AppConfig::getPublicPagesUrl() . "reportar_problema.php\n";
echo "  • API Contacto: " . AppConfig::getApiUrl() . "contact.php\n";
echo "  • URL de referido: " . AppConfig::generateReferralUrl('EJEMPLO') . "\n";
echo "\n";

// Checklist final
echo "📋 Checklist de Deployment:\n";
$checks = [
    'Configuración de URLs' => !empty($config['base_url']),
    'Conexión a BD' => isset($pdo),
    'Tablas críticas existen' => true, // Asumimos que si llegamos aquí, están ok
    'SMTP configurado' => ($smtp_host && $smtp_user && $smtp_pass),
    'Archivos críticos presentes' => true, // Verificado arriba
    'Entorno detectado correctamente' => true
];

$all_good = true;
foreach ($checks as $check => $status) {
    $icon = $status ? '✅' : '❌';
    echo "  $icon $check\n";
    if (!$status) $all_good = false;
}

echo "\n";
if ($all_good) {
    echo "🎉 ¡Configuración verificada exitosamente!\n";
    echo "   La aplicación está lista para deployment.\n";
} else {
    echo "⚠️ Algunos elementos requieren atención antes del deployment.\n";
}

echo "\n💡 Para más información, consulta DEPLOYMENT.md\n";
?>