<?php

defined('ABSPATH') || exit;

// Activación
function kinoko_activate() {

	$kinoko_pages = [
		[
			'title'   => 'Nuevo Reporte de Equipo',
			'slug'    => 'nuevo-reporte-de-equipo',
			'content' => '[kinoko_formulario_reporte]'
		],
		[
			'title'   => 'Reportes de Equipo',
			'slug'    => 'reportes-de-equipo',
			'content' => '[kinoko_tabla_reportes]'
		],
	];

	foreach ($kinoko_pages as $kinoko_page) {

		$existing_page = get_page_by_path($kinoko_page['slug']);

		if (!$existing_page) {

			$kinoko_page_id = wp_insert_post([
				'post_title'   => $kinoko_page['title'],
				'post_name'    => $kinoko_page['slug'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => $kinoko_page['content']
			]);

			// Guardar IDs (por si después los necesitás)
			if ($kinoko_page_id) {
				update_option('kinoko_pagina_' . $kinoko_page['slug'], $kinoko_page_id);
			}
		}
	}

	flush_rewrite_rules();
}
