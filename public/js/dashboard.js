(function () {
  /* ---------- 1. Count-up animation ---------- */
  var reduceMotion =
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('[data-count]').forEach(function (el) {
    var target = parseInt(el.getAttribute('data-count'), 10);
    if (isNaN(target) || target === 0 || reduceMotion) return;

    var duration = 700;
    var start = null;

    function step(ts) {
      if (start === null) start = ts;
      var p = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - p, 3); // ease-out
      el.textContent = Math.round(target * eased);
      if (p < 1) requestAnimationFrame(step);
    }

    el.textContent = '0';
    requestAnimationFrame(step);
  });

  /* ---------- 2. Charts ---------- */
  var holder = document.getElementById('dashboardData');
  if (!holder) return;

  if (typeof Chart === 'undefined') {
    document.querySelectorAll('.chart-box').forEach(function (box) {
      var msg = document.createElement('p');
      msg.className = 'chart-error text-muted';
      msg.textContent = 'Charts load aagala. Internet connection check pannunga.';
      box.textContent = '';
      box.appendChild(msg);
    });
    return;
  }

  var data;
  try {
    data = JSON.parse(holder.getAttribute('data-chart'));
  } catch (e) {
    return;
  }

  var charts = [];

  function css(name) {
    return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
  }

  function build() {
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.font.size = 12;
    Chart.defaults.color = css('--text-muted');
    Chart.defaults.borderColor = css('--border');

    // Completed this week (bar)
    var week = document.getElementById('weekChart');
    if (week) {
      charts.push(new Chart(week, {
        type: 'bar',
        data: {
          labels: data.week.labels,
          datasets: [{
            label: 'Completed',
            data: data.week.values,
            backgroundColor: css('--accent'),
            borderRadius: 8,
            maxBarThickness: 40
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: css('--border') } },
            x: { grid: { display: false } }
          }
        }
      }));
    }

    // Status overview (doughnut)
    var status = document.getElementById('statusChart');
    if (status) {
      charts.push(new Chart(status, {
        type: 'doughnut',
        data: {
          labels: data.status.labels,
          datasets: [{
            data: data.status.values,
            backgroundColor: [css('--neutral'), css('--info'), css('--success')],
            borderColor: css('--surface'),
            borderWidth: 3,
            hoverOffset: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '68%',
          plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16 } }
          }
        }
      }));
    }

    // Tasks by category (horizontal bar)
    var cat = document.getElementById('categoryChart');
    if (cat) {
      charts.push(new Chart(cat, {
        type: 'bar',
        data: {
          labels: data.categories.labels,
          datasets: [{
            label: 'Tasks',
            data: data.categories.values,
            backgroundColor: data.categories.colors,
            borderRadius: 6,
            maxBarThickness: 26
          }]
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: css('--border') } },
            y: { grid: { display: false } }
          }
        }
      }));
    }
  }

  function destroyAll() {
    charts.forEach(function (c) { c.destroy(); });
    charts = [];
  }

  build();

  // 3. Theme maarina charts-um maaranum
  new MutationObserver(function () {
    destroyAll();
    build();
  }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
})();