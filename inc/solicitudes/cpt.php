<?php

defined('ABSPATH') || exit;

function kinoko_register_cpt_solicitudes() {

	/**
	 * Lugares
	 */
	register_post_type('kinoko_solicitudes', [

		'labels' => [
			'name'                  => 'Solicitudes',
			'singular_name'         => 'Solicitud',
			'menu_name'             => 'Solicitudes',
			'name_admin_bar'        => 'Solicitud',
			'add_new'               => 'Añadir nueva',
			'add_new_item'          => 'Añadir nueva solicitud',
			'edit_item'             => 'Editar solicitud',
			'new_item'              => 'Nueva solicitud',
			'view_item'             => 'Ver solicitud',
			'view_items'            => 'Ver solicitudes',
			'search_items'          => 'Buscar solicitudes',
			'not_found'             => 'No se encontraron solicitudes',
			'not_found_in_trash'    => 'No hay solicitudes en la papelera',
			'all_items'             => 'Todos los solicitudes',
		],

		'public' => true,
		'menu_icon' => 'dashicons-media-spreadsheet',
		'supports' => ['title'],
		'has_archive' => true,

	]);
}

add_action('init', 'kinoko_register_cpt_solicitudes');