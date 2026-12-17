<?php
/**
 * Shortcode [kinoko_login]
 *
 * Página de ingreso propia, para que los usuarios de campo no pasen por
 * wp-login.php. El envío va por admin-post.php y usa wp_signon(), así que no
 * depende de la cookie de prueba que WordPress exige en su propio formulario.
 */

defined('ABSPATH') || exit;

/**
 * URL de la página de ingreso del plugin, o wp-login.php si todavía no existe.
 *
 * @return string
 */
function kinoko_url_login() {

	$pagina = get_page_by_path('ingresar');

	if ($pagina) {
		return get_permalink($pagina);
	}

	return wp_login_url();
}

/**
 * Procesa el envío del formulario de ingreso.
 */
function kinoko_procesar_login() {

	$redireccion = isset($_POST['redirect_to']) ? esc_url_raw(wp_unslash($_POST['redirect_to'])) : '';
	$destino     = $redireccion ? $redireccion : kinoko_url_nuevo_reporte();
	$pagina      = kinoko_url_login();

	if (!isset($_POST['kinoko_login_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['kinoko_login_nonce'])), 'kinoko_login')) {
		wp_safe_redirect(add_query_arg('kinoko_login', 'nonce', $pagina));
		exit;
	}

	$credenciales = [
		'user_login'    => isset($_POST['kinoko_user']) ? sanitize_text_field(wp_unslash($_POST['kinoko_user'])) : '',
		'user_password' => isset($_POST['kinoko_pass']) ? (string) wp_unslash($_POST['kinoko_pass']) : '',
		'remember'      => true,
	];

	if ($credenciales['user_login'] === '' || $credenciales['user_password'] === '') {
		wp_safe_redirect(add_query_arg('kinoko_login', 'vacio', $pagina));
		exit;
	}

	$usuario = wp_signon($credenciales, is_ssl());

	if (is_wp_error($usuario)) {
		wp_safe_redirect(add_query_arg('kinoko_login', 'error', $pagina));
		exit;
	}

	// Quien no entra al panel va derecho a su formulario de carga.
	if (!user_can($usuario, 'kinoko_acceder_admin')) {
		$destino = kinoko_url_nuevo_reporte();
	}

	wp_safe_redirect($destino);
	exit;
}
add_action('admin_post_nopriv_kinoko_login', 'kinoko_procesar_login');
add_action('admin_post_kinoko_login', 'kinoko_procesar_login');

/**
 * Mensaje según el motivo del intento fallido.
 *
 * @return string
 */
function kinoko_login_mensaje_error() {

	$motivo = isset($_GET['kinoko_login']) ? sanitize_text_field(wp_unslash($_GET['kinoko_login'])) : '';

	switch ($motivo) {
		case 'vacio':
			return 'Completá usuario y contraseña.';
		case 'nonce':
			return 'La sesión del formulario venció. Intentá de nuevo.';
		case 'error':
			return 'Usuario o contraseña incorrectos.';
	}

	return '';
}

function kinoko_shortcode_login($atts) {

	// Ya logueado: saludar y ofrecer salida.
	if (is_user_logged_in()) {

		$usuario = wp_get_current_user();
		$salida  = '<div class="kinoko-form-container"><div class="kinoko-form-header"><h3>Ya estás conectado</h3></div>';
		$salida .= '<p class="kinoko-login-texto">Sesión iniciada como <strong>' . esc_html($usuario->display_name) . '</strong>.</p>';

		if (kinoko_usuario_puede_reportar()) {
			$salida .= '<p><a class="button button-primary" href="' . esc_url(kinoko_url_nuevo_reporte()) . '">Cargar un reporte</a></p>';
		}

		$salida .= '<p><a href="' . esc_url(wp_logout_url(home_url('/'))) . '">Cerrar sesión</a></p></div>';

		return $salida;
	}

	$mensaje = kinoko_login_mensaje_error();
	$destino = isset($_GET['redirect_to']) ? esc_url_raw(wp_unslash($_GET['redirect_to'])) : kinoko_url_nuevo_reporte();

	ob_start();
	?>
	<div class="kinoko-form-container kinoko-login">
		<form id="kinoko-login-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">

			<input type="hidden" name="action" value="kinoko_login">
			<input type="hidden" name="redirect_to" value="<?php echo esc_url($destino); ?>">
			<?php wp_nonce_field('kinoko_login', 'kinoko_login_nonce'); ?>

			<div class="kinoko-form-header">
				<h3>Ingresar</h3>
			</div>

			<?php if ($mensaje) : ?>
				<div class="kinoko-form-alert alert-error"><?php echo esc_html($mensaje); ?></div>
			<?php endif; ?>

			<div class="kinoko-form-grid">
				<div class="kinoko-form-field kinoko-full-width">
					<label for="kinoko_user">Usuario o correo <span class="required">*</span></label>
					<input type="text" id="kinoko_user" name="kinoko_user" autocomplete="username" required>
				</div>

				<div class="kinoko-form-field kinoko-full-width">
					<label for="kinoko_pass">Contraseña <span class="required">*</span></label>
					<input type="password" id="kinoko_pass" name="kinoko_pass" autocomplete="current-password" required>
				</div>
			</div>

			<div class="kinoko-form-submit">
				<button type="submit" class="button button-primary">Ingresar</button>
			</div>

			<p class="kinoko-login-ayuda">
				<a href="<?php echo esc_url(wp_lostpassword_url(kinoko_url_login())); ?>">Olvidé mi contraseña</a>
			</p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('kinoko_login', 'kinoko_shortcode_login');
