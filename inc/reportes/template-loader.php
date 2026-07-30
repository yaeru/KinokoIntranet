<?php

defined('ABSPATH') || exit;

/**
 * Carga la plantilla 'single-reporte.php' desde el plugin cuando se visualiza un post de tipo 'kinoko_reportes'.
 */
function kinoko_cargar_plantilla_single_reporte($template) {
	if (is_singular('kinoko_reportes')) {
		$plugin_template = plugin_dir_path(dirname(dirname(__FILE__))) . 'templates/reportes/single-reporte.php';

		if (file_exists($plugin_template)) {
			return $plugin_template;
		}
	}
	return $template;
}
add_filter('single_template', 'kinoko_cargar_plantilla_single_reporte');