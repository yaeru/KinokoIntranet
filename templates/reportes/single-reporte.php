<?php
/**
 * Plantilla Single para el CPT 'kinoko_reportes'.
 *
 * Las variables del template se declaran con el prefijo kinoko_ para cumplir
 * la norma WordPress.NamingConventions.PrefixAllGlobals.
 */

defined('ABSPATH') || exit;

get_header();

$kinoko_reporte_id   = get_the_ID();
$kinoko_operadora_id = get_post_meta( $kinoko_reporte_id, '_kinoko_operadora_id', true );
$kinoko_equipo_id    = get_post_meta( $kinoko_reporte_id, '_kinoko_equipo_id', true );
$kinoko_ubicacion_id = get_post_meta( $kinoko_reporte_id, '_kinoko_ubicacion_id', true );
$kinoko_descripcion  = get_post_meta( $kinoko_reporte_id, '_kinoko_reporte_descripcion', true );
$kinoko_adjunto_id   = get_post_meta( $kinoko_reporte_id, '_kinoko_reporte_adjunto_id', true );

$kinoko_get_taxonomy_terms_list = function ( $post_id, $taxonomy_slug ) {
	$terms = get_the_terms( $post_id, $taxonomy_slug );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '—';
	}
	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
};

$kinoko_operadora = $kinoko_operadora_id ? get_the_title( $kinoko_operadora_id ) : '—';
$kinoko_equipo    = $kinoko_equipo_id ? get_the_title( $kinoko_equipo_id ) : '—';
$kinoko_ubicacion = $kinoko_ubicacion_id ? get_the_title( $kinoko_ubicacion_id ) : '—';
$kinoko_area      = $kinoko_get_taxonomy_terms_list( $kinoko_reporte_id, 'kinoko_reportes_areas' );
$kinoko_pozo      = $kinoko_get_taxonomy_terms_list( $kinoko_reporte_id, 'kinoko_reportes_pozos' );
$kinoko_estado    = $kinoko_get_taxonomy_terms_list( $kinoko_reporte_id, 'kinoko_reportes_estados' );
$kinoko_servicio  = $kinoko_get_taxonomy_terms_list( $kinoko_reporte_id, 'kinoko_reportes_servicios' );
?>

<div class="kinoko-single-reporte-container">
	<header class="kinoko-reporte-header">
		<h1>Reporte #<?php echo esc_html( $kinoko_reporte_id ); ?> - <?php echo esc_html( get_the_title() ); ?></h1>
		<p class="kinoko-reporte-meta">
			<strong>Fecha de Registro:</strong> <?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?> hs
		</p>
	</header>

	<div class="kinoko-reporte-grid">
		<!-- Datos Generales -->
		<div class="kinoko-reporte-card">
			<h3>Información General</h3>
			<ul class="kinoko-reporte-list">
				<li><strong>Operadora:</strong> <?php echo esc_html( $kinoko_operadora ); ?></li>
				<li><strong>Equipo:</strong> <?php echo esc_html( $kinoko_equipo ); ?></li>
				<li><strong>Ubicación:</strong> <?php echo esc_html( $kinoko_ubicacion ); ?></li>
			</ul>
		</div>

		<!-- Clasificación y Taxonomías -->
		<div class="kinoko-reporte-card">
			<h3>Clasificación</h3>
			<ul class="kinoko-reporte-list">
				<li><strong>Área:</strong> <?php echo esc_html( $kinoko_area ); ?></li>
				<li><strong>Pozo:</strong> <?php echo esc_html( $kinoko_pozo ); ?></li>
				<li><strong>Estado:</strong> <?php echo esc_html( $kinoko_estado ); ?></li>
				<li><strong>Servicio:</strong> <?php echo esc_html( $kinoko_servicio ); ?></li>
			</ul>
		</div>
	</div>

	<!-- Descripción Detallada -->
	<div class="kinoko-reporte-card kinoko-reporte-fullwidth">
		<h3>Descripción Completa</h3>
		<div class="kinoko-reporte-contenido">
			<?php if ( ! empty( $kinoko_descripcion ) ) : ?>
				<?php echo wp_kses_post( nl2br( $kinoko_descripcion ) ); ?>
			<?php else : ?>
				<p><em>Sin descripción detallada disponible.</em></p>
			<?php endif; ?>
		</div>
	</div>

	<!-- Documento Adjunto -->
	<?php if ( $kinoko_adjunto_id ) : ?>
		<?php $kinoko_adjunto_url = wp_get_attachment_url( $kinoko_adjunto_id ); ?>
		<div class="kinoko-reporte-card kinoko-reporte-fullwidth">
			<h3>Archivo Adjunto</h3>
			<p>
				<a href="<?php echo esc_url( $kinoko_adjunto_url ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary">
					Descargar / Ver Documento Adjunto
				</a>
			</p>
		</div>
	<?php endif; ?>

	<div class="kinoko-reporte-actions">
		<a href="javascript:history.back()" class="button">&larr; Volver a la lista</a>
	</div>
</div>

<?php
get_footer();
