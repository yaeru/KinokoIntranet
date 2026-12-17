# Kinoko Intranet

Intranet de gestión para operaciones de campo: reportes de equipos, catálogos de operadoras / equipos / ubicaciones y solicitudes de compra, con formulario front-end, tabla filtrable y panel de estadísticas.

![Versión](https://img.shields.io/badge/versi%C3%B3n-0.0.6-blue)
![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![Licencia](https://img.shields.io/badge/licencia-GPL--2.0--or--later-green)

> Este archivo es la portada del proyecto en GitHub y está pensado para quien lee, instala o mantiene el código.
> El archivo `readme.txt` es el formato que consume el repositorio de plugins de WordPress.org (changelog, stable tag, FAQ). Los dos se mantienen por separado.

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
- **Equipos filtrados por operadora**: al elegir operadora, el select de equipos se repuebla por AJAX, tanto en el formulario como en el editor del admin.
- **Tabla de reportes** con filtros por columna (operadora, equipo, área, pozo, estado, servicio), búsqueda, paginación y orden — implementada con DataTables.
- **Panel de estadísticas** con gráficos de torta por operadora, ubicación y servicio, más un gráfico de evolución temporal. Cada gráfico tiene su propio selector de rango (7 / 15 / 30 días / 1 año) y el filtrado se resuelve en el navegador: una sola consulta al servidor.
- **Vista individual de reporte** con plantilla propia provista por el plugin (`templates/reportes/single-reporte.php`).
- **Ubicaciones por usuario**: en el perfil de cada usuario se pueden tildar ubicaciones asignadas (base para permisos por sitio).
- **Páginas creadas al activar**: "Nuevo Reporte" y "Reportes", ya con los shortcodes cargados.
- **Comentarios desactivados** en todo el sitio (menú, soporte, admin bar y front-end).
- **Funciona sin internet**: Chart.js y DataTables viajan dentro de `assets/`, así que el panel y la tabla andan en una intranet cerrada.

---

## Shortcodes

| Shortcode | Qué renderiza | Atributos |
| --- | --- | --- |
| `[kinoko_formulario_reporte]` | Formulario para cargar un reporte con adjunto. | — |
| `[kinoko_tabla_reportes]` | Tabla filtrable de reportes publicados. | `posts_per_page` (por defecto `-1`, todos) |
| `[kinoko_estadisticas_reportes]` | Panel de gráficos con selector de rango por gráfico. | — |

Los assets (CSS y JS) se encolan solo en las vistas que realmente usan cada shortcode.

---

## Estructura del proyecto

```text
kinoko/
├── kinoko.php                    # Cabecera del plugin, constantes, requires y hooks de activación/desactivación
├── readme.txt                    # Formato WordPress.org (no es la portada de GitHub)
├── README.md                     # Este archivo
│
├── inc/
│   ├── core/
│   │   ├── activation.php        # Crea las páginas con shortcodes al activar y guarda sus IDs
│   │   ├── comments-remove.php   # Desactiva comentarios y trackbacks en todo el sitio
│   │   ├── enqueue.php           # Registro central de CSS/JS y encolado condicional por shortcode / pantalla
│   │   └── users.php             # Campo "Ubicaciones asignadas" en el perfil de usuario
│   │
│   ├── reportes/
│   │   ├── init.php              # Punto de entrada del módulo: incluye el resto
│   │   ├── cpt.php               # CPT Reportes + columnas custom en el listado del admin
│   │   ├── cpt-operadoras.php    # CPT Operadoras
│   │   ├── cpt-equipos.php       # CPT Equipos + metabox de operadora
│   │   ├── taxonomies.php        # Estados, servicios, áreas y pozos
│   │   ├── metabox.php           # Metabox del reporte (operadora, equipo, ubicación, descripción, adjunto) y guardado
│   │   ├── ajax-handler.php      # AJAX: guardar reporte (priv/pub) y equipos por operadora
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
│       └── taxonomies.php        # Estados, tipos y prioridades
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
│       ├── tabla-reportes.js     # Inicialización de DataTables y filtros
│       ├── graficos-reportes.js  # Construcción de los gráficos y filtrado por rango
│       ├── kinoko-admin.js       # Media uploader y equipos por operadora en el admin
│       ├── chart.umd.min.js      # Chart.js 4.4.1 (bundleado)
│       └── datatables.min.js     # DataTables 1.13.7 (bundleado)
│
├── templates/
│   └── reportes/
│       └── single-reporte.php    # Vista de un reporte: datos generales, clasificación, descripción y adjunto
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
| `_kinoko_user_ubicaciones` | user meta | Array de IDs de ubicaciones asignadas al usuario |
| `kinoko_pagina_{slug}` | option | ID de las páginas creadas en la activación |

### Endpoints AJAX

| Acción | Ámbito | Nonce |
| --- | --- | --- |
| `kinoko_guardar_reporte` | Autenticado y público | `kinoko_guardar_reporte_nonce` |
| `kinoko_obtener_equipos` | Autenticado y público | `kinoko_guardar_reporte_nonce` |
| `kinoko_get_equipos_by_operadora` | Solo admin | `kinoko_ajax_equipos_nonce` |

---

## Instalación

Requisitos: WordPress 6.0 o superior, PHP 7.4 o superior.

Desde un release:

1. Descargar `kinoko.zip` desde la sección **Releases** del repositorio.
2. Subirlo en *Plugins → Añadir nuevo → Subir plugin*, o descomprimirlo en `wp-content/plugins/`.
3. Activar **Kinoko Intranet**. Se crean automáticamente las páginas *Nuevo Reporte* y *Reportes*.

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
- Operadoras, equipos y ubicaciones: catálogos operativos.
- Solicitudes de compra: CPT y taxonomías registrados; todavía sin formulario ni listado front-end.
- Assets de admin: `kinoko-admin.css` está registrado pero su encolado está comentado.

---

## Licencia

GPL v2 o posterior — <https://www.gnu.org/licenses/gpl-2.0.html>

## Autor

Yael Duckwen — [quierohacertuweb.com](https://quierohacertuweb.com)
