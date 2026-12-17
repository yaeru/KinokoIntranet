<?php
/**
 * Plantilla Single para el CPT 'kinoko_solicitudes'.
 *
 * Las variables se declaran con el prefijo kinoko_ para cumplir la norma
 * WordPress.NamingConventions.PrefixAllGlobals.
 */

defined('ABSPATH') || exit;

get_header();

$kinoko_solicitud_id  = get_the_ID();
$kinoko_justificacion = get_post_meta($kinoko_solicitud_id, '_kinoko_solicitud_justificacion', true);
$kinoko_adjunto_id    = get_post_meta($kinoko_solicitud_id, '_kinoko_solicitud_adjunto_id', true);

$kinoko_primer_termino_single = function ($post_id, $taxonomy_slug) {
	$terms = get_the_terms($post_id, $taxonomy_slug);
	if (is_wp_error($terms) || empty($terms)) {
		return null;
	}
	return $terms[0];
};

$kinoko_tipo      = $kinoko_primer_termino_single($kinoko_solicitud_id, 'kinoko_solicitudes_tipos');
$kinoko_prioridad = $kinoko_primer_termino_single($kinoko_solicitud_id, 'kinoko_solicitudes_prioridades');
$kinoko_estado    = $kinoko_primer_termino_single($kinoko_solicitud_id, 'kinoko_solicitudes_estados');
$kinoko_autor     = get_userdata((int) get_post_field('post_author', $kinoko_solicitud_id));

$kinoko_adjunto_url = $kinoko_adjunto_id ? wp_get_attachment_url($kinoko_adjunto_id) : '';
?>

<div class="kinoko-single-reporte-container">
	<header class="kinoko-reporte-header">
		<h1>Solicitud #<?php echo esc_html($kinoko_solicitud_id); ?> - <?php echo esc_html(get_the_title()); ?></h1>
		<p class="kinoko-reporte-meta">
			<strong>Fecha del pedido:</strong> <?php echo esc_html(get_the_date('d/m/Y')); ?>
		</p>
	</header>

	<div class="kinoko-reporte-grid">
		<!-- Datos del pedido -->
		<div class="kinoko-reporte-card">
			<h3>Datos del Pedido</h3>
			<ul class="kinoko-reporte-list">
				<li><strong>Tipo:</strong> <?php echo esc_html($kinoko_tipo ? $kinoko_tipo->name : '—'); ?></li>
				<li>
					<strong>Prioridad:</strong>
					<?php if ($kinoko_prioridad) : ?>
						<span class="kinoko-badge <?php echo esc_attr(kinoko_badge_clase_prioridad($kinoko_prioridad->slug)); ?>"><?php echo esc_html($kinoko_prioridad->name); ?></span>
					<?php else : ?>
						—
					<?php endif; ?>
				</li>
				<li>
					<strong>Estado:</strong>
					<?php if ($kinoko_estado) : ?>
						<span class="kinoko-badge <?php echo esc_attr(kinoko_badge_clase_estado($kinoko_estado->slug)); ?>"><?php echo esc_html($kinoko_estado->name); ?></span>
					<?php else : ?>
						—
					<?php endif; ?>
				</li>
			</ul>
		</div>

		<!-- Solicitante -->
		<div class="kinoko-reporte-card">
			<h3>Solicitante</h3>
			<ul class="kinoko-reporte-list">
				<li><strong>Nombre:</strong> <?php echo esc_html($kinoko_autor ? $kinoko_autor->display_name : '—'); ?></li>
				<li><strong>Usuario:</strong> <?php echo esc_html($kinoko_autor ? $kinoko_autor->user_login : '—'); ?></li>
			</ul>
		</div>
	</div>

	<!-- Justificación -->
	<div class="kinoko-reporte-card kinoko-reporte-fullwidth">
		<h3>Justificación</h3>
		<div class="kinoko-reporte-contenido">
			<?php if (!empty($kinoko_justificacion)) : ?>
				<?php echo wp_kses_post(nl2br($kinoko_justificacion)); ?>
			<?php else : ?>
				<p><em>Sin justificación cargada.</em></p>
			<?php endif; ?>
		</div>
	</div>

	<!-- Adjunto -->
	<?php if ($kinoko_adjunto_url) : ?>
		<div class="kinoko-reporte-card kinoko-reporte-fullwidth">
			<h3>Archivo Adjunto</h3>
			<p>
				<a href="<?php echo esc_url($kinoko_adjunto_url); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary">
					Descargar / Ver Documento Adjunto
				</a>
			</p>
		</div>
	<?php endif; ?>

	<div class="kinoko-reporte-actions">
		<?php $kinoko_pagina_listado = get_page_by_path('solicitudes-de-compra'); ?>
		<?php if ($kinoko_pagina_listado) : ?>
			<a href="<?php echo esc_url(get_permalink($kinoko_pagina_listado)); ?>" class="button">&larr; Volver al listado</a>
		<?php else : ?>
			<a href="javascript:history.back()" class="button">&larr; Volver</a>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
