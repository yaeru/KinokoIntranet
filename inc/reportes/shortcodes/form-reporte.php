<?php

defined('ABSPATH') || exit;

/**
 * Shortcode: [kinoko_formulario_reporte]
 */
function kinoko_shortcode_formulario_reporte() {
	//kinoko_form_reporte_enqueue_assets();

	// Helper para obtener opciones de CPTs
	$get_cpt_options = function($post_type) {
		$posts = get_posts([
			'post_type'      => $post_type,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
		]);
		$options = '';
		foreach ($posts as $p) {
			$options .= sprintf('<option value="%d">%s</option>', esc_attr($p->ID), esc_html($p->post_title));
		}
		return $options;
	};

	// Helper para obtener opciones de Taxonomías
	$get_taxonomy_options = function($taxonomy) {
		$terms = get_terms([
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
		]);
		$options = '';
		if (!is_wp_error($terms) && !empty($terms)) {
			foreach ($terms as $term) {
				$options .= sprintf('<option value="%d">%s</option>', esc_attr($term->term_id), esc_html($term->name));
			}
		}
		return $options;
	};

	ob_start();
	?>
	<div class="kinoko-form-container">
		<form id="kinoko-nuevo-reporte-form" enctype="multipart/form-data">
			
			<div class="kinoko-form-header">
				<h3>Crear Nuevo Reporte</h3>
			</div>

			<!-- Mensajes de Feedback -->
			<div id="kinoko-form-response" class="kinoko-form-alert" style="display: none;"></div>

			<div class="kinoko-form-grid">
				<!-- Título -->
				<div class="kinoko-form-field kinoko-full-width">
					<label for="reporte_titulo">Título del Reporte <span class="required">*</span></label>
					<input type="text" id="reporte_titulo" name="reporte_titulo" required placeholder="Ej: Inspección Técnica de Pozo X">
				</div>

				<!-- Operadora (CPT) -->
				<div class="kinoko-form-field">
					<label for="operadora_id">Operadora <span class="required">*</span></label>
					<select id="operadora_id" name="operadora_id" required>
						<option value="">-- Seleccionar --</option>
						<?php echo $get_cpt_options('kinoko_operadoras'); ?>
					</select>
				</div>

				<!-- Equipo (CPT) -->
				<div class="kinoko-form-field">
					<label for="equipo_id">Equipo <span class="required">*</span></label>
					<select id="equipo_id" name="equipo_id" required>
						<option value="">-- Seleccionar --</option>
						<?php echo $get_cpt_options('kinoko_equipos'); ?>
					</select>
				</div>

				<!-- Ubicación (CPT) -->
				<div class="kinoko-form-field">
					<label for="ubicacion_id">Ubicación</label>
					<select id="ubicacion_id" name="ubicacion_id">
						<option value="">-- Seleccionar --</option>
						<?php echo $get_cpt_options('kinoko_ubicaciones'); ?>
					</select>
				</div>

				<!-- Área (Taxonomía) -->
				<div class="kinoko-form-field">
					<label for="tax_area">Área</label>
					<select id="tax_area" name="tax_area">
						<option value="">-- Seleccionar --</option>
						<?php echo $get_taxonomy_options('kinoko_reportes_areas'); ?>
					</select>
				</div>

				<!-- Pozo (Taxonomía) -->
				<div class="kinoko-form-field">
					<label for="tax_pozo">Pozo</label>
					<select id="tax_pozo" name="tax_pozo">
						<option value="">-- Seleccionar --</option>
						<?php echo $get_taxonomy_options('kinoko_reportes_pozos'); ?>
					</select>
				</div>

				<!-- Estado (Taxonomía) -->
				<div class="kinoko-form-field">
					<label for="tax_estado">Estado</label>
					<select id="tax_estado" name="tax_estado">
						<option value="">-- Seleccionar --</option>
						<?php echo $get_taxonomy_options('kinoko_reportes_estados'); ?>
					</select>
				</div>

				<!-- Servicio (Taxonomía) -->
				<div class="kinoko-form-field">
					<label for="tax_servicio">Servicio</label>
					<select id="tax_servicio" name="tax_servicio">
						<option value="">-- Seleccionar --</option>
						<?php echo $get_taxonomy_options('kinoko_reportes_servicios'); ?>
					</select>
				</div>

				<!-- Adjunto -->
				<div class="kinoko-form-field">
					<label for="reporte_adjunto">Documento Adjunto (PDF, DOCX, ZIP, JPG)</label>
					<input type="file" id="reporte_adjunto" name="reporte_adjunto" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png">
				</div>

				<!-- Descripción -->
				<div class="kinoko-form-field kinoko-full-width">
					<label for="reporte_descripcion">Descripción Detallada</label>
					<textarea id="reporte_descripcion" name="reporte_descripcion" rows="5" placeholder="Detalles de la operación o novedades..."></textarea>
				</div>
			</div>

			<div class="kinoko-form-submit">
				<button type="submit" id="kinoko-btn-submit" class="button button-primary">Guardar Reporte</button>
				<span class="kinoko-spinner" style="display:none;"> Guardando...</span>
			</div>

		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('kinoko_formulario_reporte', 'kinoko_shortcode_formulario_reporte');