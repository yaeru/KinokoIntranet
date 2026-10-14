jQuery(document).ready(function($) {
	const $tabla = $('#kinoko-tabla-reportes-dt');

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
		"pageLength": 25,
		"order": [[0, "desc"]], // Orden cronológico descendente por la columna de fecha
		"columnDefs": [
    { "orderable": false, "targets": [8] } // Desactivar orden en columna Acciones
]
	});

	// Filtrado dinámico por los dropdowns superiores
	$('.kinoko-filter-select').on('change', function() {
		const colIdx = $(this).data('column');
		const val = $.fn.dataTable.util.escapeRegex($(this).val());

		table.column(colIdx)
			.search(val ? val : '', true, false)
			.draw();
	});
});