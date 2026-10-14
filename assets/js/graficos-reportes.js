/**
 * Kinoko — Estadísticas de Reportes
 * Renderiza tortas (Operadoras, Ubicación, Servicio) y un gráfico de evolución
 * temporal usando Chart.js. Los datos se cargan una sola vez y el filtrado por
 * rango (7, 15, 30 días / 1 año) se hace en el navegador.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var wrap = document.querySelector('.kinoko-stats-wrap');
		if (!wrap || typeof window.kinokoStatsData === 'undefined') {
			return;
		}

		var reportes = window.kinokoStatsData.reportes || [];

		var PALETTE = ['#4e79a7', '#f28e2b', '#e15759', '#76b7b2', '#59a14f', '#edc948', '#b07aa1', '#ff9da7', '#9c755f', '#bab0ac'];

		function colorAt(i) {
			return PALETTE[i % PALETTE.length];
		}

		function escapeHtml(str) {
			return String(str)
				.replace(/&/g, '&amp;')
				.replace(/</g, '&lt;')
				.replace(/>/g, '&gt;')
				.replace(/"/g, '&quot;');
		}

		function nowSeconds() {
			return Math.floor(Date.now() / 1000);
		}

		// ------------------------------------------------------------------
		// Gráficos de torta
		// ------------------------------------------------------------------
		var pieCharts = {};

		wrap.querySelectorAll('.kinoko-stat-card[data-dim]').forEach(function (card) {
			var dim = card.getAttribute('data-dim');
			var select = card.querySelector('.kinoko-range-select');
			var canvas = card.querySelector('canvas');
			var legend = card.querySelector('.kinoko-legend');

			function render() {
				var days = parseInt(select.value, 10);
				var from = nowSeconds() - days * 86400;

				var counts = {};
				reportes.forEach(function (r) {
					if (r.ts < from) {
						return;
					}
					var key = r[dim] || 'Sin datos';
					counts[key] = (counts[key] || 0) + 1;
				});

				var data = Object.keys(counts).map(function (k) {
					return { label: k, count: counts[k] };
				}).sort(function (a, b) {
					return b.count - a.count;
				});

				var total = data.reduce(function (s, d) {
					return s + d.count;
				}, 0);

				// Leyenda
				var html = '';
				if (data.length === 0) {
					html = '<li class="kinoko-legend-empty">Sin reportes en el período.</li>';
				} else {
					html = data.map(function (d, i) {
						var pct = total ? (d.count / total) * 100 : 0;
						return '<li>' +
							'<span class="kinoko-legend-dot" style="background:' + colorAt(i) + '"></span>' +
							'<span class="kinoko-legend-label">' + escapeHtml(d.label) + '</span>' +
							'<span class="kinoko-legend-count">' + d.count + '</span>' +
							'<span class="kinoko-legend-pct">' + pct.toFixed(1).replace('.', ',') + '%</span>' +
							'</li>';
					}).join('');
				}
				legend.innerHTML = html;

				// Torta
				if (pieCharts[dim]) {
					pieCharts[dim].destroy();
				}
				pieCharts[dim] = new Chart(canvas.getContext('2d'), {
					type: 'pie',
					data: {
						labels: data.map(function (d) {
							return d.label;
						}),
						datasets: [{
							data: data.map(function (d) {
								return d.count;
							}),
							backgroundColor: data.map(function (_, i) {
								return colorAt(i);
							}),
							borderColor: '#ffffff',
							borderWidth: 2
						}]
					},
					options: {
						responsive: true,
						maintainAspectRatio: false,
						plugins: {
							legend: { display: false },
							tooltip: {
								callbacks: {
									label: function (ctx) {
										var pct = total ? ((ctx.parsed / total) * 100).toFixed(1).replace('.', ',') : 0;
										return ' ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
									}
								}
							}
						}
					}
				});
			}

			select.addEventListener('change', render);
			render();
		});

		// ------------------------------------------------------------------
		// Gráfico de evolución temporal
		// ------------------------------------------------------------------
		var evoCard = wrap.querySelector('.kinoko-stat-card.kinoko-evolucion');
		if (evoCard) {
			var evoSelect = evoCard.querySelector('.kinoko-range-select');
			var evoCanvas = evoCard.querySelector('canvas');
			var evoChart = null;

			function renderEvo() {
				var days = parseInt(evoSelect.value, 10);
				var from = nowSeconds() - days * 86400;

				var counts = {};
				reportes.forEach(function (r) {
					if (r.ts < from) {
						return;
					}
					var d = new Date(r.ts * 1000);
					var pad = function (n) { return String(n).padStart(2, '0'); };
					var key = days <= 30
						? d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate())
						: d.getFullYear() + '-' + pad(d.getMonth() + 1);
					counts[key] = (counts[key] || 0) + 1;
				});

				var labels = Object.keys(counts).sort();
				var values = labels.map(function (k) {
					return counts[k];
				});

				if (evoChart) {
					evoChart.destroy();
				}
				evoChart = new Chart(evoCanvas.getContext('2d'), {
					type: 'bar',
					data: {
						labels: labels,
						datasets: [{
							label: 'Reportes',
							data: values,
							backgroundColor: '#4e79a7',
							borderRadius: 3
						}]
					},
					options: {
						responsive: true,
						maintainAspectRatio: false,
						plugins: {
							legend: { display: false }
						},
						scales: {
							y: {
								beginAtZero: true,
								ticks: { precision: 0 }
							}
						}
					}
				});
			}

			evoSelect.addEventListener('change', renderEvo);
			renderEvo();
		}
	});
})();
