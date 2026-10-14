<?php

defined('ABSPATH') || exit;

/**
 * Handler AJAX para guardar el reporte enviado por el frontend.
 */
function kinoko_procesar_guardar_reporte_ajax() {
	// 1. Verificar Nonce
	if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'kinoko_guardar_reporte_nonce')) {
		wp_send_json_error(['message' => 'Error de seguridad. Recargue la página e intente nuevamente.']);
	}

	// 2. Validar campos requeridos
	$titulo       = !empty($_POST['reporte_titulo']) ? sanitize_text_field(wp_unslash($_POST['reporte_titulo'])) : '';
	$operadora_id = !empty($_POST['operadora_id']) ? absint(wp_unslash($_POST['operadora_id'])) : 0;
	$equipo_id    = !empty($_POST['equipo_id']) ? absint(wp_unslash($_POST['equipo_id'])) : 0;

	if (empty($titulo) || !$operadora_id || !$equipo_id) {
		wp_send_json_error(['message' => 'Por favor, complete los campos obligatorios (*).']);
	}

	// 3. Crear Post 'kinoko_reportes'
	$post_id = wp_insert_post([
		'post_title'   => $titulo,
		'post_type'    => 'kinoko_reportes',
		'post_status'  => 'publish',
		'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
	]);

	if (is_wp_error($post_id)) {
		wp_send_json_error(['message' => 'Ocurrió un error al guardar el registro en la base de datos.']);
	}

	// 4. Guardar Meta Fields
	update_post_meta($post_id, '_kinoko_operadora_id', $operadora_id);
	update_post_meta($post_id, '_kinoko_equipo_id', $equipo_id);

	if (!empty($_POST['ubicacion_id'])) {
		update_post_meta($post_id, '_kinoko_ubicacion_id', absint(wp_unslash($_POST['ubicacion_id'])));
	}

	if (!empty($_POST['reporte_descripcion'])) {
		update_post_meta($post_id, '_kinoko_reporte_descripcion', sanitize_textarea_field(wp_unslash($_POST['reporte_descripcion'])));
	}

	// 5. Asignar Taxonomías
	$taxonomias_mapeo = [
		'tax_area'     => 'kinoko_reportes_areas',
		'tax_pozo'     => 'kinoko_reportes_pozos',
		'tax_estado'   => 'kinoko_reportes_estados',
		'tax_servicio' => 'kinoko_reportes_servicios',
	];

	foreach ($taxonomias_mapeo as $campo_post => $taxonomia_slug) {
		if (!empty($_POST[$campo_post])) {
			$term_id = absint(wp_unslash($_POST[$campo_post]));
			wp_set_object_terms($post_id, [$term_id], $taxonomia_slug);
		}
	}

	// 6. Manejar la Subida de Adjunto (si existe)
	if (!empty($_FILES['reporte_adjunto']['name'])) {
		require_once(ABSPATH . 'wp-admin/includes/image.php');
		require_once(ABSPATH . 'wp-admin/includes/file.php');
		require_once(ABSPATH . 'wp-admin/includes/media.php');

		$attachment_id = media_handle_upload('reporte_adjunto', $post_id);

		if (is_wp_error($attachment_id)) {
			// El post fue creado, pero la subida falló
			wp_send_json_success([
				'message' => 'El reporte se creó con éxito, pero hubo un error con el archivo adjunto: ' . $attachment_id->get_error_message(),
				'post_id' => $post_id,
			]);
		} else {
			update_post_meta($post_id, '_kinoko_reporte_adjunto_id', $attachment_id);
		}
	}

	// 7. Respuesta Exitosa
	wp_send_json_success([
		'message' => '¡Reporte guardado correctamente!',
		'post_id' => $post_id,
		'redirect' => get_permalink($post_id),
	]);
}

// Registrar endpoints AJAX para usuarios logueados y no logueados (según tu requerimiento)
add_action('wp_ajax_kinoko_guardar_reporte', 'kinoko_procesar_guardar_reporte_ajax');
add_action('wp_ajax_nopriv_kinoko_guardar_reporte', 'kinoko_procesar_guardar_reporte_ajax');

/**
 * Handler AJAX para obtener Equipos filtrados por Operadora.
 */
function kinoko_obtener_equipos_por_operadora_ajax() {
	// Verificar nonce de seguridad
	if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'kinoko_guardar_reporte_nonce')) {
		wp_send_json_error(['message' => 'Error de seguridad.']);
	}

	$operadora_id = !empty($_POST['operadora_id']) ? absint(wp_unslash($_POST['operadora_id'])) : 0;

	$args = [
		'post_type'      => 'kinoko_equipos',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	];

	// Si hay una operadora seleccionada, filtramos por meta_query
	if ($operadora_id > 0) {
		$args['meta_query'] = [
			[
				'key'     => '_kinoko_operadora_id',
				'value'   => $operadora_id,
				'compare' => '=',
			],
		];
	}

	$equipos = get_posts($args);

	$options_html = '<option value="">-- Seleccionar --</option>';

	if (!empty($equipos)) {
		foreach ($equipos as $equipo) {
			$options_html .= sprintf(
				'<option value="%d">%s</option>',
				esc_attr($equipo->ID),
				esc_html($equipo->post_title)
			);
		}
	} else {
		$options_html = '<option value="">-- Sin equipos asignados --</option>';
	}

	wp_send_json_success(['html' => $options_html]);
}

add_action('wp_ajax_kinoko_obtener_equipos', 'kinoko_obtener_equipos_por_operadora_ajax');
add_action('wp_ajax_nopriv_kinoko_obtener_equipos', 'kinoko_obtener_equipos_por_operadora_ajax');