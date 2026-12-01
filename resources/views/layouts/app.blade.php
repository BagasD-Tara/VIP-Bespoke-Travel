<!DOCTYPE html>
<html class="dark" lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Bespoke Programs | VIP Bespoke Travel & Private Concierge')</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            background: "#0c0e12",
            surface: "#111317",
            "surface-low": "#16191f",
            "surface-container": "#1e2024",
            "surface-high": "#282a2e",
            "surface-highest": "#333539",
            primary: "#f2ca50",
            "primary-container": "#d4af37",
            "primary-dim": "#b8972e",
            "on-surface": "#e2e2e8",
            "on-surface-variant": "#d0c5af",
            outline: "#99907c",
            "outline-variant": "#4d4635",
          },
          fontFamily: {
            serif: ['"EB Garamond"', 'serif'],
            sans: ['"DM Sans"', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #0c0e12;
      color: #e2e2e8;
      font-family: 'DM Sans', sans-serif;
    }
    .font-serif-luxury {
      font-family: 'EB Garamond', serif;
    }
    a[href], button:not(:disabled), label[for], summary, select, input[type="file"]::file-selector-button {
      cursor: pointer;
    }
    button:disabled {
      cursor: not-allowed;
    }
    :focus-visible {
      outline: 2px solid #f2ca50;
      outline-offset: 2px;
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-background text-on-surface antialiased selection:bg-primary-container selection:text-black">

  <header class="sticky top-0 z-40 bg-surface/95 backdrop-blur-md border-b border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-18 py-3 gap-4">
        <a href="{{ route('programs.index') }}" class="flex items-center gap-3 min-h-[44px] group">
          <div class="w-10 h-10 rounded-lg bg-surface-container border border-primary/40 flex items-center justify-center flex-shrink-0">
            <span class="font-serif-luxury text-xl font-bold text-primary">B</span>
          </div>
          <div class="flex flex-col">
            <span class="font-serif-luxury text-lg tracking-wider uppercase text-primary font-bold leading-tight">
              VIP BESPOKE TRAVEL
            </span>
            <span class="text-[11px] tracking-[0.14em] uppercase text-outline font-medium">
              Programs Ledger &bull; Week 12
            </span>
          </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1.5 text-xs tracking-wider uppercase font-semibold">
          <a href="{{ route('programs.index') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg transition-colors {{ request()->routeIs('programs.*') ? 'bg-surface-high text-primary border border-primary/30' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-high/60' }}">
            Programs Ledger
          </a>
          <a href="{{ url('/dashboard') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-high/60 transition-colors">
            Sovereign Ledger
          </a>
          <a href="{{ url('/landing') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-high/60 transition-colors">
            Landing Editorial
          </a>
          <a href="{{ url('/uji-eloquent') }}" target="_blank" rel="noopener" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg text-primary/90 hover:text-primary bg-primary/10 border border-primary/25 hover:bg-primary/20 transition-colors">
            Eloquent API
          </a>
        </nav>

        <div class="flex items-center gap-3">
          <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-md bg-surface-container border border-outline-variant/40 text-[11px] font-mono text-on-surface-variant">
            <span>Storage:</span>
            <span class="text-primary font-semibold">public/programs</span>
          </div>

          <button
            type="button"
            id="mobile-menu-toggle"
            aria-expanded="false"
            aria-controls="mobile-nav-panel"
            class="md:hidden inline-flex items-center gap-2 px-3.5 py-2.5 min-h-[44px] rounded-lg bg-surface-container border border-outline-variant/40 text-xs font-semibold text-on-surface hover:border-primary/50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <span>Menu</span>
          </button>
        </div>
      </div>

      <nav id="mobile-nav-panel" aria-label="Navigasi mobile" class="hidden md:hidden pb-4 pt-2 border-t border-outline-variant/20 space-y-1.5">
        <a href="{{ route('programs.index') }}" class="block px-4 py-3 min-h-[44px] rounded-lg text-sm font-medium {{ request()->routeIs('programs.*') ? 'bg-surface-high text-primary border border-primary/30' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-high/60' }}">
          Programs Ledger
        </a>
        <a href="{{ url('/dashboard') }}" class="block px-4 py-3 min-h-[44px] rounded-lg text-sm font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-high/60">
          Sovereign Ledger
        </a>
        <a href="{{ url('/landing') }}" class="block px-4 py-3 min-h-[44px] rounded-lg text-sm font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-high/60">
          Landing Editorial
        </a>
        <a href="{{ url('/uji-eloquent') }}" target="_blank" rel="noopener" class="block px-4 py-3 min-h-[44px] rounded-lg text-sm font-medium text-primary hover:bg-primary/10">
          Eloquent API
        </a>
      </nav>
    </div>
  </header>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-6">
    @if(session('success'))
      <div class="flex items-center justify-between gap-4 p-4 mb-4 text-sm text-primary rounded-xl bg-surface-container border border-primary/40" role="status">
        <div class="flex items-center gap-3">
          <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-primary/80 hover:text-primary text-xl font-bold leading-none rounded-lg">&times;</button>
      </div>
    @endif

    @if($errors->any())
      <div class="p-4 mb-4 text-sm text-red-200 rounded-xl bg-red-950/60 border border-red-800/70" role="alert">
        <div class="flex items-center gap-2 font-semibold mb-1.5 text-red-300">
          <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
          </svg>
          <span>Data belum dapat disimpan. Periksa kembali isian berikut:</span>
        </div>
        <ul class="list-disc list-inside ml-6 text-xs space-y-1 text-red-200">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
  </div>

  <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 w-full">
    @yield('content')
  </main>

  <footer class="bg-surface-low border-t border-outline-variant/30 py-6 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between text-xs text-outline gap-3">
      <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
        <span class="font-serif-luxury text-sm font-semibold text-primary">VIP BESPOKE TRAVEL</span>
        <span>&bull; Programs Ledger & File Management (Week 12)</span>
      </div>
      <div class="flex flex-wrap items-center justify-center gap-3 font-mono text-[11px]">
        <span class="text-on-surface-variant">Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
        <span>&bull;</span>
        <span class="text-on-surface-variant">PHP v{{ PHP_VERSION }}</span>
        <span>&bull;</span>
        <span class="text-primary">Public Storage Linked</span>
      </div>
    </div>
  </footer>

  <script>
    (function () {
      const toggle = document.getElementById('mobile-menu-toggle');
      const panel = document.getElementById('mobile-nav-panel');
      if (!toggle || !panel) return;
      toggle.addEventListener('click', function () {
        const isOpen = !panel.classList.contains('hidden');
        panel.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!isOpen));
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
