# Kinoko Intranet

Intranet de gestión para operaciones de campo: reportes de equipos, catálogos de operadoras / equipos / ubicaciones y solicitudes de compra, con formulario front-end, tabla filtrable y panel de estadísticas.

![Versión](https://img.shields.io/badge/versi%C3%B3n-0.0.6-blue)
![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![Licencia](https://img.shields.io/badge/licencia-GPL--2.0--or--later-green)

---

## ¿Qué hace?

Kinoko Intranet convierte un WordPress en la intranet de una operación de servicios de campo. El flujo central es: **se carga un reporte desde el front-end → queda guardado como entrada con sus clasificaciones → se consulta en una tabla filtrable y en un panel de gráficos**.

Está pensado para operaciones tipo oil & gas (pozos, áreas, servicios, equipos), pero el modelo de datos sirve para cualquier intranet de reportes técnicos.

### Tipos de contenido

| Tipo de contenido | Slug | Propósito |
| --- | --- | --- |
| Reportes | `kinoko_reportes` | Registro de un trabajo / inspección: título, operadora, equipo, ubicación, clasificación, descripción y adjunto. |
| Operadoras | `kinoko_operadoras` | Catálogo de empresas operadoras. Admite descripción y logo. |
| Equipos | `kinoko_equipos` | Catálogo de equipos, cada uno asociado a una operadora. |
| Ubicaciones | `kinoko_ubicaciones` | Catálogo de ubicaciones / sitios. Se pueden asignar usuarios a ubicaciones. |
| Solicitudes de compra | `kinoko_solicitudes` | Solicitudes internas con estado, tipo y prioridad. |

Equipos y Operadoras se muestran como submenús dentro de **Reportes** en el admin, para que todo el flujo quede agrupado.

### Taxonomías

- **Reportes**: `kinoko_reportes_estados`, `kinoko_reportes_servicios`, `kinoko_reportes_areas`, `kinoko_reportes_pozos`.
- **Solicitudes**: `kinoko_solicitudes_estados`, `kinoko_solicitudes_tipos`, `kinoko_solicitudes_prioridades`.

Todas son jerárquicas, visibles en el admin (con columna en el listado), expuestas en la REST API y con rewrites propios (`reportes-*` y `solicitudes-*`).

### Funcionalidades

- **Formulario front-end de reportes**, con subida de adjuntos (PDF, DOC, DOCX, ZIP, JPG, PNG) procesada por AJAX sin recargar la página.
- **Formulario front-end de solicitudes de compra** (`[kinoko_formulario_solicitud]`) con tipo, prioridad, justificación y adjunto opcional. El estado se asigna solo en **Pendiente**: quien pide no puede darse por aprobado.
- **Equipos filtrados por operadora**: al elegir operadora, el select de equipos se repuebla por AJAX, tanto en el formulario como en el editor del admin.
- **Tabla de reportes** con filtros por columna (operadora, equipo, área, pozo, estado, servicio), búsqueda, paginación y orden — implementada con DataTables.
- **Tabla de solicitudes de compra** (`[kinoko_tabla_solicitudes]`) con filtros por tipo, prioridad y estado, y etiquetas de color por prioridad y estado.
- **Panel de estadísticas** con gráficos de torta por operadora, ubicación y servicio, más un gráfico de evolución temporal. Cada gráfico tiene su propio selector de rango (7 / 15 / 30 días / 1 año) y el filtrado se resuelve en el navegador: una sola consulta al servidor.
- **Vistas individuales** con plantilla propia provista por el plugin, para reportes (`templates/reportes/single-reporte.php`) y para solicitudes (`templates/solicitudes/single-solicitud.php`), con la columna *Ver* en cada listado.
- **Botones de alta sobre cada tabla** ("Nuevo reporte" / "Nueva solicitud"), visibles solo para quien puede cargar.
- **Página de ingreso propia** (`[kinoko_login]`) para que los usuarios de campo no pasen por `wp-login.php`.
- **Roles de campo**: un rol *Operador de campo* que carga desde el front-end y no entra al panel de WordPress.
- **Ubicaciones por usuario**: en el perfil de cada usuario se pueden tildar ubicaciones asignadas (base para permisos por sitio).
- **Estilos integrados con Astra**: los componentes heredan la paleta del tema y, si Astra no está, usan los tokens propios del plugin.
- **Páginas creadas al activar**: *Reportes*, *Nuevo Reporte*, *Solicitudes de compra*, *Nueva Solicitud de Compra*, *Estadísticas* e *Ingresar*, todas con sus shortcodes cargados.
- **Comentarios desactivados** en todo el sitio (menú, soporte, admin bar y front-end).
- **Funciona sin internet**: Chart.js y DataTables viajan dentro de `assets/`, así que el panel y la tabla andan en una intranet cerrada.

---

## Roles, permisos y acceso

El plugin usa capacidades propias, así que no hace falta repartir permisos de administrador para que alguien cargue trabajo de campo.

| Capacidad | Quién la tiene | Para qué |
| --- | --- | --- |
| `kinoko_crear_reportes` | administrator, editor, author, operador de campo | Renderizar y enviar el formulario de reportes |
| `kinoko_crear_solicitudes` | administrator, editor, author, operador de campo | Renderizar y enviar el formulario de solicitudes |
| `kinoko_acceder_admin` | administrator, editor, author | Entrar al panel de WordPress |

El rol **Operador de campo** (`kinoko_operador`) queda con `read`, `upload_files` y las dos capacidades de carga: trabaja únicamente en el front-end.

**Bloqueo del panel**: quien no tiene `kinoko_acceder_admin` es redirigido al inicio al pedir cualquier pantalla de `wp-admin`, y se le oculta la barra de administración. La redirección está enganchada en `admin_init` **y** en `admin_page_access_denied`, porque WordPress rechaza algunas pantallas (por ejemplo `edit.php`) antes de llegar a `admin_init` y sin ese segundo hook el usuario veía un 403 crudo. Quedan permitidas `admin-ajax.php`, `admin-post.php`, `async-upload.php` y `profile.php` (esta última para que pueda cambiar su contraseña).

Filtros disponibles:

| Filtro | Para qué |
| --- | --- |
| `kinoko_paginas_admin_permitidas` | Agregar o quitar rutas de `wp-admin` de la lista permitida |
| `kinoko_redirect_sin_admin` | Cambiar el destino de quien es expulsado del panel |
| `kinoko_max_adjunto_bytes` | Tamaño máximo de adjunto (por defecto 10 MB) |

Entre los roles y la página de ingreso, el circuito de un operador es: entra por `[kinoko_login]` → el login lo manda al formulario → carga → ve su reporte en el listado. Nunca ve el panel de WordPress.

---

## Shortcodes

| Shortcode | Qué renderiza | Atributos |
| --- | --- | --- |
| `[kinoko_formulario_reporte]` | Formulario para cargar un reporte con adjunto. | — |
| `[kinoko_tabla_reportes]` | Tabla filtrable de reportes publicados. | `posts_per_page` (por defecto `-1`, todos) |
| `[kinoko_estadisticas_reportes]` | Panel de gráficos con selector de rango por gráfico. | — |
| `[kinoko_formulario_solicitud]` | Formulario para cargar una solicitud de compra. | — |
| `[kinoko_tabla_solicitudes]` | Tabla filtrable de solicitudes, con etiquetas de color. | `posts_per_page` (por defecto `-1`, todos) |
| `[kinoko_login]` | Página de ingreso propia del plugin. | — |

Los assets (CSS y JS) se encolan solo en las vistas que realmente usan cada shortcode.

---

## Estilos y tokens

`assets/css/kinoko.css` define una capa de tokens `--kinoko-*` que **hereda de Astra** cuando el tema activo es Astra (o un hijo suyo) y **cae a sus propios valores** cuando no lo es:

```css
--kinoko-primary:      var(--ast-global-color-0, #046bd2);
--kinoko-bg-main:      var(--ast-global-color-4, #ffffff);
--kinoko-text-primary: var(--ast-global-color-2, #2c3e50);
--kinoko-border-color: var(--ast-global-color-7, #e2e8f0);
```

Los botones no llevan estilos propios por defecto: usan las clases estándar `button` / `button-primary`, que Astra ya viste con su paleta. Para cuando Astra no está, el plugin agrega la clase `kinoko-sin-astra` al `body` (filtro `body_class`, según `get_template()`) y un bloque CSS acotado a esa clase pinta botones y enlaces con los tokens de arriba. No hay `!important` ni peleas de especificidad.

Los colores semánticos (prioridad alta / media / baja, éxito y error) quedan fijos a propósito: una prioridad alta tiene que verse roja aunque el acento del sitio sea de otro color.

---

## Estructura del proyecto

```text
kinoko/
├── kinoko.php                    # Cabecera del plugin, constantes, requires y hooks de activación/desactivación
├── uninstall.php                 # Desinstalación: borra el rol, las capacidades y las options (conserva el contenido)
├── readme.txt                    # Formato WordPress.org (no es la portada de GitHub)
├── README.md                     # Este archivo
│
├── inc/
│   ├── core/
│   │   ├── activation.php        # Crea las páginas con shortcodes al activar y guarda sus IDs
│   │   ├── comments-remove.php   # Desactiva comentarios y trackbacks en todo el sitio
│   │   ├── enqueue.php           # Registro central de CSS/JS, encolado condicional y clase de body sin Astra
│   │   ├── users.php             # Capacidades, rol de campo y "Ubicaciones asignadas" en el perfil
│   │   ├── admin-access.php      # Expulsa del panel a quien no tiene kinoko_acceder_admin
│   │   └── login.php             # [kinoko_login]: ingreso propio por admin-post.php
│   │
│   ├── reportes/
│   │   ├── init.php              # Punto de entrada del módulo: incluye el resto
│   │   ├── cpt.php               # CPT Reportes + columnas custom en el listado del admin
│   │   ├── cpt-operadoras.php    # CPT Operadoras
│   │   ├── cpt-equipos.php       # CPT Equipos + metabox de operadora
│   │   ├── taxonomies.php        # Estados, servicios, áreas y pozos
│   │   ├── metabox.php           # Metabox del reporte (operadora, equipo, ubicación, descripción, adjunto) y guardado
│   │   ├── ajax-handler.php      # AJAX: guardar reporte y equipos por operadora (solo autenticados)
│   │   ├── template-loader.php   # Carga la plantilla single desde el plugin
│   │   └── shortcodes/
│   │       ├── form-reporte.php      # [kinoko_formulario_reporte]
│   │       ├── tabla-reportes.php    # [kinoko_tabla_reportes]
│   │       └── graficos-reportes.php # [kinoko_estadisticas_reportes]
│   │
│   ├── ubicaciones/
│   │   ├── init.php
│   │   └── cpt.php               # CPT Ubicaciones
│   │
│   └── solicitudes/
│       ├── init.php
│       ├── cpt.php               # CPT Solicitudes de compra
│       ├── taxonomies.php        # Estados, tipos y prioridades
│       ├── ajax-handler.php      # AJAX: guardar solicitud desde el front-end
│       ├── template-loader.php   # Carga la plantilla single desde el plugin
│       └── shortcodes/
│           ├── form-solicitud.php    # [kinoko_formulario_solicitud]
│           └── tabla-solicitudes.php # [kinoko_tabla_solicitudes]
│
├── admin/                        # Reservado para clases de admin/frontend (hoy sin uso)
│
├── assets/
│   ├── css/
│   │   ├── kinoko.css            # Estilos del formulario, la tabla, los gráficos y la vista single
│   │   ├── kinoko-admin.css      # Estilos de admin (registrado, con el encolado comentado)
│   │   └── datatables.min.css    # DataTables 1.13.7 (bundleado)
│   └── js/
│       ├── form-reporte.js       # Envío del formulario y equipos por operadora (front)
│       ├── form-solicitud.js     # Envío del formulario de solicitudes (front)
│       ├── tabla-reportes.js     # Inicialización de DataTables y filtros
│       ├── tabla-solicitudes.js  # Inicialización de DataTables y filtros de solicitudes
│       ├── graficos-reportes.js  # Construcción de los gráficos y filtrado por rango
│       ├── kinoko-admin.js       # Media uploader y equipos por operadora en el admin
│       ├── chart.umd.min.js      # Chart.js 4.4.1 (bundleado)
│       └── datatables.min.js     # DataTables 1.13.7 (bundleado)
│
├── templates/
│   ├── reportes/
│   │   └── single-reporte.php    # Vista de un reporte: datos generales, clasificación, descripción y adjunto
│   └── solicitudes/
│       └── single-solicitud.php  # Vista de una solicitud: prioridad, estado, solicitante, justificación y adjunto
│
└── .github/workflows/
    └── build-release.yml         # Al publicar un release, genera y adjunta kinoko.zip
```

### Datos que guarda

| Clave | Dónde | Contenido |
| --- | --- | --- |
| `_kinoko_operadora_id` | post meta (reporte y equipo) | ID de la operadora asociada |
| `_kinoko_equipo_id` | post meta (reporte) | ID del equipo |
| `_kinoko_ubicacion_id` | post meta (reporte) | ID de la ubicación |
| `_kinoko_reporte_descripcion` | post meta (reporte) | Descripción del trabajo |
| `_kinoko_reporte_adjunto_id` | post meta (reporte) | ID del adjunto en la biblioteca de medios |
| `_kinoko_solicitud_justificacion` | post meta (solicitud) | Justificación cargada desde el front-end |
| `_kinoko_solicitud_adjunto_id` | post meta (solicitud) | ID del adjunto de la solicitud |
| `_kinoko_user_ubicaciones` | user meta | Array de IDs de ubicaciones asignadas al usuario |
| `kinoko_pagina_{slug}` | option | ID de las páginas creadas en la activación |

### Endpoints AJAX

| Acción | Ámbito | Nonce |
| --- | --- | --- |
| `kinoko_guardar_reporte` | Solo usuarios con `kinoko_crear_reportes` | `kinoko_guardar_reporte_nonce` |
| `kinoko_obtener_equipos` | Solo usuarios con `kinoko_crear_reportes` | `kinoko_equipos_por_operadora` |
| `kinoko_guardar_solicitud` | Solo usuarios con `kinoko_crear_solicitudes` | `kinoko_guardar_solicitud_nonce` |
| `kinoko_get_equipos_by_operadora` | Admin, con `edit_posts` | `kinoko_ajax_equipos_nonce` |

No hay endpoints `wp_ajax_nopriv_`: no existe el alta anónima. Los adjuntos se validan (extensión y tamaño) **antes** de insertar el post, así no quedan registros a medio crear.

---

## Instalación

Requisitos: WordPress 6.0 o superior, PHP 7.4 o superior.

Desde un release:

1. Descargar `kinoko.zip` desde la sección **Releases** del repositorio.
2. Subirlo en *Plugins → Añadir nuevo → Subir plugin*, o descomprimirlo en `wp-content/plugins/`.
3. Activar **Kinoko Intranet**. Se crean automáticamente las páginas *Reportes*, *Nuevo Reporte*, *Solicitudes de compra*, *Nueva Solicitud de Compra*, *Estadísticas* e *Ingresar*.
4. Crear el rol de campo con `wp user add-role <usuario> kinoko_operador` para quien vaya a cargar desde el front-end.

Desde el código:

```bash
cd wp-content/plugins
git clone https://github.com/yaeru/KinokoIntranet.git kinoko
wp plugin activate kinoko
```

Después de la activación conviene cargar algunos datos base (operadoras, equipos, ubicaciones y términos de las taxonomías) para que el formulario tenga opciones para ofrecer.

---

## Releases

El workflow de GitHub Actions (`.github/workflows/build-release.yml`) se dispara al publicar un release: arma un ZIP limpio (sin `.git`, `.github` ni `build/`) con la carpeta `kinoko/` y lo adjunta como asset del release. Es la vía recomendada para distribuir el plugin.

---

## Estado del proyecto

- Reportes: CPT, formulario, tabla, gráficos y vista individual funcionando de punta a punta.
- Solicitudes de compra: CPT, formulario, tabla con filtros y vista individual funcionando de punta a punta. El estado inicial es *Pendiente*.
- Operadoras, equipos y ubicaciones: catálogos operativos.
- Seguridad: capacidades propias, rol de campo sin acceso al panel, endpoints AJAX solo autenticados y adjuntos validados antes de insertar.

Pendiente, sin impacto en el front-end:

- El metabox de solicitudes está comentado en `inc/solicitudes/init.php`: la justificación y el adjunto se guardan pero todavía no se ven en el panel. El estado sí se puede cambiar desde la columna de taxonomía del listado.
- `assets/css/kinoko-admin.css` está registrado pero su encolado está comentado.

---

## Licencia

GPL v2 o posterior — <https://www.gnu.org/licenses/gpl-2.0.html>

## Autor

Yael Duckwen — [quierohacertuweb.com](https://quierohacertuweb.com)
