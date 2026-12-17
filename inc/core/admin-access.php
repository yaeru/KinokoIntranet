<?php
/**
 * Acceso al panel de WordPress.
 *
 * Los roles de campo (kinoko_operador) trabajan solo desde el front-end: cargan
 * reportes y consultan las vistas públicas, pero no entran a wp-admin.
 * Quien tiene la capacidad kinoko_acceder_admin sigue usando el panel normal.
 */

defined('ABSPATH') || exit;

/**
 * ¿El usuario actual puede entrar al panel?
 *
 * @return bool
 */
function kinoko_puede_acceder_admin() {
	return current_user_can('kinoko_acceder_admin');
}

/**
 * Páginas del panel que se permiten aunque el usuario no tenga acceso general:
 * AJAX, formularios de admin-post, carga de medios y el propio perfil (para que
 * pueda cambiar su contraseña).
 *
 * @return bool
 */
function kinoko_pagina_admin_permitida() {
	global $pagenow;

	$permitidas = apply_filters('kinoko_paginas_admin_permitidas', [
		'admin-ajax.php',
		'admin-post.php',
		'async-upload.php',
		'profile.php',
	]);

	return in_array($pagenow, $permitidas, true);
}

/**
 * Expulsa del panel a quien no tiene la capacidad.
 */
function kinoko_redirigir_sin_admin() {

	if (!is_user_logged_in() || kinoko_puede_acceder_admin()) {
		return;
	}

	if (wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}

	if (kinoko_pagina_admin_permitida()) {
		return;
	}

	$destino = apply_filters('kinoko_redirect_sin_admin', home_url('/'));
	wp_safe_redirect($destino);
	exit;
}

// admin_init cubre el dashboard y las pantallas comunes; admin_page_access_denied
// cubre las que WordPress rechaza por capacidad antes de llegar a admin_init
// (edit.php, upload.php, etc.), que sin este hook devuelven un 403 crudo.
add_action('admin_init', 'kinoko_redirigir_sin_admin');
add_action('admin_page_access_denied', 'kinoko_redirigir_sin_admin');

/**
 * Sin barra de administración en el front-end para esos roles.
 *
 * @param bool $mostrar
 * @return bool
 */
function kinoko_ocultar_admin_bar($mostrar) {
	if (is_user_logged_in() && !kinoko_puede_acceder_admin()) {
		return false;
	}

	return $mostrar;
}
add_filter('show_admin_bar', 'kinoko_ocultar_admin_bar');

/**
 * URL del formulario de reportes en el front-end.
 *
 * @return string
 */
function kinoko_url_nuevo_reporte() {
	$pagina = get_page_by_path('nuevo-reporte-de-equipo');

	return $pagina ? get_permalink($pagina) : home_url('/');
}

/**
 * Después de iniciar sesión, llevar al operador al formulario en vez del panel.
 *
 * @param string  $redirect_to
 * @param string  $requested
 * @param WP_User $user
 * @return string
 */
function kinoko_login_redirect($redirect_to, $requested, $user) {

	if (!($user instanceof WP_User) || user_can($user, 'kinoko_acceder_admin')) {
		return $redirect_to;
	}

	return kinoko_url_nuevo_reporte();
}
add_filter('login_redirect', 'kinoko_login_redirect', 10, 3);
