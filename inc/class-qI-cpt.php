<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class KINOKO_CPT {

	public function register() {

		// Incluir CPTs
		require_once KINOKO_PATH . 'includes/cpt/class-kinoko-reportes.php';
		require_once KINOKO_PATH . 'includes/cpt/class-kinoko-solicitudes.php';

		// Instanciar
		(new KINOKO_CPT_Reportes())->register();
		(new KINOKO_CPT_Solicitudes())->register();
	}
}