/* =========================================================================
   Patch Note Tracker — grafik Analytics (Chart.js via CDN).
   Warna dibaca dari CSS variables sehingga ikut berganti saat mode
   terang/gelap diubah. Semua angka berasal dari data database.
   ========================================================================= */
(function () {
  'use strict';

  var data = window.PNT_ANALYTICS;

  if (!data) {
    return;
  }

  var chartIds = ['chart-category', 'chart-notes', 'chart-category-game', 'chart-activity'];

  function showChartError() {
    chartIds.forEach(function (id) {
      var canvas = document.getElementById(id);

      if (!canvas) {
        return;
      }

      var wrap = canvas.closest('.chart-wrap');
      if (!wrap) {
        return;
      }

      var message = document.createElement('div');
      message.className = 'chart-empty';
      message.textContent = 'Grafik tidak dapat dimuat. Periksa koneksi internet lalu muat ulang halaman.';
      wrap.replaceWith(message);
    });
  }

  if (typeof window.Chart === 'undefined') {
    showChartError();
    return;
  }

  var Chart = window.Chart;
  Chart.defaults.font.family = "'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif";
  Chart.defaults.font.size = 11.5;
  Chart.defaults.animation.duration = 200;

  function readColors() {
    var styles = getComputedStyle(document.documentElement);

    function read(name) {
      return styles.getPropertyValue(name).trim();
    }

    return {
      text: read('--text'),
      muted: read('--muted'),
      border: read('--border'),
      card: read('--card'),
      accent: read('--accent'),
      categories: {
        buff: read('--buff'),
        nerf: read('--nerf'),
        fix: read('--fix'),
        fitur_baru: read('--fitur-baru'),
      },
    };
  }

  function withAlpha(color, alpha) {
    var hex = String(color || '').replace('#', '');

    if (hex.length === 3) {
      hex = hex.split('').map(function (part) {
        return part + part;
      }).join('');
    }

    if (!/^[0-9a-f]{6}$/i.test(hex)) {
      return color;
    }

    var number = parseInt(hex, 16);
    var red = (number >> 16) & 255;
    var green = (number >> 8) & 255;
    var blue = number & 255;

    return 'rgba(' + red + ', ' + green + ', ' + blue + ', ' + alpha + ')';
  }

  function legendOptions(colors, display) {
    return {
      display: display !== false,
      position: 'bottom',
      labels: {
        color: colors.text,
        usePointStyle: true,
        pointStyle: 'rectRounded',
        boxWidth: 10,
        boxHeight: 10,
        padding: 14,
      },
    };
  }

  function tooltipOptions(colors, labelCallback) {
    var options = {
      backgroundColor: colors.card,
      titleColor: colors.text,
      bodyColor: colors.text,
      borderColor: colors.border,
      borderWidth: 1,
      cornerRadius: 6,
      padding: 10,
      displayColors: true,
    };

    if (labelCallback) {
      options.callbacks = { label: labelCallback };
    }

    return options;
  }

  function axis(colors, extra) {
    return Object.assign({
      grid: { display: false },
      border: { color: colors.border },
      ticks: { color: colors.muted },
    }, extra || {});
  }

  var builders = {
    'chart-category': function (colors) {
      var total = data.byCategory.values.reduce(function (sum, value) {
        return sum + value;
      }, 0);

      return {
        type: 'doughnut',
        data: {
          labels: data.byCategory.labels,
          datasets: [{
            data: data.byCategory.values,
            backgroundColor: data.byCategory.keys.map(function (key) {
              return colors.categories[key];
            }),
            borderColor: colors.card,
            borderWidth: 2,
            hoverOffset: 4,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '58%',
          plugins: {
            legend: legendOptions(colors),
            tooltip: tooltipOptions(colors, function (context) {
              var value = context.parsed || 0;
              var percent = total > 0 ? Math.round((value / total) * 100) : 0;
              return ' ' + context.label + ': ' + value + ' perubahan (' + percent + '%)';
            }),
          },
        },
      };
    },

    'chart-notes': function (colors) {
      return {
        type: 'bar',
        data: {
          labels: data.notesByGame.labels,
          datasets: [{
            label: 'Jumlah patch note',
            data: data.notesByGame.values,
            backgroundColor: colors.accent,
            hoverBackgroundColor: colors.accent,
            borderRadius: 4,
            borderSkipped: false,
            maxBarThickness: 44,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: legendOptions(colors, false),
            tooltip: tooltipOptions(colors, function (context) {
              return ' ' + context.label + ': ' + context.parsed.y + ' patch note';
            }),
          },
          scales: {
            x: axis(colors),
            y: axis(colors, {
              beginAtZero: true,
              grid: { color: withAlpha(colors.border, 0.7) },
              border: { display: false },
              ticks: { color: colors.muted, precision: 0 },
            }),
          },
        },
      };
    },

    'chart-category-game': function (colors) {
      return {
        type: 'bar',
        data: {
          labels: data.categoryByGame.labels,
          datasets: data.categoryByGame.series.map(function (item) {
            return {
              label: item.label,
              data: item.values,
              backgroundColor: colors.categories[item.key],
              hoverBackgroundColor: colors.categories[item.key],
              borderRadius: 3,
              borderSkipped: false,
              maxBarThickness: 46,
            };
          }),
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: legendOptions(colors),
            tooltip: tooltipOptions(colors, function (context) {
              return ' ' + context.dataset.label + ': ' + context.parsed.y + ' perubahan';
            }),
          },
          scales: {
            x: axis(colors, { stacked: true }),
            y: axis(colors, {
              stacked: true,
              beginAtZero: true,
              grid: { color: withAlpha(colors.border, 0.7) },
              border: { display: false },
              ticks: { color: colors.muted, precision: 0 },
            }),
          },
        },
      };
    },

    'chart-activity': function (colors) {
      return {
        type: 'line',
        data: {
          labels: data.activity.labels,
          datasets: [{
            label: 'Jumlah patch note',
            data: data.activity.values,
            borderColor: colors.accent,
            backgroundColor: withAlpha(colors.accent, 0.12),
            pointBackgroundColor: colors.accent,
            pointBorderColor: colors.card,
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            borderWidth: 2,
            tension: 0.25,
            fill: true,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: legendOptions(colors, false),
            tooltip: tooltipOptions(colors, function (context) {
              return ' ' + context.label + ': ' + context.parsed.y + ' patch note';
            }),
          },
          scales: {
            x: axis(colors),
            y: axis(colors, {
              beginAtZero: true,
              grid: { color: withAlpha(colors.border, 0.7) },
              border: { display: false },
              ticks: { color: colors.muted, precision: 0 },
            }),
          },
        },
      };
    },
  };

  var charts = {};

  try {
    Object.keys(builders).forEach(function (id) {
      var canvas = document.getElementById(id);

      if (!canvas) {
        return;
      }

      charts[id] = new Chart(canvas, builders[id](readColors()));
    });
  } catch (error) {
    showChartError();
    return;
  }

  window.addEventListener('pnt:theme-changed', function () {
    var colors = readColors();

    Object.keys(charts).forEach(function (id) {
      var chart = charts[id];
      var config = builders[id](colors);

      chart.data.labels = config.data.labels;
      chart.data.datasets = config.data.datasets;
      chart.options = config.options;
      chart.update('none');
    });
  });
})();
