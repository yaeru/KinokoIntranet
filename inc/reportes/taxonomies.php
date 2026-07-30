<?php

defined('ABSPATH') || exit;

/**
 * Registro de Taxonomías para Reportes de Equipo
 */
function kinoko_reportes_register_taxonomies() {

	// Definimos las taxonomías con su versión Singular, Plural y género ('m' = masculino, 'f' = femenino)
	$taxonomias = [
		'kinoko_reportes_estados' => [
			'singular' => 'Estado',
			'plural'   => 'Estados',
			'genero'   => 'm',
		],
		'kinoko_reportes_servicios' => [
			'singular' => 'Servicio',
			'plural'   => 'Servicios',
			'genero'   => 'm',
		],
		'kinoko_reportes_areas' => [
			'singular' => 'Área',
			'plural'   => 'Áreas',
			'genero'   => 'f',
		],
		'kinoko_reportes_pozos' => [
			'singular' => 'Pozo',
			'plural'   => 'Pozos',
			'genero'   => 'm',
		],
	];

	foreach ($taxonomias as $slug => $config) {
		$sing = $config['singular'];
		$plur = $config['plural'];
		$o_a  = ($config['genero'] === 'f') ? 'a' : 'o';
		$un_una = ($config['genero'] === 'f') ? 'una' : 'un';

		$labels = [
			'name'                       => $plur,
			'singular_name'              => $sing,
			'search_items'               => "Buscar {$plur}",
			'popular_items'              => "{$plur} populare" . ($config['genero'] === 'f' ? 's' : 's'),
			'all_items'                  => "Todas las {$plur}",
			'parent_item'                => "{$sing} padre",
			'parent_item_colon'          => "{$sing} padre:",
			'edit_item'                  => "Editar {$sing}",
			'update_item'                => "Actualizar {$sing}",
			'add_new_item'               => "Añadir nuev{$o_a} {$sing}",
			'new_item_name'              => "Nombre del/de la nuev{$o_a} {$sing}",
			'separate_items_with_commas' => "Separar {$plur} con comas",
			'add_or_remove_items'        => "Añadir o eliminar {$plur}",
			'choose_from_most_used'      => "Elegir de las más usadas",
			'not_found'                  => "No se encontraron {$plur}",
			'menu_name'                  => $plur,
		];

		register_taxonomy($slug, ['kinoko_reportes'], [
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true, /* Muestra la columna de la taxonomía en el listado de CPT del admin */
			'show_in_rest'      => true, /* Habilita soporte para Gutenberg y REST API */
			'rewrite'           => [ 'slug' => str_replace('kinoko_reportes_', 'reportes-', $slug) ],
		]);
	}
}
add_action('init', 'kinoko_reportes_register_taxonomies');