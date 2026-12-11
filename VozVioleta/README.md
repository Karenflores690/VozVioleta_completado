# VozVioleta — Convivencia y prevención del acoso escolar

**Proyecto escolar:** VozVioleta  
**Autora indicada en los archivos del proyecto:** Ximena De la Torre Rivera, Karen Rodriguez,Amaya Serrano.
*Institución:** CBTis 49  
**Materia:** Implementación de Aplicaciones Web  
**Grupo / turno:** 5°F
**Docente:** Dunia Luna Martinez
**Repositorio GitHub:** 
**Sitio publicado en InfinityFree:**https://vozvioleta.free.nf/index.php

> Esta documentación describe los archivos que se encuentran en el proyecto. Los datos de hosting, docente, grupo, repositorio y pruebas en producción deben completarse con la información real del equipo. No se deben publicar contraseñas.

## 1. Descripción y propósito

VozVioleta es un sitio informativo sobre la convivencia y la prevención del acoso escolar. Explica qué es el bullying, presenta sus principales modalidades y comparte recomendaciones para actuar cuando una persona vive o presencia una situación de acoso. También incluye una encuesta anónima de seis preguntas para conocer la percepción del ambiente escolar y guardar respuestas en una base de datos MySQL.

El propósito es promover el respeto, facilitar el acceso a información y ofrecer un medio sencillo para compartir opiniones sin solicitar el nombre de quien responde.

## 2. Funciones principales

- Página de inicio con información sobre acoso escolar.
- Navegación a las secciones de definición, tipos y recomendaciones.
- Encuesta anónima de seis preguntas con comentario opcional.
- Validación de respuestas mediante listas permitidas en PHP.
- Guardado de respuestas en MySQL mediante PDO y consultas preparadas.
- Protección CSRF, campo honeypot y límite de envíos para reducir abuso.
- Escape de salida HTML con `htmlspecialchars()` para reducir riesgo de XSS.

## 3. Tecnologías

| Capa | Tecnología | Uso |
|---|---|---|
| Interfaz | HTML5 | Estructura de las páginas |
| Diseño | CSS3 | Colores, distribución y adaptación móvil |
| Lógica del servidor | PHP 8.x | Procesamiento y validación de la encuesta |
| Base de datos | MySQL / MariaDB | Almacenamiento de respuestas y control anti-envíos |
| Acceso a datos | PDO | Conexión y consultas preparadas |
| Servidor local | XAMPP | Pruebas locales con Apache y MySQL |
| Administración de BD | phpMyAdmin | Importar SQL y revisar registros |
| Hosting objetivo | InfinityFree | Publicación web |
| Transferencia | FTP / FileZilla | Subida de archivos |
| Control de versiones | Git y GitHub | Historial y respaldo del proyecto |
| Editor | Visual Studio Code | Edición de archivos |

## 4. Estructura real del proyecto

```text
proyecto_ximena_vozvioleta/
├── index.php                 # Página principal e información preventiva
├── encuesta.php              # Formulario, validación y guardado de respuestas
├── conexion.php              # Sesión, PDO, CSRF, escape y límite de envíos
├── estilos.css               # Diseño visual y responsive
├── base_datos.sql             # Estructura de las tablas MySQL
├── README.md                  # Documentación técnica
└── tests/
    └── pruebas.php            # Pruebas locales de funciones de seguridad
```

### Archivos principales

- **`index.php`:** presenta la información sobre el acoso escolar y enlaces hacia la encuesta.
- **`encuesta.php`:** muestra seis preguntas; al recibir un POST revisa el honeypot, el token CSRF, los campos obligatorios y que cada opción pertenezca a la lista permitida. Después guarda la respuesta.
- **`conexion.php`:** configura la sesión, cabeceras básicas, conexión PDO, funciones de limpieza y escape, token CSRF y límite de envíos.
- **`estilos.css`:** contiene los estilos visuales y reglas responsive.
- **`base_datos.sql`:** crea las tablas `encuestas_vozvioleta` y `control_envios_vozvioleta`.
- **`tests/pruebas.php`:** comprueba algunas funciones sin conectarse a MySQL.

## 5. Base de datos

La base contiene dos tablas:

### `encuestas_vozvioleta`

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | INT UNSIGNED, PK, AUTO_INCREMENT | Identificador de la respuesta |
| `grado` | VARCHAR(60) | Grado o semestre |
| `ambiente_escolar` | VARCHAR(60) | Percepción del ambiente escolar |
| `frecuencia_bullying` | VARCHAR(60) | Frecuencia observada |
| `tipo_frecuente` | VARCHAR(80) | Tipo de situación observada |
| `lugar_frecuente` | VARCHAR(80) | Lugar donde ocurre |
| `apoyo_preferido` | VARCHAR(90) | Persona o instancia a quien acudir |
| `comentario` | TEXT, NULL | Comentario opcional |
| `fecha_registro` | TIMESTAMP | Fecha y hora automáticas |

### `control_envios_vozvioleta`

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | INT UNSIGNED, PK, AUTO_INCREMENT | Identificador |
| `ip_hash` | CHAR(64) | Hash SHA-256 con sal; no almacena la IP en texto plano |
| `enviado_ts` | INT UNSIGNED | Fecha de envío en formato Unix |

El archivo SQL no crea la base de datos. En InfinityFree debe crearse desde el panel y seleccionarse en phpMyAdmin antes de importar `base_datos.sql`. En XAMPP se debe crear y seleccionar una base local llamada, por ejemplo, `vozvioleta_db`.

## 6. Instalación y ejecución local con XAMPP

1. Instalar e iniciar Apache y MySQL desde XAMPP.
2. Copiar la carpeta `proyecto_ximena_vozvioleta` dentro de `C:\xampp\htdocs\`.
3. Abrir `http://localhost/phpmyadmin`.
4. Crear una base de datos llamada `vozvioleta_db`.
5. Seleccionar esa base e importar `base_datos.sql`.
6. Abrir `conexion.php` y configurar temporalmente los datos locales:
   - Host: `localhost`
   - Base de datos: `vozvioleta_db`
   - Usuario: `root`
   - Contraseña: vacía, solo si así está configurado XAMPP.
7. Abrir `http://localhost/proyecto_ximena_vozvioleta/`.

**Importante:** no subir las credenciales locales a GitHub ni dejarlas activas en producción.

## 7. Configuración para InfinityFree

1. Crear la cuenta y el dominio/subdominio desde InfinityFree.
2. En el panel, crear una base MySQL y copiar exactamente el hostname, nombre de base, usuario y contraseña asignados.
3. Abrir phpMyAdmin desde el panel, seleccionar la base remota e importar `base_datos.sql`.
4. Configurar las credenciales de producción en `conexion.php` o mediante variables de entorno disponibles en el hosting:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
   - `VV_IP_SALT` (cadena secreta larga y aleatoria)
5. Subir los archivos del proyecto dentro de `htdocs`. El archivo de inicio debe quedar como `index.php` en minúsculas.
6. Visitar el dominio público y probar tanto la página principal como el envío de la encuesta.

No se debe escribir la contraseña real en este README, en capturas públicas ni en el repositorio. Si el hosting no permite variables de entorno, se deben guardar las credenciales en un archivo de configuración no público y excluirlo de Git, si la configuración del hosting lo permite.

## 8. Seguridad implementada

- **Validación del lado del servidor:** las seis respuestas se comparan con listas permitidas; no se confía solamente en `required`.
- **Consultas preparadas:** la inserción y las consultas del control de envíos usan `PDO::prepare()` y `execute()`.
- **Escape de salida:** `e()` aplica `htmlspecialchars()` antes de imprimir contenido.
- **CSRF:** el formulario incluye un token de sesión y se comprueba con `hash_equals()`.
- **Honeypot:** un campo oculto ayuda a detectar envíos automatizados.
- **Control de frecuencia:** se limita la cantidad de envíos por sesión y por hash anónimo.
- **Cabeceras:** se configuran `X-Content-Type-Options`, `X-Frame-Options` y `Referrer-Policy`.

**Pendiente antes de producción:** establecer un valor secreto propio para `VV_IP_SALT`, comprobar que las credenciales remotas estén configuradas y confirmar que el hosting use HTTPS. La protección anti-spam por hash no equivale a anonimato absoluto: el sistema conserva un identificador derivado para limitar envíos.

## 9. Plan de pruebas y evidencias

Ejecutar las pruebas y registrar el resultado real. No marcar una prueba como aprobada si no se realizó.

| ID | Prueba | Procedimiento | Resultado esperado | Estado |
|---|---|---|---|---|
| P01 | Inicio | Abrir `index.php` | Carga sin errores | [PENDIENTE] |
| P02 | Navegación | Probar Inicio, Tipos, Qué hacer y Encuesta | Todos los enlaces funcionan | [PENDIENTE] |
| P03 | Responsive | Revisar en móvil y escritorio | Texto y botones legibles | [PENDIENTE] |
| P04 | Campos requeridos | Enviar encuesta sin responder | El navegador impide el envío | [PENDIENTE] |
| P05 | Guardado | Completar encuesta válida | Mensaje de éxito y registro en MySQL | [PENDIENTE] |
| P06 | Lectura BD | Consultar tabla en phpMyAdmin | Aparece la respuesta recién enviada | [PENDIENTE] |
| P07 | Lista permitida | Enviar manualmente un valor no válido | PHP rechaza el envío | [PENDIENTE] |
| P08 | CSRF | Enviar sin token o con token incorrecto | PHP rechaza la solicitud | [PENDIENTE] |
| P09 | Honeypot | Enviar el campo oculto con contenido | La solicitud se rechaza | [PENDIENTE] |
| P10 | Anti-spam | Intentar enviar repetidamente | Se muestra aviso de límite | [PENDIENTE] |
| P11 | XSS | Ingresar texto con etiquetas HTML en comentario | Se guarda/visualiza como texto, no como código | [PENDIENTE] |
| P12 | PDO | Enviar encuesta y revisar conexión remota | Inserción sin errores | [PENDIENTE] |
| P13 | Lighthouse | Ejecutar auditoría en el dominio publicado | Registrar puntuación y métricas | [PENDIENTE] |
| P14 | Recursos | Revisar peso de archivos e imágenes | Recursos ligeros y sin archivos innecesarios | [PENDIENTE] |
| P15 | Producción | Abrir dominio público | Sitio accesible desde Internet | [PENDIENTE] |

### Pruebas automáticas locales

Desde la carpeta raíz del proyecto ejecutar:

```bash
php -l index.php
php -l encuesta.php
php -l conexion.php
php tests/pruebas.php
```

Las primeras tres órdenes revisan sintaxis PHP. La última prueba funciones de escape, limpieza, token CSRF y hash. Estas pruebas **no** verifican la conexión remota, el formulario en navegador, phpMyAdmin ni Lighthouse; esas comprobaciones deben hacerse manualmente.

### Evidencias que se deben guardar

1. Página de inicio abierta.
2. Encuesta mostrando validación de campos obligatorios.
3. Mensaje de envío exitoso.
4. Registro guardado en `encuestas_vozvioleta` dentro de phpMyAdmin.
5. Resultado de `php tests/pruebas.php`.
6. Resultado de Lighthouse.
7. Sitio publicado en el dominio de InfinityFree.

Ocultar contraseñas, datos privados y cualquier información personal en las capturas.

## 10. Rendimiento

La hoja de estilos usa fuentes del sistema para evitar depender obligatoriamente de una fuente externa. Aun así, el rendimiento debe medirse en el dominio publicado con Lighthouse.

Objetivos indicados por la rúbrica:
- Rendimiento Lighthouse de 80 o más.
- Tiempo de carga menor a 3 segundos.
- Imágenes optimizadas (WebP/JPG, idealmente menores a 200 KB).
- CSS y PHP sin recursos innecesarios.

El proyecto entregado actualmente no incluye archivos de imagen; por ello no se debe afirmar que existe una optimización de imágenes ya realizada.

## 11. Git y GitHub

Comandos básicos para guardar los cambios:

```bash
git status
git add .
git commit -m "Completa documentación y agrega pruebas de VozVioleta"
git push
```

Si el repositorio todavía no tiene remoto, primero se debe configurar la URL real de GitHub. No ejecutar `git push` hasta confirmar que el repositorio y la rama estén correctamente configurados.

## 12. Pendientes para cerrar la entrega

- [ ] Confirmar integrantes, grupo, turno y docente.
- [ ] Agregar URL real de GitHub y URL pública.
- [ ] Configurar credenciales MySQL de InfinityFree sin publicarlas.
- [ ] Importar `base_datos.sql` en la base remota.
- [ ] Ejecutar pruebas locales.
- [ ] Probar envío y lectura en phpMyAdmin.
- [ ] Ejecutar Lighthouse y guardar captura.
- [ ] Probar el sitio en celular y escritorio.
- [ ] Completar la bitácora de hallazgos de la rúbrica con fallas reales y su solución.

## 13. Conclusión

VozVioleta reúne información preventiva y una encuesta anónima para conocer la percepción de la convivencia escolar. El proyecto utiliza PHP, MySQL y PDO, con validaciones y medidas básicas de seguridad. La documentación y las pruebas permiten identificar qué funciones ya están implementadas y qué verificaciones todavía deben realizarse antes de considerar el sitio listo para producción.
