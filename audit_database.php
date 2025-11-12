<?php
echo "🔍 AUDITORÍA COMPLETA DE BASE DE DATOS - YAROK.APP\n";
echo "==================================================\n\n";

// Función para manejar errores
function handleError($message, $error = null) {
    echo "❌ $message";
    if ($error) {
        echo ": " . $error->getMessage();
    }
    echo "\n";
}

// 1. Verificar archivos necesarios
echo "1. 📁 VERIFICACIÓN DE ARCHIVOS\n";
$files_to_check = [
    '../.env' => '.env',
    '../includes/env_loader.php' => 'env_loader.php',
    '../includes/db_connect.php' => 'db_connect.php'
];

foreach ($files_to_check as $path => $name) {
    if (file_exists($path)) {
        echo "   ✅ $name encontrado\n";
    } else {
        echo "   ❌ $name NO encontrado en $path\n";
    }
}
echo "\n";

// 2. Cargar variables de entorno
echo "2. 🌍 CARGA DE VARIABLES DE ENTORNO\n";
try {
    require_once '../includes/env_loader.php';
    echo "   ✅ env_loader.php cargado\n";

    $db_host = getenv('DB_HOST');
    $db_name = getenv('DB_NAME');
    $db_user = getenv('DB_USER');
    $db_pass = getenv('DB_PASS');

    echo "   📋 Variables:\n";
    echo "      DB_HOST: " . ($db_host ?: 'NO DEFINIDA') . "\n";
    echo "      DB_NAME: " . ($db_name ?: 'NO DEFINIDA') . "\n";
    echo "      DB_USER: " . ($db_user ?: 'NO DEFINIDA') . "\n";
    echo "      DB_PASS: " . ($db_pass ? 'DEFINIDA' : 'NO DEFINIDA') . "\n\n";

} catch (Exception $e) {
    handleError("Error cargando env_loader.php", $e);
    exit(1);
}

// 3. Intentar conectar a la BD
echo "3. 🔌 CONEXIÓN A BASE DE DATOS\n";
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    echo "   ✅ Conexión exitosa a $db_name\n\n";
} catch (PDOException $e) {
    handleError("Error de conexión a BD", $e);
    echo "\n🔧 POSIBLES SOLUCIONES:\n";
    echo "   - Verificar credenciales en .env\n";
    echo "   - Verificar que el host $db_host sea accesible\n";
    echo "   - Verificar que la BD $db_name existe\n";
    echo "   - Verificar permisos del usuario $db_user\n";
    exit(1);
}

// 2. Verificar permisos del usuario
echo "2. 🔐 PERMISOS DEL USUARIO\n";
$permissions = [
    'SELECT' => "SELECT 1",
    'INSERT' => "INSERT INTO test_permissions (id) VALUES (999)",
    'UPDATE' => "UPDATE test_permissions SET id = 998 WHERE id = 999",
    'DELETE' => "DELETE FROM test_permissions WHERE id = 998"
];

try {
    $pdo->exec("CREATE TEMPORARY TABLE test_permissions (id INT PRIMARY KEY)");
    echo "   ✅ CREATE: OK\n";

    foreach ($permissions as $perm => $query) {
        try {
            $pdo->exec($query);
            echo "   ✅ $perm: OK\n";
        } catch (PDOException $e) {
            echo "   ❌ $perm: FALLÓ - " . $e->getMessage() . "\n";
        }
    }

    $pdo->exec("DROP TEMPORARY TABLE test_permissions");
    echo "   ✅ DROP: OK\n";
} catch (PDOException $e) {
    echo "   ❌ Error creando tabla de prueba: " . $e->getMessage() . "\n";
}
echo "\n";

// 3. Listado de tablas
echo "3. 📊 TABLAS EXISTENTES\n";
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "   Total de tablas: " . count($tables) . "\n";
    foreach ($tables as $table) {
        $stmt2 = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
        $count = $stmt2->fetch(PDO::FETCH_ASSOC)['count'];
        echo "   ✅ $table: $count registros\n";
    }
} catch (PDOException $e) {
    echo "   ❌ Error listando tablas: " . $e->getMessage() . "\n";
}
echo "\n";

// 4. Estructura de tablas críticas
echo "4. 🏗️ ESTRUCTURA DE TABLAS CRÍTICAS\n";
$critical_tables = ['users', 'offers', 'operations', 'contact_messages', 'problem_reports'];

foreach ($critical_tables as $table) {
    echo "   📋 Tabla: $table\n";
    try {
        $stmt = $pdo->query("DESCRIBE `$table`");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "      Columnas: " . count($columns) . "\n";
        foreach ($columns as $col) {
            $key = $col['Key'] ? " ({$col['Key']})" : "";
            $null = $col['Null'] === 'NO' ? " NOT NULL" : "";
            echo "      - {$col['Field']}: {$col['Type']}$null$key\n";
        }
    } catch (PDOException $e) {
        echo "      ❌ Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

// 5. Foreign Keys
echo "5. 🔗 FOREIGN KEYS\n";
try {
    $stmt = $pdo->query("
        SELECT
            TABLE_NAME,
            COLUMN_NAME,
            CONSTRAINT_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE REFERENCED_TABLE_SCHEMA = DATABASE()
        AND REFERENCED_TABLE_NAME IS NOT NULL
        ORDER BY TABLE_NAME
    ");
    $fks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($fks) > 0) {
        foreach ($fks as $fk) {
            echo "   ✅ {$fk['TABLE_NAME']}.{$fk['COLUMN_NAME']} -> {$fk['REFERENCED_TABLE_NAME']}.{$fk['REFERENCED_COLUMN_NAME']}\n";
        }
    } else {
        echo "   ℹ️ No hay foreign keys definidas\n";
    }
} catch (PDOException $e) {
    echo "   ❌ Error verificando FK: " . $e->getMessage() . "\n";
}
echo "\n";

// 6. Índices
echo "6. 📇 ÍNDICES\n";
try {
    $stmt = $pdo->query("
        SELECT
            TABLE_NAME,
            INDEX_NAME,
            COLUMN_NAME,
            NON_UNIQUE
        FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
        ORDER BY TABLE_NAME, SEQ_IN_INDEX
    ");
    $indexes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $table_indexes = [];
    foreach ($indexes as $idx) {
        $table_indexes[$idx['TABLE_NAME']][] = $idx;
    }

    foreach ($table_indexes as $table => $idxs) {
        echo "   📋 $table:\n";
        foreach ($idxs as $idx) {
            $unique = $idx['NON_UNIQUE'] ? 'NO' : 'YES';
            echo "      - {$idx['INDEX_NAME']} ({$idx['COLUMN_NAME']}) UNIQUE: $unique\n";
        }
    }
} catch (PDOException $e) {
    echo "   ❌ Error verificando índices: " . $e->getMessage() . "\n";
}
echo "\n";

// 7. Variables del sistema
echo "7. ⚙️ VARIABLES DEL SISTEMA\n";
$system_vars = ['sql_mode', 'sql_safe_updates', 'autocommit', 'innodb_lock_wait_timeout'];

foreach ($system_vars as $var) {
    try {
        $stmt = $pdo->query("SHOW VARIABLES LIKE '$var'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            echo "   ✅ $var: {$result['Value']}\n";
        }
    } catch (PDOException $e) {
        echo "   ❌ Error obteniendo $var: " . $e->getMessage() . "\n";
    }
}
echo "\n";

// 8. Triggers
echo "8. 🎯 TRIGGERS\n";
try {
    $stmt = $pdo->query("SHOW TRIGGERS");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($triggers) > 0) {
        foreach ($triggers as $trigger) {
            echo "   ✅ {$trigger['Trigger']} en {$trigger['Table']} ({$trigger['Event']})\n";
        }
    } else {
        echo "   ℹ️ No hay triggers definidos\n";
    }
} catch (PDOException $e) {
    echo "   ❌ Error verificando triggers: " . $e->getMessage() . "\n";
}
echo "\n";

// 9. Prueba de operaciones CRUD
echo "9. 🧪 PRUEBA DE OPERACIONES CRUD\n";

if (in_array('users', $tables)) {
    try {
        // SELECT
        $stmt = $pdo->query("SELECT id, email FROM users LIMIT 1");
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            echo "   ✅ SELECT: OK (usuario encontrado: {$user['email']})\n";

            // UPDATE
            $update_sql = "UPDATE users SET updated_at = NOW() WHERE id = ?";
            $stmt = $pdo->prepare($update_sql);
            $stmt->execute([$user['id']]);
            echo "   ✅ UPDATE: OK\n";

        } else {
            echo "   ⚠️ SELECT: OK pero no hay usuarios\n";
        }
    } catch (PDOException $e) {
        echo "   ❌ Error en operaciones users: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ❌ Tabla users no existe\n";
}

echo "\n";

// 10. Espacio usado
echo "10. 💾 ESPACIO USADO\n";
try {
    $stmt = $pdo->query("
        SELECT
            table_name,
            ROUND((data_length + index_length) / 1024 / 1024, 2) as size_mb
        FROM information_schema.tables
        WHERE table_schema = DATABASE()
        ORDER BY size_mb DESC
        LIMIT 10
    ");
    $sizes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($sizes as $size) {
        echo "   📊 {$size['table_name']}: {$size['size_mb']} MB\n";
    }
} catch (PDOException $e) {
    echo "   ❌ Error verificando espacio: " . $e->getMessage() . "\n";
}

echo "\n🏁 AUDITORÍA COMPLETADA\n";
echo "======================\n";
echo "Si hay errores marcados con ❌, esos son los problemas que impiden la edición manual.\n";
?>