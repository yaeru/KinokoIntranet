jQuery(document).ready(function($) {
	const $form = $('#kinoko-nueva-solicitud-form');
	const $response = $('#kinoko-solicitud-response');
	const $btnSubmit = $('#kinoko-btn-solicitud');
	const $spinner = $form.find('.kinoko-spinner');

	if (!$form.length) {
		return;
	}

	$form.on('submit', function(e) {
		e.preventDefault();

		$response.hide().removeClass('alert-success alert-error');
		$btnSubmit.prop('disabled', true);
		$spinner.show();

		const formData = new FormData(this);
		formData.append('action', 'kinoko_guardar_solicitud');
		formData.append('nonce', kinoko_solicitud_obj.nonce_solicitud);

		$.ajax({
			url: kinoko_solicitud_obj.ajax_url,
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
