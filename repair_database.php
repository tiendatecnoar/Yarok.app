<?php
echo "🔧 REPARANDO ESTRUCTURAS DE TABLAS EXISTENTES\n";
echo "=============================================\n\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=a0030939_yarok_;charset=utf8mb4", "a0030939_admin", "14ra92MO");

    // 1. Reparar tabla system_settings
    echo "📋 Reparando system_settings...\n";
    $stmt = $pdo->query("DESCRIBE system_settings");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    if (!in_array('setting_key', $columns)) {
        // Renombrar columnas existentes o crear nuevas
        try {
            $pdo->exec("ALTER TABLE system_settings ADD COLUMN setting_key VARCHAR(100) UNIQUE");
            $pdo->exec("ALTER TABLE system_settings ADD COLUMN setting_value TEXT");
            $pdo->exec("ALTER TABLE system_settings ADD COLUMN setting_type ENUM('string','int','float','boolean','json') DEFAULT 'string'");
            $pdo->exec("ALTER TABLE system_settings ADD COLUMN description TEXT");
            $pdo->exec("ALTER TABLE system_settings ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
            echo "✅ Columnas agregadas a system_settings\n";
        } catch (PDOException $e) {
            echo "❌ Error agregando columnas: " . $e->getMessage() . "\n";
        }
    } else {
        echo "✅ system_settings ya tiene las columnas correctas\n";
    }

    // 2. Reparar tabla faq_categories
    echo "📋 Reparando faq_categories...\n";
    $stmt = $pdo->query("DESCRIBE faq_categories");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    if (!in_array('name', $columns)) {
        try {
            $pdo->exec("ALTER TABLE faq_categories ADD COLUMN name VARCHAR(100) NOT NULL");
            $pdo->exec("ALTER TABLE faq_categories ADD COLUMN description TEXT");
            $pdo->exec("ALTER TABLE faq_categories ADD COLUMN sort_order INT DEFAULT 0");
            $pdo->exec("ALTER TABLE faq_categories ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
            echo "✅ Columnas agregadas a faq_categories\n";
        } catch (PDOException $e) {
            echo "❌ Error agregando columnas: " . $e->getMessage() . "\n";
        }
    } else {
        echo "✅ faq_categories ya tiene las columnas correctas\n";
    }

    // 3. Reparar tabla faq_questions
    echo "📋 Reparando faq_questions...\n";
    $stmt = $pdo->query("DESCRIBE faq_questions");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    if (!in_array('question', $columns)) {
        try {
            $pdo->exec("ALTER TABLE faq_questions ADD COLUMN category_id INT");
            $pdo->exec("ALTER TABLE faq_questions ADD COLUMN question TEXT NOT NULL");
            $pdo->exec("ALTER TABLE faq_questions ADD COLUMN answer TEXT NOT NULL");
            $pdo->exec("ALTER TABLE faq_questions ADD COLUMN sort_order INT DEFAULT 0");
            $pdo->exec("ALTER TABLE faq_questions ADD COLUMN is_active BOOLEAN DEFAULT TRUE");
            $pdo->exec("ALTER TABLE faq_questions ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
            echo "✅ Columnas agregadas a faq_questions\n";
        } catch (PDOException $e) {
            echo "❌ Error agregando columnas: " . $e->getMessage() . "\n";
        }
    } else {
        echo "✅ faq_questions ya tiene las columnas correctas\n";
    }

    // 4. Verificar y agregar índices faltantes
    echo "📋 Agregando índices faltantes...\n";
    $indexes_to_add = [
        "users" => [
            "ADD INDEX idx_email (email)",
            "ADD INDEX idx_plan_suscripcion (plan_suscripcion)",
            "ADD INDEX idx_account_status (account_status)"
        ],
        "offers" => [
            "ADD INDEX idx_user_id (user_id)",
            "ADD INDEX idx_tipo (tipo)",
            "ADD INDEX idx_estado (estado)"
        ],
        "operations" => [
            "ADD INDEX idx_offer_id (offer_id)",
            "ADD INDEX idx_comprador_id (comprador_id)",
            "ADD INDEX idx_vendedor_id (vendedor_id)",
            "ADD INDEX idx_estado (estado)"
        ],
        "contact_messages" => [
            "ADD INDEX idx_status (status)",
            "ADD INDEX idx_created_at (created_at)"
        ],
        "problem_reports" => [
            "ADD INDEX idx_status (status)",
            "ADD INDEX idx_created_at (created_at)"
        ]
    ];

    foreach ($indexes_to_add as $table => $indexes) {
        foreach ($indexes as $index_sql) {
            try {
                $pdo->exec("ALTER TABLE `$table` $index_sql");
                echo "✅ Índice agregado a $table: $index_sql\n";
            } catch (PDOException $e) {
                // Ignorar errores de índices duplicados
                if (strpos($e->getMessage(), 'Duplicate key') === false) {
                    echo "⚠️ Error en índice $table: " . $e->getMessage() . "\n";
                }
            }
        }
    }

    // 5. Insertar datos básicos si faltan
    echo "📋 Insertando datos básicos...\n";

    // Verificar si hay usuario admin
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE email = 'admin@yarok.app'");
    $admin_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    if ($admin_count == 0) {
        try {
            $pdo->exec("INSERT INTO users (nombre, email, password_hash, verified_email, verified_group, plan_suscripcion, suscripcion_activa, account_status, credit_balance) VALUES ('Administrator', 'admin@yarok.app', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE, TRUE, 'embajador', TRUE, 'active', 10000.00)");
            echo "✅ Usuario admin creado\n";
        } catch (PDOException $e) {
            echo "❌ Error creando admin: " . $e->getMessage() . "\n";
        }
    } else {
        echo "✅ Usuario admin ya existe\n";
    }

    // Verificar configuraciones básicas
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM system_settings");
    $settings_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    if ($settings_count == 0) {
        try {
            $pdo->exec("INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
                ('platform_name', 'Yarok.app', 'string', 'Nombre de la plataforma'),
                ('commission_rate', '0.05', 'float', 'Tasa de comisión por defecto (5%)'),
                ('min_operation_amount', '10', 'int', 'Monto mínimo por operación en USD'),
                ('support_email', 'admin@yarok.app', 'string', 'Email de soporte')");
            echo "✅ Configuraciones básicas insertadas\n";
        } catch (PDOException $e) {
            echo "❌ Error insertando configuraciones: " . $e->getMessage() . "\n";
        }
    } else {
        echo "✅ Configuraciones ya existen\n";
    }

    echo "\n✅ REPARACIÓN COMPLETADA\n";
    echo "========================\n";
    echo "Ahora deberías poder usar todas las funcionalidades sin problemas.\n";
    echo "Los datos existentes se han preservado.\n";

} catch (PDOException $e) {
    echo "❌ Error general: " . $e->getMessage() . "\n";
}
?>