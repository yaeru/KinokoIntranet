<?php

defined('ABSPATH') || exit;

/**
 * Handler AJAX para guardar una solicitud de compra desde el front-end.
 *
 * Mismo criterio que el alta de reportes: capacidad propia, nonce propio y el
 * adjunto validado antes de insertar el post, para no dejar registros a medias.
 */
function kinoko_procesar_guardar_solicitud_ajax() {

	// 1. Permisos
	if (!kinoko_usuario_puede_solicitar()) {
		wp_send_json_error(['message' => 'Necesitás iniciar sesión con un usuario habilitado para cargar solicitudes.'], 403);
	}

	// 2. Nonce
	if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'kinoko_guardar_solicitud_nonce')) {
		wp_send_json_error(['message' => 'Error de seguridad. Recargá la página e intentá nuevamente.'], 403);
	}

	// 3. Campos requeridos
	$titulo = !empty($_POST['solicitud_titulo']) ? sanitize_text_field(wp_unslash($_POST['solicitud_titulo'])) : '';

	if (empty($titulo)) {
		wp_send_json_error(['message' => 'Por favor, completá los campos obligatorios (*).']);
	}

	// 4. Adjunto (validado antes de crear el post)
	$adjunto        = (isset($_FILES['solicitud_adjunto']) && !empty($_FILES['solicitud_adjunto']['name'])) ? $_FILES['solicitud_adjunto'] : null;
	$extensiones_ok = ['pdf', 'doc', 'docx', 'zip', 'jpg', 'jpeg', 'png'];
	$tamanio_maximo = (int) apply_filters('kinoko_max_adjunto_bytes', 10 * 1024 * 1024);

	if ($adjunto) {
		$extension = strtolower(pathinfo($adjunto['name'], PATHINFO_EXTENSION));

		if (!in_array($extension, $extensiones_ok, true)) {
			wp_send_json_error(['message' => 'El adjunto debe ser PDF, DOC, DOCX, ZIP, JPG o PNG.']);
		}

		if (!empty($adjunto['error'])) {
			wp_send_json_error(['message' => 'No se pudo subir el adjunto (código ' . (int) $adjunto['error'] . ').']);
		}

		if ($adjunto['size'] > $tamanio_maximo) {
			wp_send_json_error(['message' => 'El adjunto supera el máximo permitido de ' . size_format($tamanio_maximo) . '.']);
		}
	}

	// 5. Crear la solicitud con el autor real
	$post_id = wp_insert_post([
		'post_title'  => $titulo,
		'post_type'   => 'kinoko_solicitudes',
		'post_status' => 'publish',
		'post_author' => get_current_user_id(),
	]);

	if (is_wp_error($post_id)) {
		wp_send_json_error(['message' => 'Ocurrió un error al guardar la solicitud en la base de datos.']);
	}

	// 6. Meta
	if (!empty($_POST['solicitud_justificacion'])) {
		update_post_meta($post_id, '_kinoko_solicitud_justificacion', sanitize_textarea_field(wp_unslash($_POST['solicitud_justificacion'])));
	}

	// 7. Taxonomías: tipo y prioridad vienen del formulario; el estado siempre
	// arranca en "Pendiente" (si el término existe), no lo elige quien solicita.
	$taxonomias = [
		'tax_tipo'      => 'kinoko_solicitudes_tipos',
		'tax_prioridad' => 'kinoko_solicitudes_prioridades',
	];

	foreach ($taxonomias as $campo => $taxonomia) {
		if (!empty($_POST[$campo])) {
			wp_set_object_terms($post_id, [absint(wp_unslash($_POST[$campo]))], $taxonomia);
		}
	}

	$pendiente = get_term_by('slug', 'pendiente', 'kinoko_solicitudes_estados');

	if ($pendiente) {
		wp_set_object_terms($post_id, [(int) $pendiente->term_id], 'kinoko_solicitudes_estados');
	}

	// 8. Adjunto
	if ($adjunto) {
		require_once(ABSPATH . 'wp-admin/includes/image.php');
		require_once(ABSPATH . 'wp-admin/includes/file.php');
		require_once(ABSPATH . 'wp-admin/includes/media.php');

		$attachment_id = media_handle_upload('solicitud_adjunto', $post_id);

		if (is_wp_error($attachment_id)) {
			wp_send_json_success([
				'message'  => 'La solicitud se creó, pero hubo un error con el adjunto: ' . $attachment_id->get_error_message(),
				'post_id'  => $post_id,
				'redirect' => get_permalink($post_id),
			]);
		}

		update_post_meta($post_id, '_kinoko_solicitud_adjunto_id', $attachment_id);
	}

	// 9. Respuesta
	wp_send_json_success([
		'message'  => '¡Solicitud enviada correctamente!',
		'post_id'  => $post_id,
		'redirect' => get_permalink($post_id),
	]);
}

// Sin nopriv: solo usuarios con la capacidad del plugin.
add_action('wp_ajax_kinoko_guardar_solicitud', 'kinoko_procesar_guardar_solicitud_ajax');
