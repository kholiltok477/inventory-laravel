
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title', 'PT. Gagah Perkasa — Bisnis Perkasa • Stok Melimpah Ruah')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite(['resources/css/app.css','resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    /* shared theme and utilities */
    :root{
      --bg-dark:#d7ccc8;
      --bg-mid:#a1887f;
      --bg-light:#efebe9;
      --accent-1:#5d4037;
      --accent-2:#8d6e63;
      --muted: rgba(0,0,0,0.72); /* darker muted text for readability */
      --text: #111827; /* main body text color (black-ish) */
      --panel: rgba(255,255,255,0.94);
      --panel-contrast: rgba(2,6,23,0.06);
      --panel-text: #111827;
    }

    html,body{height:100%;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;background:linear-gradient(180deg,var(--bg-dark),var(--bg-mid));color:var(--text);}
    .container{max-width:1200px;}

    /* shared components */
    .brand{ font-weight:700; letter-spacing:0.3px; color:var(--text); }

    /* readable panel used across pages */
    .panel {
      background: linear-gradient(180deg,var(--panel), rgba(255,255,255,0.02));
      border: 1px solid var(--panel-contrast);
      color: var(--panel-text);
      padding: 1.25rem;
      border-radius: 12px;
      box-shadow: 0 12px 30px rgba(2,6,23,0.45);
    }

    /* ghost card variant (transparent on hero-like backgrounds) */
    .card-ghost{ background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.04); color:#111; border-radius:10px; }

    /* form & control improvements for readability */
    .form-control{ background: #fff; color: #111; border:1px solid #dedede; }
    .form-label { color: var(--muted); font-weight:600; }
    .btn-primary { background: linear-gradient(90deg,var(--accent-1),var(--accent-2)); border:none; font-weight:600; }

    .page-head { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
    .page-title { font-weight:700; color: var(--text); text-shadow: 0 4px 20px rgba(2,6,23,0.12); }

    /* improved table readability */
    table.table thead th { background: rgba(255,255,255,0.06); color: rgba(17,24,39,0.9); }
    table.table tbody td { background: rgba(255,255,255,0.02); color: rgba(17,24,39,0.9); }

    /* small text utilities */
    .muted-light { color: rgba(17,24,39,0.72); }
    /* general dark muted utility for foreground text on colored backgrounds */
    .muted-dark { color: rgba(17,24,39,0.75); }
    /* muted color for text placed on near-white panels */
    .muted-panel { color: rgba(17,24,39,0.72); }

    a.nav-link.active{font-weight:600;color:var(--text);} 
  </style>

  @stack('head')
</head>
<body>
  @include('layouts.navbar')

  <main class="py-4">
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  {{-- JsBarcode (client-side barcode generator) available globally for presentation UI --}}
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      try {
        // Initialize all SVG placeholders that have jsbarcode attributes
        document.querySelectorAll('svg[jsbarcode-value]').forEach(el => {
          try { JsBarcode(el).init(); } catch(e) { /* ignore per-element errors */ }
        });
      } catch (e) { console.error('JsBarcode global init failed', e); }
    });
  </script>
  @stack('scripts')
  @yield('scripts')
</body>
</html>