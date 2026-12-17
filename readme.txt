=== Kinoko Intranet ===
Contributors: yaelduckwen
Tags: intranet, reports, custom post type, shortcode, ajax
Requires at least: 6.0
Tested up to: 7.2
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
  - `kinoko_solicitudes` — Purchase requests (type, priority, status, justification and attachment).
- **Taxonomies** to classify reports (statuses, services, areas, wells) and requests (statuses, types, priorities).
- **Front-end form** (`[kinoko_formulario_reporte]`) to create reports with file uploads via AJAX.
- **Reports table** (`[kinoko_tabla_reportes]`) with column filters, pagination and search (DataTables).
- **Purchase request form** (`[kinoko_formulario_solicitud]`), with a new request starting as *Pending* by design.
- **Purchase request table** (`[kinoko_tabla_solicitudes]`) with its own filters and color-coded priority and status badges.
- **Statistics with charts** (`[kinoko_estadisticas_reportes]`): pie charts for operators, location and service, plus a time-evolution chart, with an independent range selector (7 / 15 / 30 days / 1 year) per chart (Chart.js bundled to work offline).
- **Single views** for both reports and purchase requests, with templates provided by the plugin.
- **Login page** (`[kinoko_login]`) so field users never see `wp-login.php`.
- **Field roles**: a *Field Operator* role (`kinoko_operador`) that submits from the front-end and is kept out of `wp-admin`.
- **Custom capabilities** (`kinoko_crear_reportes`, `kinoko_crear_solicitudes`, `kinoko_acceder_admin`) so submitting work does not require administrator rights.
- **Theme integration**: components inherit the Astra palette when Astra is active and fall back to the plugin's own tokens when it is not.
- **Auto-created pages** on activation: *Reportes*, *Nuevo Reporte*, *Solicitudes de compra*, *Nueva Solicitud de Compra*, *Estadísticas* and *Ingresar*.
- **Comments disabled** site-wide.

Ideal for:
- Field-service / oil & gas companies (inspections, wells, equipment).
- Corporate intranets.
- Internal reporting and request workflows.

== Installation ==

1. Upload the `kinoko` folder to `/wp-content/plugins/`.
2. Activate the plugin from the WordPress admin.
3. On activation, the **Reportes**, **Nuevo Reporte**, **Solicitudes de compra**, **Nueva Solicitud de Compra**, **Estadísticas** and **Ingresar** pages are created automatically.
4. Give the field role to whoever will submit from the front-end: `wp user add-role <user> kinoko_operador`.

The plugin works without an internet connection: Chart.js and DataTables are bundled inside `assets/`.

== Usage ==

Available shortcodes:

- `[kinoko_formulario_reporte]` — Front-end form to create a report (with file upload).
- `[kinoko_tabla_reportes]` — Reports table with filters, search and pagination.
- `[kinoko_estadisticas_reportes]` — Chart dashboards (pie charts + time evolution).
- `[kinoko_formulario_solicitud]` — Front-end form to create a purchase request.
- `[kinoko_tabla_solicitudes]` — Purchase requests table with filters and color-coded badges.
- `[kinoko_login]` — The plugin's own login page.

You can add them to any page or post from the editor.

== Frequently Asked Questions ==

= Does it require an internet connection? =
No. The chart (Chart.js) and table (DataTables) libraries are bundled within the plugin, so it works on intranets without internet access (and is compatible with a future PWA).

= What content types does it create? =
CPTs for reports, operators, equipment, locations and requests, plus their classification taxonomies.

= Who can submit reports and purchase requests? =
Any logged-in user holding the `kinoko_crear_reportes` or `kinoko_crear_solicitudes` capability. The plugin ships a **Field Operator** role (`kinoko_operador`) with both, so front-end work does not require administrator rights. Anonymous submissions are not possible: there are no `wp_ajax_nopriv_` endpoints.

= Can field users reach the WordPress admin? =
No. Anyone without `kinoko_acceder_admin` is redirected away from `wp-admin` and loses the admin bar. AJAX, `admin-post.php`, media uploads and `profile.php` stay allowed so their forms and password changes keep working.

= Does it require the Astra theme? =
No, but it plays well with it. When Astra (or a child theme of it) is active, colors are inherited from its global palette; otherwise the plugin falls back to its own tokens.

= Can it be extended? =
Yes, it is built as a modular base (the `inc/` folder) for custom development.

== Changelog ==

= 0.0.6 =
* New purchase request form (`[kinoko_formulario_solicitud]`) with type, priority, justification and optional attachment; new requests start as Pending.
* New purchase request table (`[kinoko_tabla_solicitudes]`) with filters and color-coded priority/status badges.
* New single view for purchase requests, plus a "View" column in the request list.
* New own login page (`[kinoko_login]`), processed through `admin-post.php` so it does not depend on the `wp-login.php` test cookie.
* Custom capabilities (`kinoko_crear_reportes`, `kinoko_crear_solicitudes`, `kinoko_acceder_admin`) and a **Field Operator** role that works from the front-end only.
* Field users are redirected away from `wp-admin` and lose the admin bar.
* Security: no anonymous AJAX endpoints, a nonce per endpoint, real post author, and attachments validated (extension and size) before the post is created.
* Attachment size limit filter (`kinoko_max_adjunto_bytes`, 10 MB by default).
* Styles now inherit the Astra palette with the plugin's own tokens as fallback.
* "New report" and "New request" buttons above each table, visible only to users who can submit.
* `uninstall.php` removes the role, the capabilities and the plugin options, keeping the content.

= 0.0.5 =
* New statistics shortcode with charts (bundled Chart.js).
* Responsive improvements in the reports table.
* Updated plugin description and readme.
* Cleanup of obsolete code and WordPress standards (escaping, sanitizing, nonces).

= 0.0.1 =
* Initial version.
