<?php

defined('ABSPATH') || exit;

/**
 * 1. Registrar Meta Box en CPT Reportes
 */
function kinoko_reportes_add_meta_boxes() {
	add_meta_box(
		'kinoko_reporte_equipo_mb',
		'Asignación de Operadora y Equipo',
		'kinoko_reportes_equipo_mb_html',
		'kinoko_reportes',
		'side',
		'high'
	);
}
add_action('add_meta_boxes', 'kinoko_reportes_add_meta_boxes');

/**
 * 2. Render HTML del Meta Box
 */
function kinoko_reportes_equipo_mb_html($post) {
	wp_nonce_field('kinoko_save_reporte_equipo', 'kinoko_reporte_equipo_nonce');

	// Valores guardados previamente
	$equipo_actual_id    = get_post_meta($post->ID, '_kinoko_equipo_id', true);
	$operadora_actual_id = get_post_meta($post->ID, '_kinoko_operadora_id', true);

	// Si no hay operadora guardada en el reporte pero sí equipo, deducimos la operadora
	if (empty($operadora_actual_id) && !empty($equipo_actual_id)) {
		$operadora_actual_id = get_post_meta($equipo_actual_id, '_kinoko_operadora_id', true);
	}

	// Obtener TODAS las operadoras
	$operadoras = get_posts([
		'post_type'      => 'kinoko_operadoras',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	]);

	// Obtener EQUIPOS filtrados solo si hay una operadora seleccionada previamente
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
	?>

	<!-- Field Operadoras -->
	<div style="margin-bottom: 12px;">
		<label for="kinoko_operadora_id" style="display:block; margin-bottom: 4px; font-weight:600;">Operadora:</label>
		<select name="kinoko_operadora_id" id="kinoko_operadora_id" class="widefat">
			<option value="">-- Seleccionar Operadora --</option>
			<?php foreach ($operadoras as $operadora) : ?>
				<option value="<?php echo esc_attr($operadora->ID); ?>" <?php selected($operadora_actual_id, $operadora->ID); ?>>
					<?php echo esc_html($operadora->post_title); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>

	<!-- Field Equipos (Dinámico) -->
	<div>
		<label for="kinoko_equipo_id" style="display:block; margin-bottom: 4px; font-weight:600;">Equipo:</label>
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

	<!-- JavaScript Nativo AJAX -->
	<script>
	document.addEventListener('DOMContentLoaded', function() {
		const selectOperadora = document.getElementById('kinoko_operadora_id');
		const selectEquipo = document.getElementById('kinoko_equipo_id');

		if (!selectOperadora || !selectEquipo) return;

		selectOperadora.addEventListener('change', function() {
			const operadoraId = this.value;

			// Resetear el select de equipos
			selectEquipo.innerHTML = '<option value="">Cargando equipos...</option>';
			selectEquipo.disabled = true;

			if (!operadoraId) {
				selectEquipo.innerHTML = '<option value="">-- Primero elija Operadora --</option>';
				return;
			}

			// Petición AJAX vía fetch
			const formData = new FormData();
			formData.append('action', 'kinoko_get_equipos_by_operadora');
			formData.append('operadora_id', operadoraId);
			formData.append('security', '<?php echo wp_create_nonce("kinoko_ajax_equipos_nonce"); ?>');

			fetch(ajaxurl, {
				method: 'POST',
				body: formData
			})
			.then(response => response.json())
			.then(res => {
				if (res.success && res.data.length > 0) {
					selectEquipo.innerHTML = '<option value="">-- Seleccionar Equipo --</option>';
					res.data.forEach(equipo => {
						const option = document.createElement('option');
						option.value = equipo.id;
						option.textContent = equipo.title;
						selectEquipo.appendChild(option);
					});
					selectEquipo.disabled = false;
				} else {
					selectEquipo.innerHTML = '<option value="">No hay equipos para esta operadora</option>';
				}
			})
			.catch(err => {
				console.error('Error AJAX:', err);
				selectEquipo.innerHTML = '<option value="">Error al cargar equipos</option>';
			});
		});
	});
	</script>
	<?php
}

/**
 * 3. Endpoint AJAX para devolver Equipos por Operadora
 */
function kinoko_ajax_get_equipos_by_operadora() {
	check_ajax_referer('kinoko_ajax_equipos_nonce', 'security');

	$operadora_id = isset($_POST['operadora_id']) ? intval($_POST['operadora_id']) : 0;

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
 * 4. Guardar datos en la Base de Datos
 */
function kinoko_reportes_save_meta_box_data($post_id) {
	if (!isset($_POST['kinoko_reporte_equipo_nonce']) || !wp_verify_nonce($_POST['kinoko_reporte_equipo_nonce'], 'kinoko_save_reporte_equipo')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	// Guardar Operadora
	if (isset($_POST['kinoko_operadora_id']) && !empty($_POST['kinoko_operadora_id'])) {
		update_post_meta($post_id, '_kinoko_operadora_id', sanitize_text_field($_POST['kinoko_operadora_id']));
	} else {
		delete_post_meta($post_id, '_kinoko_operadora_id');
	}

	// Guardar Equipo
	if (isset($_POST['kinoko_equipo_id']) && !empty($_POST['kinoko_equipo_id'])) {
		update_post_meta($post_id, '_kinoko_equipo_id', sanitize_text_field($_POST['kinoko_equipo_id']));
	} else {
		delete_post_meta($post_id, '_kinoko_equipo_id');
	}
}
add_action('save_post_kinoko_reportes', 'kinoko_reportes_save_meta_box_data');