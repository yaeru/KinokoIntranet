<?php

defined('ABSPATH') || exit;

/**
 * Shortcode: [kinoko_estadisticas_reportes]
 *
 * Muestra widgets de estadísticas de reportes con gráficos (Chart.js):
 *  - Tortas de Operadoras, Ubicación y Servicio, cada una con su propio
 *    selector de rango (7, 15, 30 días o 1 año) y leyenda con % y conteos.
 *  - Gráfico de evolución temporal de reportes en el rango seleccionado.
 *
 * Los datos se pasan al frontend (una sola descarga) y el filtrado por rango
 * se hace en el navegador, sin más peticiones al servidor.
 */
function kinoko_shortcode_graficos_reportes() {

	// 1. Consultar todos los reportes publicados.
	$reportes_query = new WP_Query([
		'post_type'      => 'kinoko_reportes',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'ASC',
		'fields'         => 'ids',
	]);

	$reportes = [];

	foreach ($reportes_query->posts as $reporte_id) {
		$operadora_id = (int) get_post_meta($reporte_id, '_kinoko_operadora_id', true);
		$ubicacion_id = (int) get_post_meta($reporte_id, '_kinoko_ubicacion_id', true);

		$servicios = get_the_terms($reporte_id, 'kinoko_reportes_servicios');
		$servicio  = ( ! is_wp_error( $servicios ) && ! empty( $servicios ) ) ? $servicios[0]->name : __( 'Sin servicio', 'kinoko' );

		$operadora = $operadora_id ? get_the_title( $operadora_id ) : '';
		$ubicacion = $ubicacion_id ? get_the_title( $ubicacion_id ) : '';
		$operadora = $operadora ? $operadora : __( 'Sin operadora', 'kinoko' );
		$ubicacion = $ubicacion ? $ubicacion : __( 'Sin ubicación', 'kinoko' );

		$reportes[] = [
			'ts'        => get_the_time( 'U', $reporte_id ),
			'operadora' => $operadora,
			'ubicacion' => $ubicacion,
			'servicio'  => $servicio,
		];
	}

	wp_reset_postdata();

	// 2. Pasar los datos al script del frontend.
	wp_enqueue_script( 'kinoko-graficos-reportes-js' );
	wp_localize_script( 'kinoko-graficos-reportes-js', 'kinokoStatsData', [
		'reportes' => $reportes,
	] );

	// 3. Render.
	ob_start();
	?>
	<div class="kinoko-stats-wrap">

		<!-- Evolución temporal -->
		<div class="kinoko-stat-card kinoko-evolucion">
			<div class="kinoko-stat-head">
				<h3>Evolución de reportes</h3>
				<select class="kinoko-range-select" aria-label="Rango de evolución">
					<option value="7">7 días</option>
					<option value="15">15 días</option>
					<option value="30" selected>30 días</option>
					<option value="365">1 año</option>
				</select>
			</div>
			<div class="kinoko-chart-box kinoko-chart-lg"><canvas></canvas></div>
		</div>

		<div class="kinoko-stats-grid">

			<!-- Operadoras -->
			<div class="kinoko-stat-card" data-dim="operadora">
				<div class="kinoko-stat-head">
					<h3>Operadoras</h3>
					<select class="kinoko-range-select" aria-label="Rango de operadoras">
						<option value="7">7 días</option>
						<option value="15">15 días</option>
						<option value="30" selected>30 días</option>
						<option value="365">1 año</option>
					</select>
				</div>
				<div class="kinoko-chart-box"><canvas></canvas></div>
				<ul class="kinoko-legend"></ul>
			</div>

			<!-- Ubicación -->
			<div class="kinoko-stat-card" data-dim="ubicacion">
				<div class="kinoko-stat-head">
					<h3>Ubicación</h3>
					<select class="kinoko-range-select" aria-label="Rango de ubicación">
						<option value="7">7 días</option>
						<option value="15">15 días</option>
						<option value="30" selected>30 días</option>
						<option value="365">1 año</option>
					</select>
				</div>
				<div class="kinoko-chart-box"><canvas></canvas></div>
				<ul class="kinoko-legend"></ul>
			</div>

			<!-- Servicio -->
			<div class="kinoko-stat-card" data-dim="servicio">
				<div class="kinoko-stat-head">
					<h3>Servicio</h3>
					<select class="kinoko-range-select" aria-label="Rango de servicio">
						<option value="7">7 días</option>
						<option value="15">15 días</option>
						<option value="30" selected>30 días</option>
						<option value="365">1 año</option>
					</select>
				</div>
				<div class="kinoko-chart-box"><canvas></canvas></div>
				<ul class="kinoko-legend"></ul>
			</div>

		</div>

	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'kinoko_estadisticas_reportes', 'kinoko_shortcode_graficos_reportes' );
