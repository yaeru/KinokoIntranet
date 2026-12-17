<?php

defined('ABSPATH') || exit;

/**
 * Carga centralizada de Scripts y Estilos para el plugin Kinoko
 */
function kinoko_registrar_y_encolar_assets() {
	$plugin_url = plugin_dir_url(dirname(dirname(__FILE__)));
	$theme_version = '1.0.0';

	// =========================================================================
	// 1. REGISTRO DE ESTILOS Y SCRIPTS (Sin encolar aún)
	// =========================================================================

	// Estilo Principal Unificado
	wp_register_style('kinoko-core-css', $plugin_url . 'assets/css/kinoko.css', [], $theme_version);

	// DataTables
	wp_register_style('kinoko-datatables-css', $plugin_url . 'assets/css/datatables.min.css', [], '1.13.7');
	wp_register_script('kinoko-datatables-js', $plugin_url . 'assets/js/datatables.min.js', ['jquery'], '1.13.7', true);

	// Chart.js (local, para funcionar sin conexión)
	wp_register_script('kinoko-chartjs', $plugin_url . 'assets/js/chart.umd.min.js', [], '4.4.1', true);
	wp_register_script('kinoko-graficos-reportes-js', $plugin_url . 'assets/js/graficos-reportes.js', ['kinoko-chartjs'], $theme_version, true);

	// Scripts de Vistas
	wp_register_script('kinoko-tabla-reportes-js', $plugin_url . 'assets/js/tabla-reportes.js', ['jquery', 'kinoko-datatables-js'], $theme_version, true);
	wp_register_script('kinoko-tabla-solicitudes-js', $plugin_url . 'assets/js/tabla-solicitudes.js', ['jquery', 'kinoko-datatables-js'], $theme_version, true);
	wp_register_script('kinoko-form-reporte-js', $plugin_url . 'assets/js/form-reporte.js', ['jquery'], $theme_version, true);
	wp_register_script('kinoko-form-solicitud-js', $plugin_url . 'assets/js/form-solicitud.js', ['jquery'], $theme_version, true);

	// Localizar variables AJAX para el Formulario.
	// Nonces separados por endpoint y solo para quien puede cargar reportes.
	if (function_exists('kinoko_usuario_puede_reportar') && kinoko_usuario_puede_reportar()) {
		wp_localize_script('kinoko-form-reporte-js', 'kinoko_form_obj', [
			'ajax_url'      => admin_url('admin-ajax.php'),
			'nonce_reporte' => wp_create_nonce('kinoko_guardar_reporte_nonce'),
			'nonce_equipos' => wp_create_nonce('kinoko_equipos_por_operadora'),
		]);
	}

	// Nonce del formulario de solicitudes, solo para quien puede cargarlas.
	if (function_exists('kinoko_usuario_puede_solicitar') && kinoko_usuario_puede_solicitar()) {
		wp_localize_script('kinoko-form-solicitud-js', 'kinoko_solicitud_obj', [
			'ajax_url'        => admin_url('admin-ajax.php'),
			'nonce_solicitud' => wp_create_nonce('kinoko_guardar_solicitud_nonce'),
		]);
	}


	// =========================================================================
	// 2. ENCOLA CONDICIONAL
	// =========================================================================
	global $post;

	// A) Vistas single de los CPT del plugin
	if (is_singular(['kinoko_reportes', 'kinoko_solicitudes'])) {
		wp_enqueue_style('kinoko-core-css');
	}

	// B) Vistas con Shortcodes
	if (is_a($post, 'WP_Post')) {

		// Tabla de Reportes
		if (has_shortcode($post->post_content, 'kinoko_tabla_reportes')) {
			wp_enqueue_style('kinoko-datatables-css');
			wp_enqueue_style('kinoko-core-css');
			wp_enqueue_script('kinoko-datatables-js');
			wp_enqueue_script('kinoko-tabla-reportes-js');
		}

		// Tabla de Solicitudes de compra
		if (has_shortcode($post->post_content, 'kinoko_tabla_solicitudes')) {
			wp_enqueue_style('kinoko-datatables-css');
			wp_enqueue_style('kinoko-core-css');
			wp_enqueue_script('kinoko-datatables-js');
			wp_enqueue_script('kinoko-tabla-solicitudes-js');
		}

		// Formulario de Reportes
		if (has_shortcode($post->post_content, 'kinoko_formulario_reporte')) {
			wp_enqueue_style('kinoko-core-css');
			wp_enqueue_script('kinoko-form-reporte-js');
		}

		// Formulario de Solicitudes de compra
		if (has_shortcode($post->post_content, 'kinoko_formulario_solicitud')) {
			wp_enqueue_style('kinoko-core-css');
			wp_enqueue_script('kinoko-form-solicitud-js');
		}

		// Página de ingreso propia del plugin
		if (has_shortcode($post->post_content, 'kinoko_login')) {
			wp_enqueue_style('kinoko-core-css');
		}

		// Estadísticas de Reportes
		if (has_shortcode($post->post_content, 'kinoko_estadisticas_reportes')) {
			wp_enqueue_style('kinoko-core-css');
			wp_enqueue_script('kinoko-graficos-reportes-js');
		}
	}
}
add_action('wp_enqueue_scripts', 'kinoko_registrar_y_encolar_assets');

/**
 * Marca el body cuando el tema activo no es Astra.
 *
 * Las hojas del plugin heredan los colores de Astra con var(--ast-global-color-*)
 * y, si Astra no está, caen a sus propios valores. Para los botones hace falta
 * una marca en el body: con Astra mandan sus estilos sobre .button; sin Astra,
 * la clase kinoko-sin-astra activa los estilos propios del plugin.
 *
 * @param array $classes
 * @return array
 */
function kinoko_body_class_sin_astra($classes) {

	if ('astra' !== get_template()) {
		$classes[] = 'kinoko-sin-astra';
	}

	return $classes;
}
add_filter('body_class', 'kinoko_body_class_sin_astra');

function kinoko_enqueue_admin_assets() {
	$screen = get_current_screen();

	if (!$screen) {
		return;
	}

	$mis_cpts = ['kinoko_reportes', 'kinoko_equipos', 'kinoko_operadoras'];

	if (in_array($screen->post_type, $mis_cpts)) {

		// Cargar Media Uploader nativo si estamos en kinoko_reportes
		if ($screen->post_type === 'kinoko_reportes') {
			wp_enqueue_media();
		}

		$plugin_main_file = dirname(dirname(dirname(__FILE__))) . '/kinoko.php'; 

		// wp_enqueue_style(
		// 	'kinoko-admin-style',
		// 	plugins_url('assets/css/kinoko-admin.css', $plugin_main_file),
		// 	[],
		// 	'1.0.0'
		// );

		wp_enqueue_script(
			'kinoko-admin-script',
			plugins_url('assets/js/kinoko-admin.js', $plugin_main_file),
			['jquery'],
			'1.0.0',
			true
		);

		wp_localize_script('kinoko-admin-script', 'kinokoData', [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('kinoko_ajax_equipos_nonce'),
		]);
	}
}
add_action('admin_enqueue_scripts', 'kinoko_enqueue_admin_assets');