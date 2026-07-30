<?php

defined('ABSPATH') || exit;

// Activación
function kinoko_activate() {
	//require_once KINOKO_PATH . 'inc/auth/customer-role.php';
	//kinoko_register_roles();
	flush_rewrite_rules();
}
