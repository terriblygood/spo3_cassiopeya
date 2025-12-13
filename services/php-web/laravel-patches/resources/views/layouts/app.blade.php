<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Space Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    :root {
      --cosmo-bg: radial-gradient(140% 140% at 15% 25%, rgba(138,43,226,0.15), transparent),
                  radial-gradient(100% 100% at 85% 5%, rgba(30,144,255,0.12), transparent),
                  radial-gradient(120% 120% at 50% 70%, rgba(255,20,147,0.08), transparent),
                  linear-gradient(180deg, #0a0e1a 0%, #1a0f2e 50%, #0f1a2e 100%);
      --cosmo-card: linear-gradient(135deg, rgba(30,30,50,0.6), rgba(20,20,40,0.4));
      --cosmo-border: rgba(138,208,255,0.2);
      --cosmo-accent: #ff6b9d;
      --cosmo-accent-2: #4ecdc4;
      --cosmo-accent-3: #ffe66d;
      --cosmo-glow: 0 0 20px rgba(255,107,157,0.3), 0 0 40px rgba(78,205,196,0.2);
    }
    body {
      font-family: 'Space Grotesk', system-ui, -apple-system, sans-serif;
      background: var(--cosmo-bg);
      color: #e8edf7;
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      background-image:
        radial-gradient(2px 2px at 12% 28%, rgba(255,107,157,0.8), transparent),
        radial-gradient(1.5px 1.5px at 35% 15%, rgba(78,205,196,0.7), transparent),
        radial-gradient(1px 1px at 55% 45%, rgba(255,230,109,0.6), transparent),
        radial-gradient(2px 2px at 75% 75%, rgba(138,43,226,0.7), transparent),
        radial-gradient(1.5px 1.5px at 88% 25%, rgba(30,144,255,0.6), transparent),
        radial-gradient(1px 1px at 95% 85%, rgba(255,20,147,0.5), transparent),
        radial-gradient(1px 1px at 20% 70%, rgba(255,255,255,0.4), transparent),
        radial-gradient(1px 1px at 45% 90%, rgba(138,208,255,0.5), transparent);
      z-index: 0;
      opacity: .8;
      animation: starTwinkle 6s ease-in-out infinite;
    }
    @keyframes starTwinkle {
      0%, 100% { opacity: 0.6; }
      50% { opacity: 1; }
    }
    a, .nav-link, .navbar-brand { color: #e8edf7; }
    a:hover, .nav-link:hover, .navbar-brand:hover { color: var(--cosmo-accent); }
    .navbar {
      background: rgba(255,255,255,0.04) !important;
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--cosmo-border);
      box-shadow: 0 10px 40px rgba(0,0,0,0.25);
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .card {
      background: var(--cosmo-card);
      border: 1px solid var(--cosmo-border);
      color: #e8edf7;
      box-shadow: 0 20px 40px rgba(0,0,0,0.4), var(--cosmo-glow);
      backdrop-filter: blur(16px);
      position: relative;
      overflow: hidden;
    }
    .card::before {
      content: "";
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%);
      animation: cardGlow 8s ease-in-out infinite;
      pointer-events: none;
    }
    @keyframes cardGlow {
      0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
      50% { transform: translate(20px, 20px) scale(1.1); opacity: 0.6; }
    }
    .card-title { color: #f7fbff; }
    .table { color: #dce5f5; }
    .table thead th { border-color: var(--cosmo-border); color: #f3f7ff; }
    .table td, .table th { border-color: var(--cosmo-border); }
    .btn-primary {
      background: linear-gradient(135deg, #ff6b9d, #4ecdc4, #ffe66d);
      background-size: 200% 200%;
      border: none;
      box-shadow: 0 10px 30px rgba(255,107,157,0.4), 0 0 20px rgba(78,205,196,0.3);
      animation: gradientShift 3s ease infinite;
      color: #0a0e1a;
      font-weight: 600;
    }
    @keyframes gradientShift {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }
    .btn-primary:hover { 
      filter: brightness(1.15);
      transform: translateY(-2px);
      box-shadow: 0 15px 40px rgba(255,107,157,0.5), 0 0 30px rgba(78,205,196,0.4);
    }
    .form-control, .form-select {
      background: rgba(255,255,255,0.04);
      color: #e8edf7;
      border: 1px solid var(--cosmo-border);
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--cosmo-accent);
      box-shadow: 0 0 0 .2rem rgba(138,208,255,0.25);
    }
    #map { height: 340px; border-radius: 12px; }

    /* Active nav link */
    .nav-link.active {
      color: var(--cosmo-accent) !important;
      position: relative;
      text-shadow: 0 0 10px rgba(255,107,157,0.6);
    }
    .nav-link.active::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 50%;
      transform: translateX(-50%);
      width: 30px;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--cosmo-accent), transparent);
      border-radius: 2px;
      box-shadow: 0 0 10px var(--cosmo-accent);
      animation: navGlow 2s ease-in-out infinite;
    }
    @keyframes navGlow {
      0%, 100% { opacity: 0.6; width: 30px; }
      50% { opacity: 1; width: 40px; }
    }

    /* Global animations */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.7; }
    }
    @keyframes shimmer {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }

    /* Page transition */
    .container {
      animation: fadeInUp 0.4s ease-out;
    }

    /* Button hover effects */
    .btn {
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn:hover {
      transform: translateY(-2px);
    }

    /* Card animations */
    .card {
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      box-shadow: 0 25px 50px rgba(0,0,0,0.35);
    }

    /* Stars animation */
    @keyframes twinkle {
      0%, 100% { opacity: 0.3; }
      50% { opacity: 1; }
    }
    body::after {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      background-image:
        radial-gradient(2px 2px at 8% 18%, rgba(255,107,157,0.9), transparent),
        radial-gradient(1.5px 1.5px at 25% 45%, rgba(78,205,196,0.8), transparent),
        radial-gradient(1px 1px at 48% 8%, rgba(255,230,109,0.7), transparent),
        radial-gradient(2px 2px at 68% 72%, rgba(138,43,226,0.8), transparent),
        radial-gradient(1.5px 1.5px at 82% 22%, rgba(30,144,255,0.7), transparent),
        radial-gradient(1px 1px at 92% 88%, rgba(255,20,147,0.6), transparent),
        radial-gradient(1px 1px at 15% 65%, rgba(255,255,255,0.5), transparent),
        radial-gradient(1px 1px at 40% 95%, rgba(138,208,255,0.6), transparent);
      z-index: 0;
      animation: twinkle 5s ease-in-out infinite alternate;
    }

    /* Scrollbar styling */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    ::-webkit-scrollbar-track {
      background: rgba(255,255,255,0.05);
    }
    ::-webkit-scrollbar-thumb {
      background: rgba(138,208,255,0.3);
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: rgba(138,208,255,0.5);
    }

    /* Table hover */
    .table-hover tbody tr:hover {
      background: rgba(138,208,255,0.1) !important;
    }

    /* Badge animations */
    .badge {
      transition: transform 0.2s;
    }
    .badge:hover {
      transform: scale(1.1);
    }

    /* Loading skeleton */
    .skeleton {
      background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
      background-size: 200% 100%;
      animation: shimmer 1.5s infinite;
    }
  </style>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body data-bs-theme="dark" class="bg-cosmo">
<nav class="navbar navbar-expand-lg mb-3">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="/dashboard" style="background: linear-gradient(135deg, #ff6b9d, #4ecdc4, #ffe66d); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-shadow: 0 0 30px rgba(255,107,157,0.5);">✨ Cassiopeia</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">🌌 Главная</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('iss') ? 'active' : '' }}" href="/iss">🛰 МКС</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('telemetry') ? 'active' : '' }}" href="/telemetry">📡 Телеметрия</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('jwst') ? 'active' : '' }}" href="/jwst">🔭 JWST</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('astro') ? 'active' : '' }}" href="/astro">🌠 Астрономия</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('osdr') ? 'active' : '' }}" href="/osdr">📁 OSDR</a></li>
      </ul>
    </div>
  </div>
</nav>
@yield('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
