<?php

defined('ABSPATH') || exit;

/**
 * Cargar assets personalizados para el Admin de Kinoko
 */
function kinoko_enqueue_admin_assets() {
	$screen = get_current_screen();

	if (!$screen) {
		return;
	}

	// Lista de nuestros Custom Post Types
	$mis_cpts = ['kinoko_reportes', 'kinoko_equipos', 'kinoko_operadoras'];

	// Se activa solo si estamos en uno de nuestros CPTs
	if (in_array($screen->post_type, $mis_cpts)) {

		// OBTENER LA URL BASE DEL PLUGIN (independiente de la ubicación de este file):
		// Subimos 2 niveles desde /inc/core/ hacia la raíz /kinoko/
		$plugin_main_file = dirname(dirname(dirname(__FILE__))) . '/kinoko.php'; 
		
		// Construimos la URL completa al CSS
		$css_url = plugins_url('assets/css/kinoko-admin.css', $plugin_main_file);

		wp_enqueue_style(
			'kinoko-admin-style',
			$css_url,
			[],
			'1.0.0'
		);
	}
}
add_action('admin_enqueue_scripts', 'kinoko_enqueue_admin_assets');