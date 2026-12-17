jQuery(document).ready(function($) {
	const $form = $('#kinoko-nuevo-reporte-form');
	const $response = $('#kinoko-form-response');
	const $btnSubmit = $('#kinoko-btn-submit');
	const $spinner = $('.kinoko-spinner');
	
	const $selectOperadora = $('#operadora_id');
	const $selectEquipo = $('#equipo_id');

	if (!$form.length) {
		return;
	}

	// -------------------------------------------------------------
	// Filtrado en cascada: Equipos según Operadora seleccionada
	// -------------------------------------------------------------
	$selectOperadora.on('change', function() {
		const operadoraId = $(this).val();

		// Bloquear temporalmente el select de equipos e indicar carga
		$selectEquipo.prop('disabled', true).html('<option value="">Cargando equipos...</option>');

		$.ajax({
			url: kinoko_form_obj.ajax_url,
			type: 'POST',
			data: {
				action: 'kinoko_obtener_equipos',
				nonce: kinoko_form_obj.nonce_equipos,
				operadora_id: operadoraId
			},
			success: function(res) {
				if (res.success) {
					$selectEquipo.html(res.data.html).prop('disabled', false);
				} else {
					$selectEquipo.html('<option value="">-- Seleccionar --</option>').prop('disabled', false);
				}
			},
			error: function() {
				$selectEquipo.html('<option value="">-- Seleccionar --</option>').prop('disabled', false);
			}
		});
	});

	// -------------------------------------------------------------
	// Submit del Formulario vía AJAX
	// -------------------------------------------------------------
	$form.on('submit', function(e) {
		e.preventDefault();

		$response.hide().removeClass('alert-success alert-error');
		$btnSubmit.prop('disabled', true);
		$spinner.show();

		const formData = new FormData(this);
		formData.append('action', 'kinoko_guardar_reporte');
		formData.append('nonce', kinoko_form_obj.nonce_reporte);

		$.ajax({
			url: kinoko_form_obj.ajax_url,
			type: 'POST',
			data: formData,
			contentType: false,
			processData: false,
			success: function(res) {
				$btnSubmit.prop('disabled', false);
				$spinner.hide();

				if (res.success) {
					$response.addClass('alert-success').html(res.data.message).fadeIn();
					$form[0].reset();
					// Resetear dropdown de equipos
					$selectEquipo.html('<option value="">-- Seleccionar --</option>');

					if (res.data.redirect) {
						setTimeout(function() {
							window.location.href = res.data.redirect;
						}, 1500);
					}
				} else {
					$response.addClass('alert-error').html(res.data.message || 'Ocurrió un error inesperado.').fadeIn();
				}
			},
			error: function() {
				$btnSubmit.prop('disabled', false);
				$spinner.hide();
				$response.addClass('alert-error').html('Error de servidor al procesar la solicitud.').fadeIn();
			}
		});
	});
});