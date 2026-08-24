<?php

defined('ABSPATH') || exit;

function kinoko_register_cpt_reportes() {

	/**
	 * Reportes de Equipo
	 */
	register_post_type('kinoko_reportes', [

		'labels' => [
			'name'               => 'Reportes de equipo',
			'singular_name'      => 'Reporte de equipo',
			'menu_name'          => 'Reportes de equipo',
			'name_admin_bar'     => 'Reporte de equipo',
			'add_new'            => 'Añadir nuevo',
			'add_new_item'       => 'Añadir nuevo reporte',
			'edit_item'          => 'Editar reporte',
			'new_item'           => 'Nuevo reporte',
			'view_item'          => 'Ver reporte',
			'search_items'       => 'Buscar reportes',
			'not_found'          => 'No se encontraron reportes',
			'not_found_in_trash' => 'No hay reportes en la papelera',
			'all_items'          => 'Todos los reportes',
		],

		'public'        => true,
		'menu_icon'     => 'dashicons-location-alt',
		'supports'      => [ 'title' ],
		'has_archive'   => true,
		'show_in_rest'  => true, /* Gutenberg / API */

	]);
}

add_action('init', 'kinoko_register_cpt_reportes');

/**
 * 1. Definir columnas personalizadas en la tabla de Reportes
 */
function kinoko_reportes_set_custom_columns($columns) {
	// Reordenamos para insertar Operadora y Equipo después del Título
	$new_columns = [];

	foreach ($columns as $key => $title) {
		$new_columns[$key] = $title;
		if ($key === 'title') {
			$new_columns['operadora'] = 'Operadora';
			$new_columns['equipo']    = 'Equipo';
		}
	}

	return $new_columns;
}
add_filter('manage_kinoko_reportes_posts_columns', 'kinoko_reportes_set_custom_columns');

/**
 * 2. Renderizar el contenido de cada columna
 */
function kinoko_reportes_render_custom_columns($column, $post_id) {
	switch ($column) {
		case 'operadora':
			$operadora_id = get_post_meta($post_id, '_kinoko_operadora_id', true);
			if ($operadora_id) {
				$operadora = get_post($operadora_id);
				if ($operadora) {
					// Renderiza un enlace a la página de edición de esa operadora
					edit_post_link(esc_html($operadora->post_title), '', '', $operadora_id);
				} else {
					echo '<span style="color:#999;">—</span>';
				}
			} else {
				echo '<span style="color:#999;">—</span>';
			}
			break;

		case 'equipo':
			$equipo_id = get_post_meta($post_id, '_kinoko_equipo_id', true);
			if ($equipo_id) {
				$equipo = get_post($equipo_id);
				if ($equipo) {
					edit_post_link(esc_html($equipo->post_title), '', '', $equipo_id);
				} else {
					echo '<span style="color:#999;">—</span>';
				}
			} else {
				echo '<span style="color:#999;">—</span>';
			}
			break;
	}
}
add_action('manage_kinoko_reportes_posts_custom_column', 'kinoko_reportes_render_custom_columns', 10, 2);