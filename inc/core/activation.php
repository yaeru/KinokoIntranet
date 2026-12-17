<?php

defined('ABSPATH') || exit;

/**
 * Registra el rol de campo y reparte la capacidad de carga de reportes.
 *
 * - kinoko_operador: entra al sitio, sube archivos y carga reportes desde el
 *   front-end, pero no administra contenido ajeno.
 * - administrator / editor / author: conservan la capacidad para no perder
 *   el flujo de trabajo que ya usaban.
 */
function kinoko_registrar_roles() {

	$rol = get_role('kinoko_operador');

	if (!$rol) {
		add_role('kinoko_operador', 'Operador de campo', [
			'read'         => true,
			'upload_files' => true,
		]);
		$rol = get_role('kinoko_operador');
	}

	if ($rol) {
		$rol->add_cap('kinoko_crear_reportes');
		$rol->add_cap('kinoko_crear_solicitudes');
	}

	foreach (['administrator', 'editor', 'author'] as $nombre_rol) {
		$existente = get_role($nombre_rol);
		if ($existente) {
			$existente->add_cap('kinoko_crear_reportes');
			$existente->add_cap('kinoko_crear_solicitudes');
			$existente->add_cap('kinoko_acceder_admin');
		}
	}
}

/**
 * Quita la capacidad y el rol del plugin.
 */
function kinoko_quitar_roles() {

	remove_role('kinoko_operador');

	foreach (['administrator', 'editor', 'author'] as $nombre_rol) {
		$existente = get_role($nombre_rol);
		if ($existente) {
			$existente->remove_cap('kinoko_crear_reportes');
			$existente->remove_cap('kinoko_crear_solicitudes');
			$existente->remove_cap('kinoko_acceder_admin');
		}
	}
}

// Activación
function kinoko_activate() {

	kinoko_registrar_roles();

	$kinoko_pages = [
		[
			'title'   => 'Nuevo Reporte',
			'slug'    => 'nuevo-reporte-de-equipo',
			'content' => '[kinoko_formulario_reporte]'
		],
		[
			'title'   => 'Reportes',
			'slug'    => 'reportes-de-equipo',
			'content' => '[kinoko_tabla_reportes]'
		],
		[
			'title'   => 'Solicitudes de compra',
			'slug'    => 'solicitudes-de-compra',
			'content' => '[kinoko_tabla_solicitudes]'
		],
		[
			'title'   => 'Nueva Solicitud de Compra',
			'slug'    => 'nueva-solicitud-de-compra',
			'content' => '[kinoko_formulario_solicitud]'
		],
		[
			'title'   => 'Ingresar',
			'slug'    => 'ingresar',
			'content' => '[kinoko_login]'
		],
		[
			'title'   => 'Estadísticas',
			'slug'    => 'estadisticas',
			'content' => '[kinoko_estadisticas_reportes]'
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
