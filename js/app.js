// Draw dashboard charts (only runs when the dashboard data exists)
(function () {
  const d = window.SPENDWISE;
  if (!d || typeof Chart === 'undefined') return;

  const cat = document.getElementById('catChart');
  if (cat && d.cat.data.length) {
    new Chart(cat, {
      type: 'doughnut',
      data: { labels: d.cat.labels, datasets: [{ data: d.cat.data, backgroundColor: d.cat.colors, borderWidth: 0 }] },
      options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } }
    });
  }
  const tr = document.getElementById('trendChart');
  if (tr) {
    new Chart(tr, {
      type: 'bar',
      data: { labels: d.trend.labels, datasets: [{ label: 'Spent', data: d.trend.data, backgroundColor: '#6c5ce7', borderRadius: 8 }] },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
  }
})();

// Auto-hide alerts
document.querySelectorAll('.alert.ok').forEach(a => setTimeout(() => { a.style.opacity = 0; }, 3500));
