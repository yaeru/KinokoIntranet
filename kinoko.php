<?php
/**
 * Plugin Name: Kinoko Intranet
 * Plugin URI: https://quierohacertuweb.com
 * Description: Intranet de gestión: reportes de equipo, operadoras, ubicaciones y solicitudes de compra, con formularios front-end, tablas filtrables y gráficos estadísticos.
 * Version: 0.0.6
 * Author: Yael Duckwen
 * Author URI: https://quierohacertuweb.com/
 * Text Domain: kinoko
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

defined('ABSPATH') || exit;

// Constantes
define( 'KINOKO_PATH', plugin_dir_path( __FILE__ ) );
define( 'KINOKO_URL', plugin_dir_url( __FILE__ ) );

// Core
require_once KINOKO_PATH . 'inc/core/enqueue.php';
require_once KINOKO_PATH . 'inc/core/activation.php';
require_once KINOKO_PATH . 'inc/core/comments-remove.php';
require_once KINOKO_PATH . 'inc/core/users.php';
require_once KINOKO_PATH . 'inc/core/admin-access.php';
require_once KINOKO_PATH . 'inc/core/login.php';

register_activation_hook(__FILE__, 'kinoko_activate');

// General
require_once KINOKO_PATH . 'inc/ubicaciones/init.php';
require_once KINOKO_PATH . 'inc/reportes/init.php';
require_once KINOKO_PATH . 'inc/solicitudes/init.php';

// require_once KINOKO_PATH . 'admin/class-kinoko-admin.php';
// require_once KINOKO_PATH . 'admin/class-kinoko-frontend.php';

// Desactivación
function kinoko_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'kinoko_deactivate');