@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="text-center mb-4">
    <h3 class="mb-2" style="background: linear-gradient(135deg, #ff6b9d, #4ecdc4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">🛰 Международная космическая станция</h3>
    <p class="text-muted small">Трекинг в реальном времени</p>
  </div>

  <div class="row g-4">
    {{-- Stats Row --}}
    <div class="col-12">
      <div class="card">
        <div class="card-header"><strong>📊 Текущие показатели</strong></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-6 col-md-3">
              <div class="stat-box">
                <div class="stat-label text-muted small">Широта</div>
                <div class="stat-value" id="lat">—</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat-box">
                <div class="stat-label text-muted small">Долгота</div>
                <div class="stat-value" id="lon">—</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat-box">
                <div class="stat-label text-muted small">Высота (км)</div>
                <div class="stat-value" id="alt">—</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat-box">
                <div class="stat-label text-muted small">Скорость (км/ч)</div>
                <div class="stat-value" id="vel">—</div>
              </div>
            </div>
          </div>
          <div class="mt-3 text-muted small text-center">
            Обновлено: <code id="lastUpdate">—</code>
          </div>
        </div>
      </div>
    </div>

    {{-- Map --}}
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>🗺 Текущее положение на карте</strong>
          <button class="btn btn-sm btn-primary" onclick="centerMap()">📍 Центрировать</button>
        </div>
        <div class="card-body p-0">
          <div id="map" style="height:450px;border-radius:0 0 8px 8px"></div>
        </div>
      </div>
    </div>

    {{-- Charts --}}
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>📈 Динамика движения</strong>
          <div>
            <select id="trendLimit" class="form-select form-select-sm" style="width:auto;display:inline">
              <option value="50">50 точек</option>
              <option value="100">100 точек</option>
              <option value="240" selected>240 точек</option>
            </select>
          </div>
        </div>
        <div class="card-body">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="chart-container">
                <h6 class="text-center mb-3" style="color: #ff6b9d;">Скорость (км/ч)</h6>
                <canvas id="speedChart" height="200"></canvas>
              </div>
            </div>
            <div class="col-md-6">
              <div class="chart-container">
                <h6 class="text-center mb-3" style="color: #4ecdc4;">Высота (км)</h6>
                <canvas id="altChart" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="mt-3 text-center">
            <span class="text-muted">Δ перемещение:</span> <strong id="deltaKm" style="color: #ffe66d;">—</strong> км
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .stat-box {
    background: linear-gradient(135deg, rgba(255,107,157,0.15), rgba(78,205,196,0.15));
    border: 1px solid rgba(255,107,157,0.3);
    border-radius: 12px;
    padding: 1.25rem;
    text-align: center;
    transition: transform 0.3s;
  }
  .stat-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(255,107,157,0.2);
  }
  .stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    background: linear-gradient(135deg, #ff6b9d, #4ecdc4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 0 20px rgba(255,107,157,0.4);
  }
  .chart-container {
    height: 250px;
    position: relative;
  }
  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
  }
  .updating { animation: pulse 1s infinite; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  let map, marker, trail;
  let trendData = [];

  // Init Map - Grayscale
  if (typeof L !== 'undefined') {
    map = L.map('map', { attributionControl: false }).setView([0, 0], 2);
    // Grayscale tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      className: 'grayscale-map'
    }).addTo(map);
    // Apply grayscale filter via CSS
    const style = document.createElement('style');
    style.textContent = '.grayscale-map { filter: grayscale(100%) contrast(1.2); }';
    document.head.appendChild(style);
    marker = L.marker([0, 0], {
      icon: L.divIcon({
        className: 'iss-marker',
        html: '<div style="width:20px;height:20px;background:#ff6b9d;border-radius:50%;border:3px solid #fff;box-shadow:0 0 15px #ff6b9d;"></div>',
        iconSize: [20, 20]
      })
    }).addTo(map).bindPopup('МКС');
    trail = L.polyline([], { color: '#ff6b9d', weight: 3, opacity: 0.7 }).addTo(map);
  }

  // Init Charts - Enhanced styling
  const speedChart = new Chart(document.getElementById('speedChart'), {
    type: 'line',
    data: { 
      labels: [], 
      datasets: [{ 
        label: 'Скорость', 
        data: [], 
        borderColor: '#ff6b9d',
        backgroundColor: 'rgba(255,107,157,0.1)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointRadius: 0,
        pointHoverRadius: 6,
        pointHoverBackgroundColor: '#ff6b9d',
        pointHoverBorderColor: '#fff',
        pointHoverBorderWidth: 2
      }] 
    },
    options: { 
      responsive: true, 
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { 
        x: { display: true, grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#e8edf7' } },
        y: { grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#e8edf7' } }
      },
      interaction: { intersect: false, mode: 'index' }
    }
  });
  const altChart = new Chart(document.getElementById('altChart'), {
    type: 'line',
    data: { 
      labels: [], 
      datasets: [{ 
        label: 'Высота', 
        data: [], 
        borderColor: '#4ecdc4',
        backgroundColor: 'rgba(78,205,196,0.1)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointRadius: 0,
        pointHoverRadius: 6,
        pointHoverBackgroundColor: '#4ecdc4',
        pointHoverBorderColor: '#fff',
        pointHoverBorderWidth: 2
      }] 
    },
    options: { 
      responsive: true, 
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { 
        x: { display: true, grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#e8edf7' } },
        y: { grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#e8edf7' } }
      },
      interaction: { intersect: false, mode: 'index' }
    }
  });

  window.centerMap = () => {
    if (map && marker) {
      map.setView(marker.getLatLng(), 4);
    }
  };

  async function loadLast() {
    try {
      const r = await fetch('/api/iss/last');
      const js = await r.json();
      const data = js.data ?? js;
      const p = data.payload ?? data;

      document.getElementById('lat').textContent = p.latitude?.toFixed(4) ?? '—';
      document.getElementById('lon').textContent = p.longitude?.toFixed(4) ?? '—';
      document.getElementById('alt').textContent = p.altitude?.toFixed(2) ?? '—';
      document.getElementById('vel').textContent = p.velocity?.toFixed(0) ?? '—';
      document.getElementById('lastUpdate').textContent = data.fetched_at ?? new Date().toISOString();

      if (map && p.latitude && p.longitude) {
        marker.setLatLng([p.latitude, p.longitude]);
      }
    } catch(e) {}
  }

  async function loadTrend() {
    const limit = document.getElementById('trendLimit').value;
    try {
      const r = await fetch(`/api/iss/trend?limit=${limit}`);
      const js = await r.json();
      const data = js.data ?? js;
      trendData = data.points || [];

      // Update charts
      const labels = trendData.map(p => {
        const d = new Date(p.at);
        return d.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
      });
      speedChart.data.labels = labels;
      speedChart.data.datasets[0].data = trendData.map(p => p.velocity);
      speedChart.update('active');

      altChart.data.labels = labels;
      altChart.data.datasets[0].data = trendData.map(p => p.altitude);
      altChart.update('active');

      // Update trail
      if (trail) {
        trail.setLatLngs(trendData.map(p => [p.lat, p.lon]));
      }

      // Delta
      document.getElementById('deltaKm').textContent = (data.delta_km ?? 0).toFixed(2);
    } catch(e) {}
  }

  // Initial load
  loadLast();
  loadTrend();

  // Auto-refresh
  setInterval(loadLast, 15000);
  setInterval(loadTrend, 60000);
});
</script>

<style>
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
@endsection
