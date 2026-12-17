jQuery(document).ready(function($) {
	const $tabla = $('#kinoko-tabla-solicitudes-dt');

	if (!$tabla.length) {
		return;
	}

	const table = $tabla.DataTable({
		"language": {
			"sProcessing":     "Procesando...",
			"sLengthMenu":     "Registros por página _MENU_",
			"sZeroRecords":    "No se encontraron resultados",
			"sEmptyTable":     "Ningún dato disponible en esta tabla",
			"sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
			"sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
			"sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
			"sSearch":         "Buscar:",
			"sLoadingRecords": "Cargando...",
			"oPaginate": {
				"sFirst":    "Primero",
				"sLast":     "Último",
				"sNext":     "Siguiente",
				"sPrevious": "Anterior"
			}
		},
		"pageLength": 10,
		"order": [[0, "desc"]],
		"columnDefs": [
			{ "targets": [3, 4], "className": "kinoko-col-badge" },
			{ "orderable": false, "targets": [6] }
		]
	});

	// Filtrado por los dropdowns, acotado a esta tabla
	$('.kinoko-solicitudes-wrapper .kinoko-filter-select').on('change', function() {
		const colIdx = $(this).data('column');
		const val = $.fn.dataTable.util.escapeRegex($(this).val());

		table.column(colIdx)
			.search(val ? val : '', true, false)
			.draw();
	});
});
