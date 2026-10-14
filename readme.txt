=== Kinoko Intranet ===
Contributors: yaelduckwen
Tags: intranet, reports, custom post type, shortcode, ajax
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.0.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Intranet for field-service operations: equipment reports, operators, locations and purchase requests, with forms, filterable tables and charts.

== Description ==

Kinoko Intranet is a plugin for managing field-service operations: registering **equipment reports**, catalogs of **operators**, **equipment** and **locations**, and **purchase requests**.

It includes:

- **Custom Post Types**:
  - `kinoko_reportes` — Equipment reports (operator, equipment, location, area, well, status, service, description and attachment).
  - `kinoko_operadoras`, `kinoko_equipos`, `kinoko_ubicaciones` — Linked catalogs.
  - `kinoko_solicitudes` — Purchase requests.
- **Taxonomies** to classify reports (statuses, services, areas, wells) and requests (statuses, types, priorities).
- **Front-end form** (`[kinoko_formulario_reporte]`) to create reports with file uploads via AJAX.
- **Reports table** (`[kinoko_tabla_reportes]`) with column filters, pagination and search (DataTables).
- **Statistics with charts** (`[kinoko_estadisticas_reportes]`): pie charts for operators, location and service, plus a time-evolution chart, with an independent range selector (7 / 15 / 30 days / 1 year) per chart (Chart.js bundled to work offline).
- **Auto-created pages** on activation.
- **Comments disabled** site-wide.

Ideal for:
- Field-service / oil & gas companies (inspections, wells, equipment).
- Corporate intranets.
- Internal reporting and request workflows.

== Installation ==

1. Upload the `kinoko` folder to `/wp-content/plugins/`.
2. Activate the plugin from the WordPress admin.
3. On activation, the **"Reportes"** and **"Nuevo Reporte"** pages are created automatically.

The plugin works without an internet connection: Chart.js and DataTables are bundled inside `assets/`.

== Usage ==

Available shortcodes:

- `[kinoko_formulario_reporte]` — Front-end form to create a report (with file upload).
- `[kinoko_tabla_reportes]` — Reports table with filters, search and pagination.
- `[kinoko_estadisticas_reportes]` — Chart dashboards (pie charts + time evolution).

You can add them to any page or post from the editor.

== Frequently Asked Questions ==

= Does it require an internet connection? =
No. The chart (Chart.js) and table (DataTables) libraries are bundled within the plugin, so it works on intranets without internet access (and is compatible with a future PWA).

= What content types does it create? =
CPTs for reports, operators, equipment, locations and requests, plus their classification taxonomies.

= Can it be extended? =
Yes, it is built as a modular base (the `inc/` folder) for custom development.

== Changelog ==

= 0.0.5 =
* New statistics shortcode with charts (bundled Chart.js).
* Responsive improvements in the reports table.
* Updated plugin description and readme.
* Cleanup of obsolete code and WordPress standards (escaping, sanitizing, nonces).

= 0.0.1 =
* Initial version.
