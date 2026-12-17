<?php
/**
 * Shortcode [kinoko_tabla_solicitudes]
 *
 * Listado front-end de solicitudes de compra, con filtros por tipo, prioridad
 * y estado. Usa DataTables igual que la tabla de reportes.
 */

defined('ABSPATH') || exit;

/**
 * Clase de color para la prioridad de una solicitud.
 *
 * @param string $slug
 * @return string
 */
function kinoko_badge_clase_prioridad($slug) {

	foreach (['alta', 'media', 'baja'] as $nivel) {
		if (strpos($slug, $nivel) === 0) {
			return 'kinoko-badge--' . $nivel;
		}
	}

	return 'kinoko-badge--neutro';
}

/**
 * Clase de color para el estado de una solicitud.
 *
 * @param string $slug
 * @return string
 */
function kinoko_badge_clase_estado($slug) {

	$mapa = [
		'pendiente'  => 'kinoko-badge--pendiente',
		'en-proceso' => 'kinoko-badge--proceso',
		'en-camino'  => 'kinoko-badge--camino',
		'completado' => 'kinoko-badge--completado',
	];

	return isset($mapa[$slug]) ? $mapa[$slug] : 'kinoko-badge--neutro';
}

/**
 * Devuelve el primer término de una taxonomía, o null.
 *
 * @param int    $post_id
 * @param string $taxonomia
 * @return WP_Term|null
 */
function kinoko_primer_termino($post_id, $taxonomia) {

	$terminos = wp_get_post_terms($post_id, $taxonomia);

	if (is_wp_error($terminos) || empty($terminos)) {
		return null;
	}

	return $terminos[0];
}

function kinoko_shortcode_tabla_solicitudes($atts) {

	$atts = shortcode_atts([
		'posts_per_page' => -1,
	], $atts, 'kinoko_tabla_solicitudes');

	$solicitudes = get_posts([
		'post_type'      => 'kinoko_solicitudes',
		'post_status'    => 'publish',
		'posts_per_page' => (int) $atts['posts_per_page'],
		'orderby'        => 'date',
		'order'          => 'DESC',
	]);

	if (empty($solicitudes)) {
		return '<p class="kinoko-sin-datos">Todavía no hay solicitudes de compra cargadas.</p>';
	}

	$filas        = [];
	$tipos        = [];
	$prioridades  = [];
	$estados      = [];

	foreach ($solicitudes as $solicitud) {

		$tipo       = kinoko_primer_termino($solicitud->ID, 'kinoko_solicitudes_tipos');
		$prioridad  = kinoko_primer_termino($solicitud->ID, 'kinoko_solicitudes_prioridades');
		$estado     = kinoko_primer_termino($solicitud->ID, 'kinoko_solicitudes_estados');
		$autor      = get_userdata($solicitud->post_author);

		$filas[] = [
			'fecha'       => get_the_date('Y-m-d', $solicitud),
			'fecha_print' => get_the_date('d/m/Y', $solicitud),
			'titulo'      => get_the_title($solicitud),
			'tipo'        => $tipo ? $tipo->name : '—',
			'prioridad'   => $prioridad ? $prioridad->name : '—',
			'prioridad_clase' => 'kinoko-badge ' . kinoko_badge_clase_prioridad($prioridad ? $prioridad->slug : ''),
			'estado'      => $estado ? $estado->name : '—',
			'estado_clase' => 'kinoko-badge ' . kinoko_badge_clase_estado($estado ? $estado->slug : ''),
			'solicitante' => $autor ? $autor->display_name : '—',
			'permalink'   => get_permalink($solicitud),
		];

		if ($tipo) {
			$tipos[$tipo->name] = $tipo->name;
		}
		if ($prioridad) {
			$prioridades[$prioridad->name] = $prioridad->name;
		}
		if ($estado) {
			$estados[$estado->name] = $estado->name;
		}
	}

	ksort($tipos);
	ksort($estados);

	ob_start();
	?>
	<div class="kinoko-solicitudes-wrapper">

		<?php if (kinoko_usuario_puede_solicitar()) : ?>
			<?php $kinoko_pagina_nueva = get_page_by_path('nueva-solicitud-de-compra'); ?>
			<?php if ($kinoko_pagina_nueva) : ?>
				<div class="kinoko-tabla-acciones">
					<a class="button button-primary" href="<?php echo esc_url(get_permalink($kinoko_pagina_nueva)); ?>">Nueva solicitud</a>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<div class="kinoko-filtros-grid">
			<div class="kinoko-filter-group">
				<label>Tipo</label>
				<select class="kinoko-filter-select" data-column="2">
					<option value="">Todos</option>
					<?php foreach ($tipos as $nombre) : ?>
						<option value="<?php echo esc_attr($nombre); ?>"><?php echo esc_html($nombre); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kinoko-filter-group">
				<label>Prioridad</label>
				<select class="kinoko-filter-select" data-column="3">
					<option value="">Todas</option>
					<?php foreach ($prioridades as $nombre) : ?>
						<option value="<?php echo esc_attr($nombre); ?>"><?php echo esc_html($nombre); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kinoko-filter-group">
				<label>Estado</label>
				<select class="kinoko-filter-select" data-column="4">
					<option value="">Todos</option>
					<?php foreach ($estados as $nombre) : ?>
						<option value="<?php echo esc_attr($nombre); ?>"><?php echo esc_html($nombre); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div class="kinoko-table-scroll">
		<table id="kinoko-tabla-solicitudes-dt" class="display widefat striped" style="width:100%">
			<thead>
				<tr>
					<th>Fecha</th>
					<th>Solicitud</th>
					<th>Tipo</th>
					<th>Prioridad</th>
					<th>Estado</th>
					<th>Solicitante</th>
					<th>Acciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($filas as $fila) : ?>
					<tr>
						<td data-order="<?php echo esc_attr($fila['fecha']); ?>">
							<strong><?php echo esc_html($fila['fecha_print']); ?></strong>
						</td>
						<td><strong><?php echo esc_html($fila['titulo']); ?></strong></td>
						<td><?php echo esc_html($fila['tipo']); ?></td>
						<td><span class="<?php echo esc_attr($fila['prioridad_clase']); ?>"><?php echo esc_html($fila['prioridad']); ?></span></td>
						<td><span class="<?php echo esc_attr($fila['estado_clase']); ?>"><?php echo esc_html($fila['estado']); ?></span></td>
						<td><?php echo esc_html($fila['solicitante']); ?></td>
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
add_shortcode('kinoko_tabla_solicitudes', 'kinoko_shortcode_tabla_solicitudes');
