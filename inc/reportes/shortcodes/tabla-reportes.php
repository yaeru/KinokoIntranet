<?php

defined('ABSPATH') || exit;

function kinoko_shortcode_tabla_reportes($atts) {

	$atts = shortcode_atts([
		'posts_per_page' => -1,
	], $atts, 'kinoko_tabla_reportes');

	$query_args = [
		'post_type'      => 'kinoko_reportes',
		'posts_per_page' => intval($atts['posts_per_page']),
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	];

	$reportes_query = new WP_Query($query_args);

	if (!$reportes_query->have_posts()) {
		return '<p class="kinoko-no-data">No hay reportes registrados actualmente.</p>';
	}

	$get_taxonomy_terms_list = function($post_id, $taxonomy_slug) {
		$terms = get_the_terms($post_id, $taxonomy_slug);
		if (is_wp_error($terms) || empty($terms)) {
			return '—';
		}
		return implode(', ', wp_list_pluck($terms, 'name'));
	};

	$filtros_data = [
		'operadoras' => [],
		'equipos'    => [],
		'areas'      => [],
		'pozos'      => [],
		'estados'    => [],
		'servicios'  => [],
	];

	$filas = [];
	while ($reportes_query->have_posts()) {
		$reportes_query->the_post();
		$reporte_id = get_the_ID();

		$operadora_id = get_post_meta($reporte_id, '_kinoko_operadora_id', true);
		$equipo_id    = get_post_meta($reporte_id, '_kinoko_equipo_id', true);
		$ubicacion_id = get_post_meta($reporte_id, '_kinoko_ubicacion_id', true);

		$operadora = $operadora_id ? get_the_title($operadora_id) : '—';
		$equipo    = $equipo_id ? get_the_title($equipo_id) : '—';
		$ubicacion = $ubicacion_id ? get_the_title($ubicacion_id) : '—';
		$area      = $get_taxonomy_terms_list($reporte_id, 'kinoko_reportes_areas');
		$pozo      = $get_taxonomy_terms_list($reporte_id, 'kinoko_reportes_pozos');
		$estado    = $get_taxonomy_terms_list($reporte_id, 'kinoko_reportes_estados');
		$servicio  = $get_taxonomy_terms_list($reporte_id, 'kinoko_reportes_servicios');

		if ($operadora !== '—') $filtros_data['operadoras'][$operadora] = $operadora;
		if ($equipo !== '—')    $filtros_data['equipos'][$equipo]       = $equipo;
		if ($area !== '—')      $filtros_data['areas'][$area]           = $area;
		if ($pozo !== '—')      $filtros_data['pozos'][$pozo]           = $pozo;
		if ($estado !== '—')    $filtros_data['estados'][$estado]       = $estado;
		if ($servicio !== '—')  $filtros_data['servicios'][$servicio]   = $servicio;

		$filas[] = [
			'permalink'   => get_permalink($reporte_id),
			'fecha'       => get_the_date('Y/m/d H:i'),
			'fecha_print' => get_the_date('d/m/Y H:i'),
			'operadora'   => $operadora,
			'equipo'      => $equipo,
			'ubicacion'   => $ubicacion,
			'area'        => $area,
			'pozo'        => $pozo,
			'estado'      => $estado,
			'servicio'    => $servicio,
		];
	}
	wp_reset_postdata();

	ob_start();
	?>
	<div class="kinoko-reportes-wrapper">

		<?php if (kinoko_usuario_puede_reportar()) : ?>
			<?php $kinoko_pagina_nueva = get_page_by_path('nuevo-reporte-de-equipo'); ?>
			<?php if ($kinoko_pagina_nueva) : ?>
				<div class="kinoko-tabla-acciones">
					<a class="button button-primary" href="<?php echo esc_url(get_permalink($kinoko_pagina_nueva)); ?>">Nuevo reporte</a>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<!-- Panel de Filtros Superiores -->
		<div class="kinoko-filtros-grid kinoko-stat-card">
			<div class="kinoko-filter-group">
				<label>Operadora</label>
				<select class="kinoko-filter-select" data-column="1">
					<option value="">Todas</option>
					<?php foreach ($filtros_data['operadoras'] as $op) : ?>
						<option value="<?php echo esc_attr($op); ?>"><?php echo esc_html($op); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kinoko-filter-group">
				<label>Equipo</label>
				<select class="kinoko-filter-select" data-column="2">
					<option value="">Todos</option>
					<?php foreach ($filtros_data['equipos'] as $eq) : ?>
						<option value="<?php echo esc_attr($eq); ?>"><?php echo esc_html($eq); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kinoko-filter-group">
				<label>Área</label>
				<select class="kinoko-filter-select" data-column="4">
					<option value="">Todas</option>
					<?php foreach ($filtros_data['areas'] as $ar) : ?>
						<option value="<?php echo esc_attr($ar); ?>"><?php echo esc_html($ar); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kinoko-filter-group">
				<label>Pozo</label>
				<select class="kinoko-filter-select" data-column="5">
					<option value="">Todos</option>
					<?php foreach ($filtros_data['pozos'] as $pz) : ?>
						<option value="<?php echo esc_attr($pz); ?>"><?php echo esc_html($pz); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kinoko-filter-group">
				<label>Estado</label>
				<select class="kinoko-filter-select" data-column="6">
					<option value="">Todos</option>
					<?php foreach ($filtros_data['estados'] as $es) : ?>
						<option value="<?php echo esc_attr($es); ?>"><?php echo esc_html($es); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kinoko-filter-group">
				<label>Servicio</label>
				<select class="kinoko-filter-select" data-column="7">
					<option value="">Todos</option>
					<?php foreach ($filtros_data['servicios'] as $sv) : ?>
						<option value="<?php echo esc_attr($sv); ?>"><?php echo esc_html($sv); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<!-- Tabla Principal -->
		<div class="kinoko-table-scroll">
		<table id="kinoko-tabla-reportes-dt" class="display widefat striped" style="width:100%">
			<thead>
				<tr>
					<th>Fecha</th>
					<th>Operadora</th>
					<th>Equipo</th>
					<th>Ubicación</th>
					<th>Área</th>
					<th>Pozo</th>
					<th>Estado</th>
					<th>Servicios</th>
					<th>Acciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($filas as $fila) : ?>
					<tr>
						<td data-order="<?php echo esc_attr($fila['fecha']); ?>">
							<strong><?php echo esc_html($fila['fecha_print']); ?></strong>
						</td>
						<td><?php echo esc_html($fila['operadora']); ?></td>
						<td><?php echo esc_html($fila['equipo']); ?></td>
						<td><?php echo esc_html($fila['ubicacion']); ?></td>
						<td><?php echo esc_html($fila['area']); ?></td>
						<td><?php echo esc_html($fila['pozo']); ?></td>
						<td><?php echo esc_html($fila['estado']); ?></td>
						<td><?php echo esc_html($fila['servicio']); ?></td>
						<td>
							<a href="<?php echo esc_url($fila['permalink']); ?>" class="button button-small button-primary">
								Ver
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		</div><!-- /.kinoko-table-scroll -->
	</div>
	<?php

	return ob_get_clean();
}
add_shortcode('kinoko_tabla_reportes', 'kinoko_shortcode_tabla_reportes');