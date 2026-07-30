(function ($) {
	'use strict';

	const singleTermTaxonomies = [
		'servicio',
		'operadora',
		'equipo',
		'area',
		'pozo',
		'ubicacion'
	];

	$(document).ready(function () {

		singleTermTaxonomies.forEach(function (tax) {

			const box = $('#' + tax + 'div');

			if (!box.length) return;

			box.find('input[type="checkbox"]').each(function () {
				this.type = 'radio';
				this.name = 'tax_input[' + tax + '][]';
			});
		});
	});
})(jQuery);
