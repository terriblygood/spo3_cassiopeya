@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="text-center mb-5">
    <h1 class="display-5 fw-bold mb-3 hero-title">✨ Космический Центр Управления</h1>
    <p class="lead" style="color: rgba(255,230,109,0.9); text-shadow: 0 0 20px rgba(255,230,109,0.5);">Мониторинг космических данных в реальном времени</p>
  </div>

  {{-- Quick Stats --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100">
        <div class="card-body text-center">
          <div class="stat-icon">🛰</div>
          <div class="stat-value" id="issSpeed">—</div>
          <div class="stat-label text-muted small">Скорость МКС, км/ч</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100">
        <div class="card-body text-center">
          <div class="stat-icon">📍</div>
          <div class="stat-value" id="issAlt">—</div>
          <div class="stat-label text-muted small">Высота МКС, км</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100">
        <div class="card-body text-center">
          <div class="stat-icon">📡</div>
          <div class="stat-value" id="telemetryCount">{{ count($telemetry ?? []) }}</div>
          <div class="stat-label text-muted small">Записей телеметрии</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100">
        <div class="card-body text-center">
          <div class="stat-icon">⏱</div>
          <div class="stat-value" id="uptime">{{ date('H:i') }}</div>
          <div class="stat-label text-muted small">Время (UTC)</div>
          </div>
        </div>
      </div>
    </div>

  {{-- Navigation Cards - Horizontal Layout --}}
  <div class="row g-3 mb-4">
    <div class="col-12">
      <div class="card nav-horizontal-card">
        <div class="card-body p-3">
          <div class="row g-3 align-items-center">
            <div class="col-6 col-md-2 text-center">
              <a href="/iss" class="text-decoration-none nav-horizontal-item">
                <div class="nav-horizontal-icon">🛰</div>
                <div class="nav-horizontal-title">МКС</div>
                <span class="badge bg-success badge-sm">Live</span>
              </a>
            </div>
            <div class="col-6 col-md-2 text-center">
              <a href="/telemetry" class="text-decoration-none nav-horizontal-item">
                <div class="nav-horizontal-icon">📡</div>
                <div class="nav-horizontal-title">Телеметрия</div>
                <span class="badge bg-primary badge-sm">Export</span>
              </a>
            </div>
            <div class="col-6 col-md-2 text-center">
              <a href="/jwst" class="text-decoration-none nav-horizontal-item">
                <div class="nav-horizontal-icon">🔭</div>
                <div class="nav-horizontal-title">JWST</div>
                <span class="badge bg-secondary badge-sm">Gallery</span>
              </a>
            </div>
            <div class="col-6 col-md-2 text-center">
              <a href="/astro" class="text-decoration-none nav-horizontal-item">
                <div class="nav-horizontal-icon">🌠</div>
                <div class="nav-horizontal-title">Астрономия</div>
                <span class="badge bg-danger badge-sm">Events</span>
              </a>
            </div>
            <div class="col-6 col-md-2 text-center">
              <a href="/osdr" class="text-decoration-none nav-horizontal-item">
                <div class="nav-horizontal-icon">📁</div>
                <div class="nav-horizontal-title">OSDR</div>
                <span class="badge bg-info badge-sm">Data</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Preview: ISS --}}
  <div class="row g-4 mb-4">
    <div class="col-lg-8">
      <div class="card preview-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>🛰 МКС — Траектория</strong>
          <a href="/iss" class="btn btn-sm btn-primary">Открыть →</a>
        </div>
        <div class="card-body p-0">
          <div id="map" style="height:280px;border-radius:0 0 8px 8px"></div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card preview-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>📊 Показатели МКС</strong>
        </div>
        <div class="card-body">
          <div class="row g-2">
            <div class="col-6">
              <div class="text-muted small">Широта</div>
              <div id="previewLat" class="fw-bold" style="color: #ff6b9d;">—</div>
            </div>
            <div class="col-6">
              <div class="text-muted small">Долгота</div>
              <div id="previewLon" class="fw-bold" style="color: #4ecdc4;">—</div>
            </div>
            <div class="col-6">
              <div class="text-muted small">Высота (км)</div>
              <div id="previewAlt" class="fw-bold" style="color: #ff6b9d;">—</div>
            </div>
            <div class="col-6">
              <div class="text-muted small">Скорость (км/ч)</div>
              <div id="previewVel" class="fw-bold" style="color: #4ecdc4;">—</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Preview: Telemetry --}}
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card preview-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>📡 Телеметрия</strong>
          <a href="/telemetry" class="btn btn-sm btn-primary">Все данные →</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive" style="max-height:320px;overflow:auto">
            <table class="table table-sm table-hover mb-0">
              <thead class="table-dark sticky-top">
                <tr><th>Время</th><th>Напряжение</th><th>Температура</th><th>Файл</th></tr>
              </thead>
              <tbody>
                @forelse(($telemetry ?? []) as $row)
                  <tr>
                    <td><code class="small">{{ substr($row['recorded_at'], 11, 8) }}</code></td>
                    <td>{{ number_format($row['voltage'], 1) }} V</td>
                    <td>{{ number_format($row['temp'], 1) }}°</td>
                    <td class="small text-truncate" style="max-width:150px" title="{{ $row['source_file'] }}">{{ $row['source_file'] }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-muted text-center">нет данных</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Preview: OSDR --}}
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card preview-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>📁 NASA OSDR</strong>
          <a href="/osdr" class="btn btn-sm btn-primary">Все датасеты →</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive" style="max-height:320px;overflow:auto">
            <table class="table table-sm table-hover mb-0">
              <thead class="table-dark sticky-top">
                <tr><th>Dataset ID</th><th>Название</th><th>Обновлено</th></tr>
              </thead>
              <tbody>
                @forelse(($osdr_preview ?? []) as $item)
                  <tr>
                    <td><code class="small">{{ $item['dataset_id'] ?? '—' }}</code></td>
                    <td class="text-truncate" style="max-width:400px" title="{{ $item['title'] ?? '' }}">{{ $item['title'] ?? '—' }}</td>
                    <td class="small">{{ $item['updated_at'] ? substr($item['updated_at'], 0, 10) : '—' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="3" class="text-muted text-center">нет данных</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Preview: JWST --}}
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card preview-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>🔭 JWST Галерея</strong>
          <a href="/jwst" class="btn btn-sm btn-primary">Все изображения →</a>
        </div>
        <div class="card-body">
          <div id="jwstPreview" class="row g-2">
            <div class="col-12 text-muted text-center">Загрузка...</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Preview: Astro --}}
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card preview-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>🌠 Астрономические события</strong>
          <a href="/astro" class="btn btn-sm btn-primary">Все события →</a>
        </div>
        <div class="card-body">
          <div id="astroPreview" class="text-muted text-center">Загрузка...</div>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
  .hero-title {
    background: linear-gradient(135deg, #ff6b9d, #4ecdc4, #ffe66d, #ff6b9d);
    background-size: 300% 300%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: heroGlow 4s ease-in-out infinite, gradientFlow 6s ease infinite;
    text-shadow: 0 0 40px rgba(255,107,157,0.5);
    position: relative;
  }
  @keyframes heroGlow {
    0%, 100% { filter: brightness(1) drop-shadow(0 0 20px rgba(255,107,157,0.4)); }
    50% { filter: brightness(1.3) drop-shadow(0 0 30px rgba(78,205,196,0.5)); }
  }
  @keyframes gradientFlow {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
  }

  .stat-card {
    transition: transform 0.3s, box-shadow 0.3s;
    animation: statFadeIn 0.5s ease-out backwards;
  }
  .stat-card:nth-child(1) { animation-delay: 0s; }
  .stat-card:nth-child(2) { animation-delay: 0.1s; }
  .stat-card:nth-child(3) { animation-delay: 0.2s; }
  .stat-card:nth-child(4) { animation-delay: 0.3s; }
  .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(138,208,255,0.2);
  }
  .stat-icon { font-size: 2rem; margin-bottom: 0.5rem; }
  .stat-value { 
    font-size: 1.75rem; 
    font-weight: 600; 
    background: linear-gradient(135deg, #ff6b9d, #4ecdc4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 0 20px rgba(255,107,157,0.4);
  }

  @keyframes statFadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .nav-horizontal-card {
    background: linear-gradient(135deg, rgba(255,107,157,0.1), rgba(78,205,196,0.1));
    border: 1px solid rgba(255,107,157,0.3);
  }
  .nav-horizontal-item {
    display: block;
    padding: 1rem 0.5rem;
    border-radius: 12px;
    transition: all 0.3s;
    color: inherit;
  }
  .nav-horizontal-item:hover {
    background: rgba(255,107,157,0.15);
    transform: translateY(-3px);
    color: inherit;
  }
  .nav-horizontal-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    filter: drop-shadow(0 0 8px rgba(255,107,157,0.5));
  }
  .nav-horizontal-title {
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: #e8edf7;
  }
  .badge-sm {
    font-size: 0.65rem;
    padding: 0.2rem 0.4rem;
  }

  .preview-card {
    border: 2px solid rgba(78,205,196,0.3);
    background: linear-gradient(135deg, rgba(30,30,50,0.7), rgba(20,20,40,0.5));
  }
  .preview-card:hover {
    border-color: rgba(255,107,157,0.5);
    box-shadow: 0 15px 40px rgba(78,205,196,0.2);
  }
  .preview-image-container {
    transition: transform 0.3s;
  }
  .preview-image-container:hover {
    transform: scale(1.05);
  }
  .preview-image-caption {
    color: #e8edf7;
    font-size: 0.75rem;
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', async () => {
  // Update time
  setInterval(() => {
    const now = new Date();
    document.getElementById('uptime').textContent = 
      now.getUTCHours().toString().padStart(2,'0') + ':' + 
      now.getUTCMinutes().toString().padStart(2,'0');
  }, 1000);

  // Load ISS data
  async function loadIssData() {
    try {
      const r = await fetch('/api/iss/last');
      const js = await r.json();
      const data = js.data ?? js;
      const p = data.payload ?? data;
      if (p.velocity) document.getElementById('issSpeed').textContent = Math.round(p.velocity).toLocaleString();
      if (p.altitude) document.getElementById('issAlt').textContent = Math.round(p.altitude).toLocaleString();
      if (p.latitude) document.getElementById('previewLat').textContent = parseFloat(p.latitude).toFixed(4);
      if (p.longitude) document.getElementById('previewLon').textContent = parseFloat(p.longitude).toFixed(4);
      if (p.altitude) document.getElementById('previewAlt').textContent = parseFloat(p.altitude).toFixed(2);
      if (p.velocity) document.getElementById('previewVel').textContent = Math.round(p.velocity).toLocaleString();
      return p;
    } catch(e) {
      return null;
    }
  }
  loadIssData();

  // Mini Map
  if (typeof L !== 'undefined') {
    const map = L.map('map', { attributionControl: false }).setView([0, 0], 1);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    const marker = L.marker([0, 0]).addTo(map).bindPopup('МКС');

    async function updateMap() {
      const p = await loadIssData();
      if (p && p.latitude && p.longitude) {
        const lat = parseFloat(p.latitude);
        const lon = parseFloat(p.longitude);
        marker.setLatLng([lat, lon]);
        map.setView([lat, lon], 3);
      }
    }
    updateMap();
    setInterval(updateMap, 30000);
  }

  // Load JWST Preview
  async function loadJwstPreview() {
    try {
      const r = await fetch('/api/jwst/feed?perPage=15');
      const js = await r.json();
      const items = js.items || [];
      const container = document.getElementById('jwstPreview');
      if (!items.length) {
        container.innerHTML = '<div class="col-12 text-muted text-center">нет данных</div>';
        return;
      }
      container.innerHTML = items.slice(0, 15).map(item => `
        <div class="col-6 col-md-3 col-lg-2">
          <a href="${item.link || item.url}" target="_blank" class="text-decoration-none">
            <div class="preview-image-container">
              <img src="${item.url}" alt="${item.caption}" class="img-fluid rounded" style="width:100%;height:120px;object-fit:cover;border:2px solid rgba(255,107,157,0.3);">
              <div class="preview-image-caption small text-truncate mt-1" title="${item.caption}">${item.caption}</div>
            </div>
          </a>
        </div>
      `).join('');
    } catch(e) {
      document.getElementById('jwstPreview').innerHTML = '<div class="col-12 text-muted text-center">ошибка загрузки</div>';
    }
  }
  loadJwstPreview();

  // Load Astro Preview
  async function loadAstroPreview() {
    try {
      const r = await fetch('/api/astro/events?body=sun&days=30&lat=55.7558&lon=37.6176');
      const js = await r.json();
      const data = js.data || {};
      const rows = data.rows || [];
      const container = document.getElementById('astroPreview');
      if (!rows.length || !rows[0].events || !rows[0].events.length) {
        container.innerHTML = '<div class="text-muted">События не найдены</div>';
        return;
      }
      const events = rows[0].events.slice(0, 15);
      container.innerHTML = `
        <div class="table-responsive">
          <table class="table table-sm table-hover mb-0">
            <thead class="table-dark">
              <tr><th>Дата</th><th>Тип события</th><th>Тело</th></tr>
            </thead>
            <tbody>
              ${events.map(ev => `
                <tr>
                  <td><code class="small">${ev.rise ? new Date(ev.rise).toLocaleDateString('ru-RU') : '—'}</code></td>
                  <td>${ev.type || '—'}</td>
                  <td>${rows[0].body?.name || 'Sun'}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    } catch(e) {
      document.getElementById('astroPreview').innerHTML = '<div class="text-muted">ошибка загрузки</div>';
    }
  }
  loadAstroPreview();
});
</script>
@endsection
