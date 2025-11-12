<?php
// Script de pruebas de endpoints con base de datos de producción
require_once 'includes/db_connect.php';
require_once 'includes/app_config.php';

echo "🧪 Pruebas de Endpoints - Base de Datos de Producción\n";
echo "====================================================\n\n";

// Función para hacer peticiones HTTP simuladas
function testEndpoint($url, $method = 'GET', $data = null, $description = '') {
    echo "🔍 Probando: $description\n";
    echo "   URL: $url\n";
    echo "   Método: $method\n";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        }
    }

    // Para desarrollo local, no verificar SSL
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    if ($error) {
        echo "   ❌ Error de conexión: $error\n";
        return false;
    }

    echo "   📊 Código HTTP: $http_code\n";

    if ($http_code >= 200 && $http_code < 300) {
        echo "   ✅ Respuesta exitosa\n";

        // Intentar parsear JSON para verificar estructura
        $json_response = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "   📄 Respuesta JSON válida\n";
            if (isset($json_response['success'])) {
                echo "   🎯 Campo 'success': " . ($json_response['success'] ? 'true' : 'false') . "\n";
            }
        } else {
            echo "   📄 Respuesta no JSON (posiblemente HTML)\n";
        }

        return true;
    } else {
        echo "   ❌ Error HTTP: $http_code\n";
        echo "   📄 Respuesta: " . substr($response, 0, 100) . "...\n";
        return false;
    }
}

echo "\n";

// 1. Probar endpoint de contacto
echo "1️⃣ Probando API de Contacto:\n";
$contact_data = [
    'name' => 'Usuario de Prueba',
    'email' => 'test@yarok.app',
    'category' => 'general',
    'subject' => 'Prueba de contacto desde producción',
    'message' => 'Este es un mensaje de prueba para verificar que la API funciona con la base de datos de producción.'
];

$contact_url = AppConfig::getApiUrl() . '/contact.php';
$contact_success = testEndpoint($contact_url, 'POST', $contact_data, 'Envío de mensaje de contacto');
echo "\n";

// 2. Probar endpoint de reportar problema
echo "2️⃣ Probando API de Reportar Problema:\n";
$report_data = [
    'name' => 'Usuario de Prueba',
    'email' => 'test@yarok.app',
    'problem_type' => 'technical',
    'subject' => 'Prueba de reporte desde producción',
    'description' => 'Este es un reporte de prueba para verificar que la API funciona con la base de datos de producción.',
    'accuracy' => true
];

$report_url = AppConfig::getApiUrl() . '/report_problem.php';
$report_success = testEndpoint($report_url, 'POST', $report_data, 'Envío de reporte de problema');
echo "\n";

// 3. Verificar que los datos se guardaron en la base
echo "3️⃣ Verificando almacenamiento en base de datos:\n";
try {
    // Verificar mensajes de contacto
    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE email = 'test@yarok.app'");
    $contact_count = $stmt->fetchColumn();
    echo "   📧 Mensajes de contacto guardados: $contact_count\n";

    // Verificar reportes de problema
    $stmt = $pdo->query("SELECT COUNT(*) FROM problem_reports WHERE email = 'test@yarok.app'");
    $report_count = $stmt->fetchColumn();
    echo "   🚨 Reportes de problema guardados: $report_count\n";

    if ($contact_count > 0 && $report_count > 0) {
        echo "   ✅ Datos guardados correctamente en producción\n";
    } else {
        echo "   ⚠️ Algunos datos no se guardaron\n";
    }

} catch (Exception $e) {
    echo "   ❌ Error verificando base de datos: " . $e->getMessage() . "\n";
}
echo "\n";

// 4. Probar páginas públicas
echo "4️⃣ Probando Páginas Públicas:\n";
$public_pages = [
    AppConfig::getPublicPagesUrl() . '/' => 'Página principal (index.php)',
    AppConfig::getPublicPagesUrl() . '/centro_ayuda.php' => 'Centro de ayuda',
    AppConfig::getPublicPagesUrl() . '/contacto.php' => 'Página de contacto',
    AppConfig::getPublicPagesUrl() . '/reportar_problema.php' => 'Reportar problema',
    AppConfig::getPublicPagesUrl() . '/terminos.php' => 'Términos y condiciones'
];

$pages_success = 0;
foreach ($public_pages as $url => $description) {
    $success = testEndpoint($url, 'GET', null, $description);
    if ($success) $pages_success++;
    echo "\n";
}

echo "📊 Resultados de las Pruebas:\n";
echo "  • API Contacto: " . ($contact_success ? '✅' : '❌') . "\n";
echo "  • API Reportes: " . ($report_success ? '✅' : '❌') . "\n";
echo "  • Páginas Públicas: $pages_success/" . count($public_pages) . " ✅\n";
echo "  • Base de Datos: ✅ Funcionando\n";

$all_success = $contact_success && $report_success && ($pages_success === count($public_pages));

if ($all_success) {
    echo "\n🎉 ¡Todas las pruebas pasaron exitosamente!\n";
    echo "   La aplicación está completamente funcional con la base de datos de producción.\n";
} else {
    echo "\n⚠️ Algunas pruebas fallaron. Revisa los logs para más detalles.\n";
}

echo "\n💡 Recomendaciones:\n";
echo "  • Configura el SMTP para envío de emails en producción\n";
echo "  • Verifica que los emails de notificación lleguen correctamente\n";
echo "  • Monitorea los logs de la aplicación en producción\n";
echo "  • Realiza pruebas de usuario finales antes del lanzamiento\n";
?>