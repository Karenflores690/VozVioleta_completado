<?php
require_once __DIR__ . '/conexion.php';

$opciones = [
    'grado' => [
        '1° Grado / Semestre',
        '2° Grado / Semestre',
        '3° Grado / Semestre',
        'Otro grado o docente'
    ],
    'ambiente_escolar' => [
        'Tranquilo y respetuoso',
        'Bueno casi siempre',
        'A veces tenso',
        'Poco seguro'
    ],
    'frecuencia_bullying' => [
        'Muy seguido',
        'Algunas veces',
        'Casi nunca',
        'Nunca'
    ],
    'tipo_frecuente' => [
        'Burlas o apodos',
        'Exclusión o chismes',
        'Mensajes o redes sociales',
        'Empujones o daño a objetos'
    ],
    'lugar_frecuente' => [
        'Salón de clases',
        'Patio o pasillos',
        'Chats y redes sociales',
        'Entrada o salida de la escuela'
    ],
    'apoyo_preferido' => [
        'Mi familia',
        'Un maestro u Orientación',
        'Una amistad cercana',
        'No sabría a quién acudir'
    ]
];

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Honeypot invisible anti-bots
    if (trim((string)($_POST['pagina_web'] ?? '')) !== '') {
        $mensaje = 'No fue posible procesar tu solicitud.';
        $tipoMensaje = 'error';
    }
    // 2) Validación CSRF
    elseif (!vv_csrf_ok($_POST['csrf_token'] ?? '')) {
        $mensaje = 'La sesión expiró. Recarga la página e inténtalo de nuevo.';
        $tipoMensaje = 'error';
    } else {
        // 3) Validación rápida de límite de envíos por sesión
        $limiteSesion = vv_verificar_limite(null);
        if (!$limiteSesion['permitido']) {
            $mensaje = $limiteSesion['mensaje'];
            $tipoMensaje = 'error';
        } else {
            // 4) Sanitización y validación estricta por lista blanca
            $grado    = vv_limpiar($_POST['grado'] ?? '', 60);
            $ambiente = vv_limpiar($_POST['ambiente_escolar'] ?? '', 60);
            $frec     = vv_limpiar($_POST['frecuencia_bullying'] ?? '', 60);
            $tipo     = vv_limpiar($_POST['tipo_frecuente'] ?? '', 80);
            $lugar    = vv_limpiar($_POST['lugar_frecuente'] ?? '', 80);
            $apoyo    = vv_limpiar($_POST['apoyo_preferido'] ?? '', 90);
            $coment   = vv_limpiar($_POST['comentario'] ?? '', 400);

            $valido = (
                in_array($grado, $opciones['grado'], true) &&
                in_array($ambiente, $opciones['ambiente_escolar'], true) &&
                in_array($frec, $opciones['frecuencia_bullying'], true) &&
                in_array($tipo, $opciones['tipo_frecuente'], true) &&
                in_array($lugar, $opciones['lugar_frecuente'], true) &&
                in_array($apoyo, $opciones['apoyo_preferido'], true)
            );

            if (!$valido) {
                $mensaje = 'Por favor contesta las 6 preguntas antes de enviar.';
                $tipoMensaje = 'error';
            } else {
                try {
                    $pdo = vv_db();

                    // 5) Validación de límite de envíos en MySQL (por hash anónimo de IP)
                    $limiteDb = vv_verificar_limite($pdo);
                    if (!$limiteDb['permitido']) {
                        $mensaje = $limiteDb['mensaje'];
                        $tipoMensaje = 'error';
                    } else {
                        // 6) Inserción segura con sentencia preparada nativa
                        $st = $pdo->prepare("
                            INSERT INTO encuestas_vozvioleta
                            (grado, ambiente_escolar, frecuencia_bullying, tipo_frecuente, lugar_frecuente, apoyo_preferido, comentario)
                            VALUES (?, ?, ?, ?, ?, ?, ?)
                        ");
                        $st->execute([$grado, $ambiente, $frec, $tipo, $lugar, $apoyo, $coment]);

                        // Registrar envío y rotar token CSRF para evitar duplicados al recargar
                        vv_registrar_envio($pdo);
                        $_SESSION['vv_csrf'] = bin2hex(random_bytes(32));

                        $mensaje = 'Gracias por participar. Tu respuesta anónima se guardó correctamente.';
                        $tipoMensaje = 'ok';
                    }
                } catch (Throwable $ex) {
                    $mensaje = 'No se pudo conectar con la base de datos en este momento. Verifica tu configuración de MySQL e intenta nuevamente.';
                    $tipoMensaje = 'error';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta Anónima · VozVioleta</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="vv-header">
        <div class="vv-wrap vv-header-row">
            <a href="index.php" class="vv-logo">
                <span class="vv-dot" aria-hidden="true"></span>
                VozVioleta
            </a>
            <nav class="vv-nav" aria-label="Navegación principal">
                <a href="index.php">Inicio</a>
                <a href="index.php#tipos">Tipos</a>
                <a href="index.php#actuar">Qué hacer</a>
                <a href="encuesta.php" class="vv-nav-btn activo">Encuesta</a>
            </nav>
        </div>
    </header>

    <main class="vv-wrap vv-survey-wrap">
        <section class="vv-survey-head">
            <span class="vv-chip">Anónima · 6 preguntas</span>
            <h1>Encuesta de convivencia</h1>
            <p>Tus respuestas son completamente confidenciales. No pedimos tu nombre.</p>
        </section>

        <?php if ($mensaje !== ''): ?>
            <div class="vv-alert <?= $tipoMensaje === 'ok' ? 'vv-alert-ok' : 'vv-alert-err' ?>">
                <?= e($mensaje) ?>
                <?php if ($tipoMensaje === 'ok'): ?>
                    <div class="vv-back">
                        <a href="index.php">← Volver al inicio</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="encuesta.php" class="vv-form">
            <input type="hidden" name="csrf_token" value="<?= e(vv_csrf()) ?>">
            <div class="vv-hp" aria-hidden="true">
                <label for="pagina_web">No llenar este campo</label>
                <input type="text" id="pagina_web" name="pagina_web" tabindex="-1" autocomplete="off">
            </div>

            <div class="vv-q">
                <p class="vv-q-title"><span class="vv-q-num">1</span> ¿En qué grado te encuentras? *</p>
                <div class="vv-opts">
                    <?php foreach ($opciones['grado'] as $op): ?>
                        <label class="vv-opt">
                            <input type="radio" name="grado" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vv-q">
                <p class="vv-q-title"><span class="vv-q-num">2</span> ¿Cómo sientes el ambiente en la escuela? *</p>
                <div class="vv-opts">
                    <?php foreach ($opciones['ambiente_escolar'] as $op): ?>
                        <label class="vv-opt">
                            <input type="radio" name="ambiente_escolar" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vv-q">
                <p class="vv-q-title"><span class="vv-q-num">3</span> ¿Con qué frecuencia has visto situaciones de bullying? *</p>
                <div class="vv-opts">
                    <?php foreach ($opciones['frecuencia_bullying'] as $op): ?>
                        <label class="vv-opt">
                            <input type="radio" name="frecuencia_bullying" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vv-q">
                <p class="vv-q-title"><span class="vv-q-num">4</span> ¿Qué tipo de situación notas con más frecuencia? *</p>
                <div class="vv-opts">
                    <?php foreach ($opciones['tipo_frecuente'] as $op): ?>
                        <label class="vv-opt">
                            <input type="radio" name="tipo_frecuente" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vv-q">
                <p class="vv-q-title"><span class="vv-q-num">5</span> ¿Dónde crees que ocurre principalmente? *</p>
                <div class="vv-opts">
                    <?php foreach ($opciones['lugar_frecuente'] as $op): ?>
                        <label class="vv-opt">
                            <input type="radio" name="lugar_frecuente" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vv-q">
                <p class="vv-q-title"><span class="vv-q-num">6</span> Si surge un problema, ¿a quién acudirías primero? *</p>
                <div class="vv-opts">
                    <?php foreach ($opciones['apoyo_preferido'] as $op): ?>
                        <label class="vv-opt">
                            <input type="radio" name="apoyo_preferido" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vv-q vv-q-last">
                <label class="vv-q-title" for="comentario"><span class="vv-q-num">+</span> Sugerencia o comentario (opcional)</label>
                <textarea id="comentario" name="comentario" rows="3" maxlength="400" class="vv-textarea" placeholder="Comparte una idea breve para mejorar el respeto..."></textarea>
            </div>

            <button type="submit" class="vv-btn vv-btn-primary vv-btn-full">Enviar encuesta anónima</button>
            <p class="vv-limit-note">Para evitar envíos repetidos, se permite un envío cada <?= VV_ESPERA_SEGUNDOS ?> segundos (máximo <?= VV_MAX_ENVIOS ?> cada <?= VV_VENTANA_MINUTOS ?> minutos).</p>
        </form>
    </main>

    <footer class="vv-footer">
        <div class="vv-wrap vv-footer-row">
            <span><strong>VozVioleta</strong> · Prevención del Acoso Escolar</span>
            <span>Hecho por <strong>Ximena Sarai De la Torre Rivera</strong> · <?= date('Y') ?></span>
        </div>
    </footer>
</body>
</html>
