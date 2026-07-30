<?php

defined('ABSPATH') || exit;

function kinoko_enqueue_admin_assets() {
	$screen = get_current_screen();

	if (!$screen) {
		return;
	}

	$mis_cpts = ['kinoko_reportes', 'kinoko_equipos', 'kinoko_operadoras'];

	if (in_array($screen->post_type, $mis_cpts)) {

		// Cargar Media Uploader nativo si estamos en kinoko_reportes
		if ($screen->post_type === 'kinoko_reportes') {
			wp_enqueue_media();
		}

		$plugin_main_file = dirname(dirname(dirname(__FILE__))) . '/kinoko.php'; 

		wp_enqueue_style(
			'kinoko-admin-style',
			plugins_url('assets/css/kinoko-admin.css', $plugin_main_file),
			[],
			'1.0.0'
		);

		wp_enqueue_script(
			'kinoko-admin-script',
			plugins_url('assets/js/kinoko-admin.js', $plugin_main_file),
			['jquery'],
			'1.0.0',
			true
		);

		wp_localize_script('kinoko-admin-script', 'kinokoData', [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('kinoko_ajax_equipos_nonce'),
		]);
	}
}
add_action('admin_enqueue_scripts', 'kinoko_enqueue_admin_assets');