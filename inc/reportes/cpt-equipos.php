<?php

defined('ABSPATH') || exit;

/**
 * 1. Registro del Custom Post Type: Equipos
 */
function kinoko_register_cpt_equipos() {

	register_post_type('kinoko_equipos', [

		'labels' => [
			'name'               => 'Equipos',
			'singular_name'      => 'Equipo',
			'menu_name'          => 'Equipos',
			'name_admin_bar'     => 'Equipo',
			'add_new'            => 'Añadir nuevo',
			'add_new_item'       => 'Añadir nuevo equipo',
			'edit_item'          => 'Editar equipo',
			'new_item'           => 'Nuevo equipo',
			'view_item'          => 'Ver equipo',
			'search_items'       => 'Buscar equipos',
			'not_found'          => 'No se encontraron equipos',
			'not_found_in_trash' => 'No hay equipos en la papelera',
			'all_items'          => 'Todos los equipos',
		],

		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => 'edit.php?post_type=kinoko_reportes', /* Anidar submenú dentro de Reportes */
		'menu_icon'           => 'dashicons-hammer',
		'supports'            => [ 'title' ],
		'has_archive'         => false,
		'show_in_rest'        => true,
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'rewrite'             => [ 'slug' => 'equipos' ],

	]);
}
add_action('init', 'kinoko_register_cpt_equipos', 11);


/**
 * 2. Meta Box nativo: Asignar Operadora al Equipo
 */
function kinoko_equipos_add_meta_box() {
	add_meta_box(
		'kinoko_equipo_operadora_mb',
		'Operadora Perteneciente',
		'kinoko_equipos_meta_box_html',
		'kinoko_equipos',
		'side',
		'default'
	);
}
add_action('add_meta_boxes', 'kinoko_equipos_add_meta_box');

/**
 * Render HTML del Meta Box
 */
function kinoko_equipos_meta_box_html($post) {
	// Verificación de seguridad Nonce
	wp_nonce_field('kinoko_save_equipo_operadora', 'kinoko_equipo_operadora_nonce');

	// Valor guardado actualmente
	$operadora_actual_id = get_post_meta($post->ID, '_kinoko_operadora_id', true);

	// Obtener todas las operadoras publicadas
	$operadoras = get_posts([
		'post_type'      => 'kinoko_operadoras',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	]);

	?>
	<label for="kinoko_operadora_id" style="display:block; margin-bottom: 8px;">Selecciona la operadora:</label>
	<select name="kinoko_operadora_id" id="kinoko_operadora_id" class="widefat">
		<option value="">-- Sin Operadora --</option>
		<?php foreach ($operadoras as $operadora) : ?>
			<option value="<?php echo esc_attr($operadora->ID); ?>" <?php selected($operadora_actual_id, $operadora->ID); ?>>
				<?php echo esc_html($operadora->post_title); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * 3. Guardar la relación en BD al publicar/guardar el Equipo
 */
function kinoko_equipos_save_meta_box_data($post_id) {
	// Comprobar Nonce
	if (!isset($_POST['kinoko_equipo_operadora_nonce']) || !wp_verify_nonce($_POST['kinoko_equipo_operadora_nonce'], 'kinoko_save_equipo_operadora')) {
		return;
	}

	// Evitar guardado automático
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	// Comprobar permisos del usuario
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	// Sanitizar y guardar o eliminar meta
	if (isset($_POST['kinoko_operadora_id']) && !empty($_POST['kinoko_operadora_id'])) {
		update_post_meta($post_id, '_kinoko_operadora_id', sanitize_text_field($_POST['kinoko_operadora_id']));
	} else {
		delete_post_meta($post_id, '_kinoko_operadora_id');
	}
}
add_action('save_post_kinoko_equipos', 'kinoko_equipos_save_meta_box_data');