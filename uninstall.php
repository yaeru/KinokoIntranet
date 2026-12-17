<?php
/**
 * Desinstalación de Kinoko Intranet.
 *
 * Solo limpia lo que el plugin creó para sí mismo (rol y capacidad).
 * El contenido (reportes, operadoras, equipos, ubicaciones, solicitudes)
 * se conserva: borrarlo en una desinstalación accidental sería irreversible.
 */

defined('WP_UNINSTALL_PLUGIN') || exit;

// Rol y capacidad del plugin.
remove_role('kinoko_operador');

foreach (['administrator', 'editor', 'author'] as $kinoko_rol) {
	$kinoko_existente = get_role($kinoko_rol);
	if ($kinoko_existente) {
		$kinoko_existente->remove_cap('kinoko_crear_reportes');
		$kinoko_existente->remove_cap('kinoko_acceder_admin');
	}
}

// IDs de páginas creadas en la activación.
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'kinoko_pagina_%'");

// Reglas de reescritura de los CPT del plugin.
flush_rewrite_rules();
