<?php

defined('ABSPATH') || exit;

/**
 * Carga la plantilla 'single-solicitud.php' desde el plugin cuando se visualiza
 * un post de tipo 'kinoko_solicitudes'.
 */
function kinoko_cargar_plantilla_single_solicitud($template) {

	if (is_singular('kinoko_solicitudes')) {
		$plugin_template = plugin_dir_path(dirname(dirname(__FILE__))) . 'templates/solicitudes/single-solicitud.php';

		if (file_exists($plugin_template)) {
			return $plugin_template;
		}
	}

	return $template;
}
add_filter('single_template', 'kinoko_cargar_plantilla_single_solicitud');
