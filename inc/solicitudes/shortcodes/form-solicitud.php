<?php
/**
 * Shortcode [kinoko_formulario_solicitud]
 *
 * Formulario front-end para cargar una solicitud de compra. Mismo patrón que el
 * formulario de reportes: capacidad propia, nonce y envío por AJAX.
 */

defined('ABSPATH') || exit;

function kinoko_shortcode_formulario_solicitud() {

	// Sin permiso: no se renderiza el formulario ni se imprimen nonces.
	if (!kinoko_usuario_puede_solicitar()) {

		$mensaje = is_user_logged_in()
			? 'Tu usuario no tiene permiso para cargar solicitudes. Pedile acceso a un administrador.'
			: 'Iniciá sesión para cargar una solicitud de compra.';

		$salida = '<div class="kinoko-form-container"><div class="kinoko-form-alert alert-error">' . esc_html($mensaje);

		if (!is_user_logged_in()) {
			$salida .= ' <a href="' . esc_url(kinoko_url_login()) . '">Iniciar sesión</a>';
		}

		$salida .= '</div>';

		return $salida . '</div>';
	}

	ob_start();
	?>
	<div class="kinoko-form-container">
		<form id="kinoko-nueva-solicitud-form" enctype="multipart/form-data">

			<div class="kinoko-form-header">
				<h3>Nueva Solicitud de Compra</h3>
			</div>

			<div id="kinoko-solicitud-response" class="kinoko-form-alert" style="display: none;"></div>

			<div class="kinoko-form-grid">
				<!-- Título -->
				<div class="kinoko-form-field kinoko-full-width">
					<label for="solicitud_titulo">Qué se necesita <span class="required">*</span></label>
					<input type="text" id="solicitud_titulo" name="solicitud_titulo" required placeholder="Ej: Kit de sellos para unidad de workover WO-4">
				</div>

				<!-- Tipo (Taxonomía) -->
				<div class="kinoko-form-field">
					<label for="tax_tipo">Tipo <span class="required">*</span></label>
					<select id="tax_tipo" name="tax_tipo" required>
						<option value="">-- Seleccionar --</option>
						<?php kinoko_render_taxonomy_options('kinoko_solicitudes_tipos'); ?>
					</select>
				</div>

				<!-- Prioridad (Taxonomía) -->
				<div class="kinoko-form-field">
					<label for="tax_prioridad">Prioridad <span class="required">*</span></label>
					<select id="tax_prioridad" name="tax_prioridad" required>
						<option value="">-- Seleccionar --</option>
						<?php kinoko_render_taxonomy_options('kinoko_solicitudes_prioridades'); ?>
					</select>
				</div>

				<!-- Adjunto -->
				<div class="kinoko-form-field">
					<label for="solicitud_adjunto">Adjunto (PDF, DOCX, ZIP, JPG)</label>
					<input type="file" id="solicitud_adjunto" name="solicitud_adjunto" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png">
				</div>

				<!-- Justificación -->
				<div class="kinoko-form-field kinoko-full-width">
					<label for="solicitud_justificacion">Justificación</label>
					<textarea id="solicitud_justificacion" name="solicitud_justificacion" rows="5" placeholder="Para qué se necesita, equipo o pozo al que se destina, urgencia..."></textarea>
				</div>
			</div>

			<div class="kinoko-form-submit">
				<button type="submit" id="kinoko-btn-solicitud" class="button button-primary">Enviar Solicitud</button>
				<span class="kinoko-spinner" style="display:none;"> Enviando...</span>
			</div>

		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('kinoko_formulario_solicitud', 'kinoko_shortcode_formulario_solicitud');
