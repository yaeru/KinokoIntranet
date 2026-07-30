<?php

defined('ABSPATH') || exit;

/**
 * Registro de Custom Post Type: Operadoras
 */
function kinoko_register_cpt_operadoras() {

	register_post_type('kinoko_operadoras', [

		'labels' => [
			'name'               => 'Operadoras',
			'singular_name'      => 'Operadora',
			'menu_name'          => 'Operadoras',
			'name_admin_bar'     => 'Operadora',
			'add_new'            => 'Añadir nueva',
			'add_new_item'       => 'Añadir nueva operadora',
			'edit_item'          => 'Editar operadora',
			'new_item'           => 'Nueva operadora',
			'view_item'          => 'Ver operadora',
			'search_items'       => 'Buscar operadoras',
			'not_found'          => 'No se encontraron operadoras',
			'not_found_in_trash' => 'No hay operadoras en la papelera',
			'all_items'          => 'Todas las operadoras',
		],

		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => 'edit.php?post_type=kinoko_reportes', /* Anidar submenú dentro de Reportes */
		'menu_icon'           => 'dashicons-building',
		'supports'            => [ 'title', 'editor', 'thumbnail' ], /* Title = Nombre, Editor = Descripción / Datos */
		'has_archive'         => false,
		'show_in_rest'        => true,
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'rewrite'             => [ 'slug' => 'operadoras' ],

	]);
}

add_action('init', 'kinoko_register_cpt_operadoras', 11);