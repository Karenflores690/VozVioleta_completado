<?php
/**
 * conexion.php - Conexión PDO a MySQL (InfinityFree), CSRF, sanitización y límite de envíos
 * Proyecto: VozVioleta · Autora: Ximena Sarai De la Torre Rivera
 */

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    $esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $esHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!headers_sent() && PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// =====================================================================
// Configuración del límite de envíos (anti-spam)
// =====================================================================
define('VV_ESPERA_SEGUNDOS', 60);  // Mínimo 60 segundos entre un envío y otro
define('VV_MAX_ENVIOS', 3);        // Máximo 3 envíos dentro de la ventana de tiempo
define('VV_VENTANA_MINUTOS', 15);  // Ventana de 15 minutos
// Configura VV_IP_SALT en el servidor con una cadena larga y aleatoria.
// El valor de respaldo solo sirve para pruebas locales; cámbialo antes de publicar.
define('VV_IP_SALT', getenv('VV_IP_SALT') ?: 'SOLO-PRUEBAS-LOCAL-CAMBIAR-ANTES-DE-PUBLICAR-9f3c7a1d');

/**
 * Devuelve una conexión PDO a MySQL usando sentencias preparadas nativas.
 */
function vv_db(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    // Reemplaza los placeholders por los datos reales de tu base de datos en InfinityFree
    $host     = getenv('DB_HOST') ?: 'sqlXXX.infinityfree.com';
    $dbname   = getenv('DB_NAME') ?: 'if0_XXXXXXXX_vozvioleta';
    $user     = getenv('DB_USER') ?: 'if0_XXXXXXXX';
    $password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'TU_CONTRASENA_MYSQL';
    $charset  = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // Sentencias preparadas nativas contra inyección SQL
    ];

    $pdo = new PDO($dsn, $user, $password, $opciones);

    // Crea las tablas automáticamente si aún no se importó base_datos.sql
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS encuestas_vozvioleta (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            grado VARCHAR(60) NOT NULL,
            ambiente_escolar VARCHAR(60) NOT NULL,
            frecuencia_bullying VARCHAR(60) NOT NULL,
            tipo_frecuente VARCHAR(80) NOT NULL,
            lugar_frecuente VARCHAR(80) NOT NULL,
            apoyo_preferido VARCHAR(90) NOT NULL,
            comentario TEXT NULL,
            fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS control_envios_vozvioleta (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            ip_hash CHAR(64) NOT NULL,
            enviado_ts INT UNSIGNED NOT NULL,
            INDEX idx_ip_ts (ip_hash, enviado_ts)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    return $pdo;
}

/**
 * Escape seguro para salida HTML (protección contra XSS).
 */
function e(?string $texto): string {
    return htmlspecialchars((string)($texto ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Sanitiza texto eliminando etiquetas HTML/PHP, caracteres de control y recortando longitud UTF-8.
 */
function vv_limpiar(?string $texto, int $max = 300): string {
    $v = trim(strip_tags((string)($texto ?? '')));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? $v;
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        return mb_strlen($v, 'UTF-8') > $max ? mb_substr($v, 0, $max, 'UTF-8') : $v;
    }
    return strlen($v) > $max ? substr($v, 0, $max) : $v;
}

/**
 * Genera o recupera el token CSRF de sesión.
 */
function vv_csrf(): string {
    if (empty($_SESSION['vv_csrf'])) {
        $_SESSION['vv_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['vv_csrf'];
}

/**
 * Verifica el token CSRF con comparación segura contra ataques de tiempo.
 */
function vv_csrf_ok(?string $token): bool {
    return !empty($_SESSION['vv_csrf']) && is_string($token) && hash_equals($_SESSION['vv_csrf'], $token);
}

/**
 * Genera un hash anónimo (SHA-256 con sal) de la IP del visitante para control anti-spam.
 */
function vv_ip_hash(): string {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return hash('sha256', VV_IP_SALT . '|' . $ip);
}

/**
 * Verifica si el visitante puede enviar la encuesta (control por sesión y por MySQL).
 * Devuelve ['permitido' => bool, 'mensaje' => string].
 */
function vv_verificar_limite(?PDO $pdo = null): array {
    $ahora = time();
    $ventanaSeg = VV_VENTANA_MINUTOS * 60;
    $desdeTs = $ahora - $ventanaSeg;

    // 1) Control por sesión (bloqueo rápido antes de consultar MySQL)
    $historial = $_SESSION['vv_envios'] ?? [];
    $historial = array_values(array_filter($historial, static function ($ts) use ($desdeTs) {
        return is_int($ts) && $ts >= $desdeTs;
    }));
    $_SESSION['vv_envios'] = $historial;

    if (!empty($historial)) {
        $ultimo = end($historial);
        $transcurrido = $ahora - $ultimo;
        if ($transcurrido < VV_ESPERA_SEGUNDOS) {
            $faltan = max(1, VV_ESPERA_SEGUNDOS - $transcurrido);
            return [
                'permitido' => false,
                'mensaje'   => "Por seguridad, espera {$faltan} segundos antes de enviar otra respuesta."
            ];
        }
        if (count($historial) >= VV_MAX_ENVIOS) {
            $faltanMin = max(1, (int)ceil(($ventanaSeg - ($ahora - $historial[0])) / 60));
            return [
                'permitido' => false,
                'mensaje'   => "Se alcanzó el límite de " . VV_MAX_ENVIOS . " envíos permitidos. Intenta de nuevo en aproximadamente {$faltanMin} minuto(s)."
            ];
        }
    }

    // 2) Control en MySQL por hash anónimo de IP (evita evadir el límite en modo incógnito)
    if ($pdo !== null) {
        $st = $pdo->prepare("
            SELECT enviado_ts
            FROM control_envios_vozvioleta
            WHERE ip_hash = ? AND enviado_ts >= ?
            ORDER BY enviado_ts ASC
        ");
        $st->execute([vv_ip_hash(), $desdeTs]);
        $registros = $st->fetchAll();

        if (!empty($registros)) {
            $ultimoTs = (int)end($registros)['enviado_ts'];
            $transcurridoDb = $ahora - $ultimoTs;
            if ($transcurridoDb < VV_ESPERA_SEGUNDOS) {
                $faltan = max(1, VV_ESPERA_SEGUNDOS - $transcurridoDb);
                return [
                    'permitido' => false,
                    'mensaje'   => "Por seguridad, espera {$faltan} segundos antes de enviar otra respuesta."
                ];
            }
            if (count($registros) >= VV_MAX_ENVIOS) {
                $primeroTs = (int)$registros[0]['enviado_ts'];
                $faltanMin = max(1, (int)ceil(($ventanaSeg - ($ahora - $primeroTs)) / 60));
                return [
                    'permitido' => false,
                    'mensaje'   => "Se alcanzó el límite de " . VV_MAX_ENVIOS . " envíos en " . VV_VENTANA_MINUTOS . " minutos. Intenta de nuevo en {$faltanMin} minuto(s)."
                ];
            }
        }
    }

    return ['permitido' => true, 'mensaje' => ''];
}

/**
 * Registra un envío exitoso en sesión y en MySQL, limpiando registros de más de 24 horas.
 */
function vv_registrar_envio(PDO $pdo): void {
    $ahora = time();
    $_SESSION['vv_envios'][] = $ahora;

    $ins = $pdo->prepare("INSERT INTO control_envios_vozvioleta (ip_hash, enviado_ts) VALUES (?, ?)");
    $ins->execute([vv_ip_hash(), $ahora]);

    $del = $pdo->prepare("DELETE FROM control_envios_vozvioleta WHERE enviado_ts < ?");
    $del->execute([$ahora - 86400]);
}
