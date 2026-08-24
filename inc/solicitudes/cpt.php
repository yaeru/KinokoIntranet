<?php

defined('ABSPATH') || exit;

function kinoko_register_cpt_solicitudes() {

	/**
	 * Lugares
	 */
	register_post_type('kinoko_solicitudes', [

		'labels' => [
			'name'                  => 'Solicitudes de compra',
			'singular_name'         => 'Solicitud de compra',
			'menu_name'             => 'Solicitudes de compra',
			'name_admin_bar'        => 'Solicitud de compra',
			'add_new'               => 'Añadir nueva',
			'add_new_item'          => 'Añadir nueva solicitud de compra',
			'edit_item'             => 'Editar solicitud',
			'new_item'              => 'Nueva solicitud',
			'view_item'             => 'Ver solicitud de compra',
			'view_items'            => 'Ver solicitudes de compra',
			'search_items'          => 'Buscar solicitudes de compra',
			'not_found'             => 'No se encontraron solicitudes de compra',
			'not_found_in_trash'    => 'No hay solicitudes de compra en la papelera',
			'all_items'             => 'Todas las solicitudes de compra',
		],

		'public' => true,
		'menu_icon' => 'dashicons-media-spreadsheet',
		'supports' => ['title'],
		'has_archive' => true,

	]);
}

add_action('init', 'kinoko_register_cpt_solicitudes');