<?php
/**
 * Pruebas locales de funciones de VozVioleta.
 * Ejecutar desde la raíz del proyecto: php tests/pruebas.php
 * No requiere conexión a MySQL.
 */
require_once __DIR__ . '/../conexion.php';

$correctas = 0;
$fallidas = 0;

function comprobar(string $nombre, bool $condicion): void {
    global $correctas, $fallidas;
    if ($condicion) {
        $correctas++;
        echo "[OK]   {$nombre}\n";
    } else {
        $fallidas++;
        echo "[FALLO] {$nombre}\n";
    }
}

comprobar('El escape HTML neutraliza etiquetas y comillas', e('<script>alert("x")</script>') === '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;');
comprobar('La limpieza elimina etiquetas HTML', strpos(vv_limpiar('<b>Hola</b> mundo'), '<') === false);
comprobar('La limpieza recorta texto al máximo indicado', strlen(vv_limpiar(str_repeat('a', 20), 10)) === 10);
comprobar('El token CSRF se genera', vv_csrf() !== '');
$token = vv_csrf();
comprobar('El token CSRF válido es aceptado', vv_csrf_ok($token));
comprobar('Un token CSRF incorrecto es rechazado', !vv_csrf_ok('token-falso'));
comprobar('El hash anónimo tiene 64 caracteres hexadecimales', (bool)preg_match('/^[a-f0-9]{64}$/', vv_ip_hash()));

echo "\nResultado: {$correctas} correctas, {$fallidas} fallidas.\n";
exit($fallidas === 0 ? 0 : 1);
