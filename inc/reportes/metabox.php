<?php

defined('ABSPATH') || exit;

/**
 * 1. Registrar Meta Box en CPT Reportes
 */
function kinoko_reportes_add_meta_boxes() {
	add_meta_box(
		'kinoko_reporte_equipo_mb',
		'Detalles del Reporte de Equipo',
		'kinoko_reportes_equipo_mb_html',
		'kinoko_reportes',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'kinoko_reportes_add_meta_boxes');

/**
 * 2. Render HTML del Meta Box
 */
function kinoko_reportes_equipo_mb_html($post) {
	wp_nonce_field('kinoko_save_reporte_equipo', 'kinoko_reporte_equipo_nonce');

	// Recuperar metadatos guardados
	$equipo_actual_id    = get_post_meta($post->ID, '_kinoko_equipo_id', true);
	$operadora_actual_id = get_post_meta($post->ID, '_kinoko_operadora_id', true);
	$ubicacion_actual_id = get_post_meta($post->ID, '_kinoko_ubicacion_id', true); // <-- Corregido: recuperación del ID
	$descripcion         = get_post_meta($post->ID, '_kinoko_reporte_descripcion', true);
	$adjunto_id          = get_post_meta($post->ID, '_kinoko_reporte_adjunto_id', true);

	if (empty($operadora_actual_id) && !empty($equipo_actual_id)) {
		$operadora_actual_id = get_post_meta($equipo_actual_id, '_kinoko_operadora_id', true);
	}

	$operadoras = get_posts([
		'post_type'      => 'kinoko_operadoras',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	]);

	$equipos = [];
	if (!empty($operadora_actual_id)) {
		$equipos = get_posts([
			'post_type'      => 'kinoko_equipos',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'meta_query'     => [
				[
					'key'   => '_kinoko_operadora_id',
					'value' => $operadora_actual_id,
				],
			],
		]);
	}

	$ubicaciones = get_posts([
		'post_type'      => 'kinoko_ubicaciones',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	]);
	?>

	<!-- Layout superior organizado en 3 columnas -->
	<div style="display: flex; gap: 16px; margin-bottom: 16px;">
		<!-- Operadora -->
		<div style="flex: 1;">
			<label for="kinoko_operadora_id" style="display:block; margin-bottom: 6px; font-weight:600;">Operadora:</label>
			<select name="kinoko_operadora_id" id="kinoko_operadora_id" class="widefat">
				<option value="">-- Seleccionar Operadora --</option>
				<?php foreach ($operadoras as $operadora) : ?>
					<option value="<?php echo esc_attr($operadora->ID); ?>" <?php selected($operadora_actual_id, $operadora->ID); ?>>
						<?php echo esc_html($operadora->post_title); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<!-- Equipo -->
		<div style="flex: 1;">
			<label for="kinoko_equipo_id" style="display:block; margin-bottom: 6px; font-weight:600;">Equipo:</label>
			<select name="kinoko_equipo_id" id="kinoko_equipo_id" class="widefat" <?php disabled(empty($operadora_actual_id)); ?>>
				<option value="">
					<?php echo empty($operadora_actual_id) ? '-- Primero elija Operadora --' : '-- Seleccionar Equipo --'; ?>
				</option>
				<?php foreach ($equipos as $equipo) : ?>
					<option value="<?php echo esc_attr($equipo->ID); ?>" <?php selected($equipo_actual_id, $equipo->ID); ?>>
						<?php echo esc_html($equipo->post_title); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<!-- Ubicación -->
		<div style="flex: 1;">
			<label for="kinoko_ubicacion_id" style="display:block; margin-bottom: 6px; font-weight:600;">Ubicación:</label>
			<select name="kinoko_ubicacion_id" id="kinoko_ubicacion_id" class="widefat">
				<option value="">-- Seleccionar Ubicación --</option>
				<?php foreach ($ubicaciones as $ubicacion) : ?>
					<option value="<?php echo esc_attr($ubicacion->ID); ?>" <?php selected($ubicacion_actual_id, $ubicacion->ID); ?>>
						<?php echo esc_html($ubicacion->post_title); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>

	<!-- Campo Descripción (Textarea) -->
	<div style="margin-bottom: 16px;">
		<label for="kinoko_reporte_descripcion" style="display:block; margin-bottom: 6px; font-weight:600;">
			Descripción del Reporte:
		</label>
		<textarea 
			name="kinoko_reporte_descripcion" 
			id="kinoko_reporte_descripcion" 
			rows="4" 
			class="widefat" 
			placeholder="Detalle los acontecimientos o trabajo realizado..."><?php echo esc_textarea($descripcion); ?></textarea>
	</div>

	<!-- Campo Adjuntar Archivo -->
	<div>
		<label style="display:block; margin-bottom: 6px; font-weight:600;">Archivo Adjunto (PDF / Documentos / Imágenes):</label>
		<input type="hidden" name="kinoko_reporte_adjunto_id" id="kinoko_adjunto_id" value="<?php echo esc_attr($adjunto_id); ?>">
		
		<button type="button" class="button button-secondary" id="kinoko_upload_adjunto_btn">
			<span class="dashicons dashicons-paperclip" style="vertical-align: middle; margin-top: -2px;"></span> Seleccionar o subir archivo
		</button>

		<button type="button" class="button button-link-delete" id="kinoko_remove_adjunto_btn" style="margin-left: 8px; <?php echo empty($adjunto_id) ? 'display:none;' : ''; ?>">
			Quitar archivo
		</button>

		<div id="kinoko_adjunto_preview" style="margin-top: 8px; font-size: 13px;">
			<?php 
			if (!empty($adjunto_id)) :
				$file_url = wp_get_attachment_url($adjunto_id);
				$file_name = get_the_title($adjunto_id);
				if ($file_url) : ?>
					<strong>Archivo seleccionado:</strong> 
					<a href="<?php echo esc_url($file_url); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html($file_name); ?>
					</a>
				<?php endif;
			endif; 
			?>
		</div>
	</div>
	<?php
}

/**
 * 3. Endpoint AJAX para devolver Equipos por Operadora
 */
function kinoko_ajax_get_equipos_by_operadora() {
	check_ajax_referer('kinoko_ajax_equipos_nonce', 'security');

	if (!current_user_can('edit_posts')) {
		wp_send_json_error('Sin permiso para consultar equipos.', 403);
	}

	$operadora_id = isset($_POST['operadora_id']) ? absint(wp_unslash($_POST['operadora_id'])) : 0;

	if (!$operadora_id) {
		wp_send_json_error('ID de operadora inválido');
	}

	$equipos = get_posts([
		'post_type'      => 'kinoko_equipos',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
		'meta_query'     => [
			[
				'key'   => '_kinoko_operadora_id',
				'value' => $operadora_id,
			],
		],
	]);

	$data = [];
	foreach ($equipos as $equipo) {
		$data[] = [
			'id'    => $equipo->ID,
			'title' => $equipo->post_title,
		];
	}

	wp_send_json_success($data);
}
add_action('wp_ajax_kinoko_get_equipos_by_operadora', 'kinoko_ajax_get_equipos_by_operadora');

/**
 * 4. Guardar todos los metadatos de forma segura
 */
function kinoko_reportes_save_meta_box_data($post_id) {
	// Verificación de Nonce
	if (
		!isset($_POST['kinoko_reporte_equipo_nonce']) ||
		!wp_verify_nonce(
			sanitize_text_field(wp_unslash($_POST['kinoko_reporte_equipo_nonce'])),
			'kinoko_save_reporte_equipo'
		)
	) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	// 1. Guardar Operadora
	if (isset($_POST['kinoko_operadora_id']) && !empty($_POST['kinoko_operadora_id'])) {
		$operadora_id = sanitize_text_field(wp_unslash($_POST['kinoko_operadora_id']));
		update_post_meta($post_id, '_kinoko_operadora_id', $operadora_id);
	} else {
		delete_post_meta($post_id, '_kinoko_operadora_id');
	}

	// 2. Guardar Equipo
	if (isset($_POST['kinoko_equipo_id']) && !empty($_POST['kinoko_equipo_id'])) {
		$equipo_id = sanitize_text_field(wp_unslash($_POST['kinoko_equipo_id']));
		update_post_meta($post_id, '_kinoko_equipo_id', $equipo_id);
	} else {
		delete_post_meta($post_id, '_kinoko_equipo_id');
	}

	// 3. Guardar Ubicación (Agregado)
	if (isset($_POST['kinoko_ubicacion_id']) && !empty($_POST['kinoko_ubicacion_id'])) {
		$ubicacion_id = sanitize_text_field(wp_unslash($_POST['kinoko_ubicacion_id']));
		update_post_meta($post_id, '_kinoko_ubicacion_id', $ubicacion_id);
	} else {
		delete_post_meta($post_id, '_kinoko_ubicacion_id');
	}

	// 4. Guardar Descripción
	if (isset($_POST['kinoko_reporte_descripcion'])) {
		$descripcion = sanitize_textarea_field(wp_unslash($_POST['kinoko_reporte_descripcion']));
		update_post_meta($post_id, '_kinoko_reporte_descripcion', $descripcion);
	}

	// 5. Guardar ID de Adjunto
	if (isset($_POST['kinoko_reporte_adjunto_id']) && !empty($_POST['kinoko_reporte_adjunto_id'])) {
		$adjunto_id = intval(wp_unslash($_POST['kinoko_reporte_adjunto_id']));
		update_post_meta($post_id, '_kinoko_reporte_adjunto_id', $adjunto_id);
	} else {
		delete_post_meta($post_id, '_kinoko_reporte_adjunto_id');
	}
}
add_action('save_post_kinoko_reportes', 'kinoko_reportes_save_meta_box_data');