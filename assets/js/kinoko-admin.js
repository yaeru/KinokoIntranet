document.addEventListener('DOMContentLoaded', function() {
	const selectOperadora = document.getElementById('kinoko_operadora_id');
	const selectEquipo = document.getElementById('kinoko_equipo_id');

	if (!selectOperadora || !selectEquipo) return;

	selectOperadora.addEventListener('change', function() {
		const operadoraId = this.value;

		selectEquipo.innerHTML = '<option value="">Cargando equipos...</option>';
		selectEquipo.disabled = true;

		if (!operadoraId) {
			selectEquipo.innerHTML = '<option value="">-- Primero elija Operadora --</option>';
			return;
		}

		const formData = new FormData();
		formData.append('action', 'kinoko_get_equipos_by_operadora');
		formData.append('operadora_id', operadoraId);
		// kinokoData proviene de wp_localize_script
		formData.append('security', kinokoData.nonce);

		fetch(kinokoData.ajaxurl, {
			method: 'POST',
			body: formData
		})
		.then(response => response.json())
		.then(res => {
			if (res.success && res.data.length > 0) {
				selectEquipo.innerHTML = '<option value="">-- Seleccionar Equipo --</option>';
				res.data.forEach(equipo => {
					const option = document.createElement('option');
					option.value = equipo.id;
					option.textContent = equipo.title;
					selectEquipo.appendChild(option);
				});
				selectEquipo.disabled = false;
			} else {
				selectEquipo.innerHTML = '<option value="">No hay equipos para esta operadora</option>';
			}
		})
		.catch(err => {
			console.error('Error AJAX:', err);
			selectEquipo.innerHTML = '<option value="">Error al cargar equipos</option>';
		});
	});
});


// Manejador del Media Frame para Adjuntos en Reportes
document.addEventListener('DOMContentLoaded', function() {
	const btnUpload = document.getElementById('kinoko_upload_adjunto_btn');
	const btnRemove = document.getElementById('kinoko_remove_adjunto_btn');
	const inputId   = document.getElementById('kinoko_adjunto_id');
	const preview   = document.getElementById('kinoko_adjunto_preview');

	if (!btnUpload) return;

	let mediaFrame;

	btnUpload.addEventListener('click', function(e) {
		e.preventDefault();

		if (mediaFrame) {
			mediaFrame.open();
			return;
		}

		mediaFrame = wp.media({
			title: 'Seleccionar o subir adjunto para el reporte',
			button: { text: 'Usar este archivo' },
			multiple: false
		});

		mediaFrame.on('select', function() {
			const attachment = mediaFrame.state().get('selection').first().toJSON();
			inputId.value = attachment.id;
			preview.innerHTML = '<strong>Archivo seleccionado:</strong> <a href="' + attachment.url + '" target="_blank">' + (attachment.filename || attachment.title) + '</a>';
			btnRemove.style.display = 'inline-block';
		});

		mediaFrame.open();
	});

	if (btnRemove) {
		btnRemove.addEventListener('click', function(e) {
			e.preventDefault();
			inputId.value = '';
			preview.innerHTML = '';
			this.style.display = 'none';
		});
	}
});