<?php
require_once __DIR__ . '/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VozVioleta · Prevención del Acoso Escolar</title>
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
                <a href="index.php" class="activo">Inicio</a>
                <a href="#tipos">Tipos</a>
                <a href="#actuar">Qué hacer</a>
                <a href="encuesta.php" class="vv-nav-btn">Encuesta</a>
            </nav>
        </div>
    </header>

    <main class="vv-wrap">
        <section class="vv-hero">
            <span class="vv-chip">Prevención y convivencia escolar</span>
            <h1>Respeto y tranquilidad en cada espacio de la escuela</h1>
            <p>
                VozVioleta es una guía sencilla para entender qué es el acoso escolar, reconocer sus formas más comunes y compartir tu opinión de manera anónima.
            </p>
            <div class="vv-actions">
                <a href="encuesta.php" class="vv-btn vv-btn-primary">Contestar encuesta</a>
                <a href="#que-es" class="vv-btn vv-btn-soft">Leer información</a>
            </div>
        </section>

        <section class="vv-section" id="que-es">
            <span class="vv-label">01 · Definición</span>
            <h2>¿Qué es el acoso escolar?</h2>
            <p>
                El bullying o acoso escolar sucede cuando una persona o un grupo lastima, intimida o deja fuera a un compañero de forma <strong>repetida</strong> y con la <strong>intención de hacer daño</strong>.
            </p>
            <div class="vv-callout">
                <strong>Recuerda:</strong> No es una broma pesada ni una discusión pasajera. Cuando ocurre seguido y provoca miedo, estrés o tristeza, es acoso y necesita atención.
            </div>
        </section>

        <section class="vv-section" id="tipos">
            <span class="vv-label">02 · Modalidades</span>
            <h2>Formas principales de acoso</h2>
            <div class="vv-grid-2">
                <article class="vv-card">
                    <h3>Físico</h3>
                    <p>Empujones, golpes, zancadillas o esconder y dañar las pertenencias de un compañero.</p>
                </article>
                <article class="vv-card">
                    <h3>Verbal</h3>
                    <p>Insultos, apodos ofensivos, burlas constantes o comentarios humillantes frente a otros.</p>
                </article>
                <article class="vv-card">
                    <h3>Social</h3>
                    <p>Excluir a alguien a propósito de equipos o grupos, ignorarlo o esparcir chismes.</p>
                </article>
                <article class="vv-card">
                    <h3>Digital</h3>
                    <p>Molestar por mensajes o redes sociales, crear memes hirientes o subir fotos sin permiso.</p>
                </article>
            </div>
        </section>

        <section class="vv-section" id="actuar">
            <span class="vv-label">03 · Pasos claros</span>
            <h2>¿Qué hacer si lo vives o lo presencias?</h2>
            <ol class="vv-steps">
                <li>
                    <span class="vv-step-num">1</span>
                    <div>
                        <strong>Habla a tiempo:</strong> cuéntaselo a tu familia, a un docente de confianza o a Orientación Escolar. Pedir apoyo no te hace débil.
                    </div>
                </li>
                <li>
                    <span class="vv-step-num">2</span>
                    <div>
                        <strong>Guarda evidencia:</strong> anota qué sucedió, dónde y cuándo. Si ocurrió en redes o chats, conserva capturas de pantalla.
                    </div>
                </li>
                <li>
                    <span class="vv-step-num">3</span>
                    <div>
                        <strong>Acompaña y no valides la burla:</strong> si ves que molestan a alguien, no te rías ni grabes; acércate a apoyarlo y avisa a un adulto.
                    </div>
                </li>
            </ol>
        </section>

        <section class="vv-cta">
            <div>
                <span class="vv-chip vv-chip-light">Encuesta anónima · 1 minuto</span>
                <h2>Tu voz ayuda a mejorar la convivencia</h2>
                <p>Responde 6 preguntas breves sin escribir tu nombre ni datos personales.</p>
            </div>
            <a href="encuesta.php" class="vv-btn vv-btn-white">Ir a la encuesta</a>
        </section>
    </main>

    <footer class="vv-footer">
        <div class="vv-wrap vv-footer-row">
            <span><strong>VozVioleta</strong> · Prevención del Acoso Escolar</span>
            <span>Hecho por <strong>Ximena Sarai De la Torre Rivera</strong> · <?= date('Y') ?></span>
        </div>
    </footer>
</body>
</html>
